<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmiController extends Controller
{
    public function pay(Request $request)
    {
        $request->validate(['membership_plan_id' => 'required|exists:membership_plans,id']);

        $member = auth()->user()->member;
        $plan   = MembershipPlan::findOrFail($request->membership_plan_id);

        $currentSub = $member->activeSubscription;
        $startDate  = ($currentSub && !$currentSub->isExpired())
            ? $currentSub->end_date->addDay()->toDateString()
            : now()->toDateString();
        $endDate = date('Y-m-d', strtotime($startDate . ' + ' . $plan->duration_days . ' days'));

        $member->subscriptions()->where('status', 'active')->update(['status' => 'expired']);

        $subscription = Subscription::create([
            'member_id'          => $member->id,
            'membership_plan_id' => $plan->id,
            'start_date'         => $startDate,
            'end_date'           => $endDate,
            'status'             => 'pending',
        ]);

        $orderId = 'ORD-' . $subscription->id . '-' . time();

        Payment::create([
            'member_id'        => $member->id,
            'subscription_id'  => $subscription->id,
            'amount'           => $plan->price,
            'status'           => 'pending',
            'payment_method'   => 'card',
            'payment_date'     => now()->toDateString(),
            'reference_number' => $orderId,
        ]);

        $clientId    = config('cmi.client_id');
        $storeKey    = config('cmi.store_key');
        $gatewayUrl  = config('cmi.gateway_url');
        $amount      = number_format($plan->price, 2, '.', '');
        $rnd         = Str::random(32);
        $okUrl       = route('member.payment.cmi.success');
        $failUrl     = route('member.payment.cmi.fail');
        $callbackUrl = route('payment.cmi.callback');

        $hashStr = implode('|', [
            $clientId, $orderId, $amount, $okUrl, $failUrl,
            'Auth', '', $rnd, $callbackUrl, '3D_PAY_HOSTING', 'fr', '504', 'UTF-8',
        ]) . '|';

        $hash = base64_encode(hash_hmac('sha512', $hashStr, $storeKey, true));

        $params = [
            'clientid'      => $clientId,
            'oid'           => $orderId,
            'amount'        => $amount,
            'okUrl'         => $okUrl,
            'failUrl'       => $failUrl,
            'callbackUrl'   => $callbackUrl,
            'trantype'      => 'Auth',
            'instalment'    => '',
            'rnd'           => $rnd,
            'storetype'     => '3D_PAY_HOSTING',
            'lang'          => 'fr',
            'currency'      => '504',
            'encoding'      => 'UTF-8',
            'hashAlgorithm' => 'ver3',
            'hash'          => $hash,
            'BillToName'    => $member->full_name,
            'BillToEmail'   => $member->email,
            'description'   => $plan->name . ' - IronForge Gym',
        ];

        return view('member.subscription.cmi_redirect', compact('gatewayUrl', 'params', 'plan'));
    }

    public function success(Request $request)
    {
        $oid = $request->input('oid');
        if (!$oid) {
            return redirect()->route('member.dashboard')->with('error', 'Invalid payment response.');
        }

        $payment = Payment::where('reference_number', $oid)->first();
        if (!$payment) {
            return redirect()->route('member.dashboard')->with('error', 'Payment record not found.');
        }

        if ($this->verifyResponseHash($request->all()) && $request->input('ProcReturnCode') === '00') {
            $payment->update(['status' => 'paid']);
            $payment->subscription->update(['status' => 'active']);
            return redirect()->route('member.dashboard')
                ->with('success', 'Payment successful! Your membership is now active.');
        }

        $payment->update(['status' => 'failed']);
        $payment->subscription->update(['status' => 'expired']);
        return redirect()->route('member.subscription.renew')
            ->with('error', 'Payment was not approved. Please try again.');
    }

    public function fail(Request $request)
    {
        $oid = $request->input('oid');
        if ($oid) {
            $payment = Payment::where('reference_number', $oid)->with('subscription')->first();
            if ($payment) {
                $payment->update(['status' => 'failed']);
                $payment->subscription->update(['status' => 'expired']);
            }
        }

        return redirect()->route('member.subscription.renew')
            ->with('error', 'Payment failed or was cancelled. Please try again.');
    }

    public function callback(Request $request)
    {
        $oid = $request->input('oid');
        if (!$oid) return response('FAILURE', 400);

        $payment = Payment::where('reference_number', $oid)->with('subscription')->first();
        if (!$payment) return response('FAILURE', 404);

        if ($this->verifyResponseHash($request->all())) {
            if ($request->input('ProcReturnCode') === '00') {
                $payment->update(['status' => 'paid']);
                $payment->subscription->update(['status' => 'active']);
            } else {
                $payment->update(['status' => 'failed']);
                $payment->subscription->update(['status' => 'expired']);
            }
        }

        return response('ACTION=POSTAUTH', 200);
    }

    private function verifyResponseHash(array $data): bool
    {
        $storeKey     = config('cmi.store_key');
        $hashParams   = $data['HASHPARAMS'] ?? '';
        $receivedHash = $data['HASH'] ?? '';

        if (!$hashParams || !$receivedHash) return false;

        $paramNames = explode(':', rtrim($hashParams, ':'));
        $hashVal = '';
        foreach ($paramNames as $name) {
            $hashVal .= ($data[$name] ?? '');
        }
        $hashVal .= $storeKey;

        $computed = base64_encode(hash('sha512', $hashVal, true));
        return hash_equals($computed, $receivedHash);
    }
}
