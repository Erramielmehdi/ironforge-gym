<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { background:#0a0a0a; color:#e0e0e0; font-family:Arial,sans-serif; margin:0; padding:0; }
  .wrapper { max-width:560px; margin:40px auto; background:#111; border:1px solid #222; border-radius:6px; overflow:hidden; }
  .header { background:#111; border-bottom:3px solid #9ca3af; padding:32px 36px; text-align:center; }
  .header h1 { margin:0; font-size:2rem; letter-spacing:4px; color:#9ca3af; }
  .body { padding:36px; }
  .body p { color:#ccc; line-height:1.7; font-size:.95rem; }
  .detail-row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #1a1a1a; font-size:.9rem; }
  .detail-row:last-child { border-bottom:none; }
  .label { color: #ddd; }
  .value { color:#fff; font-weight:600; }
  .footer { padding:24px 36px; text-align:center; border-top:1px solid #1a1a1a; color: #ccc; font-size:.8rem; }
  .cta { display:inline-block; margin-top:24px; background:#9ca3af; color:#fff; padding:12px 32px; border-radius:4px; text-decoration:none; font-weight:700; letter-spacing:2px; font-size:.9rem; }
  .days-left { font-size:3rem; font-weight:900; color:#9ca3af; text-align:center; line-height:1; margin:20px 0 4px; }
  .days-label { text-align:center; color: #ddd; font-size:.8rem; letter-spacing:2px; text-transform:uppercase; margin-bottom:24px; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <h1>IRONFORGE</h1>
    <p style="margin:8px 0 0; color: #ddd; font-size:.9rem;">Membership Expiry Reminder</p>
  </div>
  <div class="body">
    <p>Hi <strong style="color:#fff;">{{ $member->full_name }}</strong>,</p>
    <p>Your IronForge membership is expiring soon. Don't let your progress stop!</p>

    <div class="days-left">{{ $subscription->daysRemaining() }}</div>
    <div class="days-label">Days Remaining</div>

    <div style="background:#0a0a0a; border:1px solid #1a1a1a; border-radius:4px; padding:20px; margin-bottom:24px;">
      <div class="detail-row">
        <span class="label">Plan</span>
        <span class="value">{{ $subscription->membershipPlan?->name ?? 'N/A' }}</span>
      </div>
      <div class="detail-row">
        <span class="label">Expires On</span>
        <span class="value" style="color:#9ca3af;">{{ $subscription->end_date->format('M d, Y') }}</span>
      </div>
    </div>

    <p>Log in to your member portal to renew, or visit the front desk.</p>
    <p style="color: #ccc; font-size:.85rem;">— The IronForge Team</p>
  </div>
  <div class="footer">© {{ date('Y') }} IronForge Gym. All rights reserved.</div>
</div>
</body>
</html>


