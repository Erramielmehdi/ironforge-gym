<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { background:#0a0a0a; color:#e0e0e0; font-family:Arial,sans-serif; margin:0; padding:0; }
  .wrapper { max-width:560px; margin:40px auto; background:#111; border:1px solid #222; border-radius:6px; overflow:hidden; }
  .header { background:#9ca3af; padding:32px 36px; text-align:center; }
  .header h1 { margin:0; font-size:2rem; letter-spacing:4px; color:#fff; }
  .body { padding:36px; }
  .body p { color:#ccc; line-height:1.7; font-size:.95rem; }
  .detail-row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #1a1a1a; font-size:.9rem; }
  .detail-row:last-child { border-bottom:none; }
  .label { color: #ddd; }
  .value { color:#fff; font-weight:600; }
  .footer { padding:24px 36px; text-align:center; border-top:1px solid #1a1a1a; color: #ccc; font-size:.8rem; }
  .cta { display:inline-block; margin-top:24px; background:#9ca3af; color:#fff; padding:12px 32px; border-radius:4px; text-decoration:none; font-weight:700; letter-spacing:2px; font-size:.9rem; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <h1>IRONFORGE</h1>
    <p style="margin:8px 0 0; color:rgba(255,255,255,.7); font-size:.9rem;">Membership Confirmed</p>
  </div>
  <div class="body">
    <p>Hi <strong style="color:#fff;">{{ $member->full_name }}</strong>,</p>
    <p>Welcome to IronForge! Your membership is now active. Here are your details:</p>

    <div style="background:#0a0a0a; border:1px solid #1a1a1a; border-radius:4px; padding:20px; margin:24px 0;">
      <div class="detail-row">
        <span class="label">Plan</span>
        <span class="value">{{ $payment->subscription?->membershipPlan?->name ?? 'N/A' }}</span>
      </div>
      <div class="detail-row">
        <span class="label">Amount</span>
        <span class="value">{{ number_format($payment->amount, 2) }} MAD</span>
      </div>
      <div class="detail-row">
        <span class="label">Payment Status</span>
        <span class="value" style="color:#ffc107;">Pending (pay at front desk)</span>
      </div>
      <div class="detail-row">
        <span class="label">Valid Until</span>
        <span class="value">{{ $payment->subscription?->end_date?->format('M d, Y') ?? 'N/A' }}</span>
      </div>
    </div>

    <p>Please visit the front desk to complete your payment. If you have any questions, feel free to contact us.</p>
    <p style="color: #ccc; font-size:.85rem;">— The IronForge Team</p>
  </div>
  <div class="footer">© {{ date('Y') }} IronForge Gym. All rights reserved.</div>
</div>
</body>
</html>


