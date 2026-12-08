<?php
declare(strict_types=1);
require __DIR__ . '/php/inc/layout.php';
if (($_SESSION['role'] ?? '') !== 'admin') {
  $uid = $_SESSION['uid'] ?? null;
  log_event('ADMIN_ACCESS_DENIED', null, is_string($uid) ? $uid : null, 'dashboard');
  http_response_code(403);
  page_start('Access denied', 'dashboard');
  echo '<div class="card narrow"><h1>Access denied</h1><p>This page is only for administrators.</p></div>';
  page_end();
  exit;
}
log_event('ADMIN_VIEWED_DASHBOARD', null, (string) $_SESSION['uid']);      // watching the logs is itself logged
page_start('Security dashboard', 'dashboard', 'wide');
?>
<link rel="stylesheet" href="css/admin-dashboard.css">
<?php
?>
<div class="dash-head">
  <h1>Security dashboard</h1>
  <p id="dash-msg" class="hint">Loading…</p>
</div>
<div id="dash" hidden>
  <section class="cards" id="cards" aria-label="Today's summary"></section>

  <section class="panel">
    <h2>Failed log-ins per hour (last 24 hours)</h2>
    <div class="bars" id="bars" role="img" aria-label="Bar chart of failed log-ins per hour"></div>
  </section>

  <div class="two">
    <section class="panel"><h2>Top 5 IP addresses (failed log-ins, 24 hours)</h2><div class="scroll"><table class="tbl" id="ips"></table></div></section>
    <section class="panel"><h2>Flags from the monitoring script</h2><div class="scroll"><table class="tbl" id="flags"></table></div></section>
  </div>

  <section class="panel">
    <h2>Recent events (latest 50)</h2>
    <form id="filters" class="filters">
      <label>From <input type="date" id="f-from"></label>
      <label>To <input type="date" id="f-to"></label>
      <label>Event <select id="f-type"><option value="">All</option></select></label>
      <label>Username <input type="text" id="f-user" maxlength="50"></label>
      <label>IP address <input type="text" id="f-ip" maxlength="45"></label>
      <button type="submit" class="btn">Apply</button>
    </form>
    <div class="scroll tall"><table class="tbl" id="events"></table></div>
    <p class="hint" id="refreshed"></p>
  </section>
</div>
<?php page_end(['dashboard', 'dashboard-timer']); ?>