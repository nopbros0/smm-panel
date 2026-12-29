<?php
session_start();

// ដាក់ password ពិតប្រាកដក្នុង config / environment (កុំ hardcode នៅ production)
$ADMIN_PASS = getenv('ADMIN_PANEL_PASS') ?: 'change-me-now';

if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (isset($_POST['login_pass'])) {
    if (hash_equals($ADMIN_PASS, $_POST['login_pass'])) {
        $_SESSION['admin_auth'] = true;
    } else {
        $login_error = 'ពាក្យសម្ងាត់មិនត្រឹមត្រូវ។';
    }
}

$is_auth = !empty($_SESSION['admin_auth']);

// Demo orders (ជំនួសដោយ MySQL query ពី db.php របស់អ្នក)
$orders = [
    [
        'id' => 'SMM-001',
        'user' => '@nopborss678797',
        'service' => 'TikTok Views',
        'link' => 'https://vt.tiktok.com/ZStrE5e2f/',
        'qty' => 1000,
        'amount' => 0.40,
        'pay' => 'KHQR / ABA',
        'status' => 'Pending',
    ],
    [
        'id' => 'SMM-002',
        'user' => '@chantra_kh',
        'service' => 'Instagram Likes',
        'link' => 'https://instagram.com/p/demo',
        'qty' => 2000,
        'amount' => 3.00,
        'pay' => 'ABA QR',
        'status' => 'Completed',
    ],
];

$total_orders = count($orders);
$pending_count = count(array_filter($orders, fn($o) => $o['status'] === 'Pending'));
$revenue = array_sum(array_column($orders, 'amount'));
?>
<!doctype html>
<html lang="km">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SMM Admin Panel</title>
  <style>
    :root {
      --bg: #0b1020;
      --panel: #121a30;
      --panel-2: #182340;
      --border: rgba(255,255,255,.10);
      --text: #eef2ff;
      --muted: #9aa7c7;
      --accent: #38bdf8;
      --ok: #22c55e;
      --warn: #f59e0b;
      --bad: #ef4444;
      --fs-body: clamp(16px, 1.1vw, 18px);
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: system-ui, -apple-system, "Noto Sans Khmer", sans-serif;
      font-size: var(--fs-body);
      line-height: 1.6;
      background: radial-gradient(circle at top right, #172554 0%, var(--bg) 55%);
      color: var(--text);
      min-height: 100vh;
    }
    .wrap { max-width: 1180px; margin: 0 auto; padding: 20px; }
    .topbar {
      display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center;
      background: var(--panel); border: 1px solid var(--border); border-radius: 18px; padding: 16px 20px;
    }
    .brand { font-size: clamp(20px, 2vw, 26px); font-weight: 800; letter-spacing: .2px; }
    .brand span { color: var(--accent); }
    .btn {
      border: 0; border-radius: 12px; padding: 10px 16px; font-size: 15px; font-weight: 700;
      cursor: pointer; color: #061021; background: var(--accent);
    }
    .btn.ghost { background: var(--panel-2); color: var(--text); border: 1px solid var(--border); }
    .btn.ok { background: var(--ok); color: #052e16; }
    .btn.bad { background: var(--bad); color: #fff; }

    .grid {
      display: grid; gap: 14px; margin-top: 18px;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    }
    .card {
      background: var(--panel); border: 1px solid var(--border); border-radius: 18px; padding: 18px;
    }
    .kpi-label { color: var(--muted); font-size: 15px; }
    .kpi-val { font-size: 30px; font-weight: 800; margin-top: 4px; }

    .toolbar {
      display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between;
      margin: 18px 0 12px;
    }
    input, select {
      background: var(--panel-2); color: var(--text); border: 1px solid var(--border);
      border-radius: 12px; padding: 12px 14px; font-size: 16px;
    }
    .table-wrap {
      overflow-x: auto; background: var(--panel); border: 1px solid var(--border); border-radius: 18px;
    }
    table { width: 100%; border-collapse: collapse; min-width: 760px; }
    th, td { padding: 14px 16px; text-align: left; border-bottom: 1px solid var(--border); }
    th { color: var(--muted); font-size: 14px; text-transform: uppercase; letter-spacing: .04em; }
    .badge {
      display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 700;
    }
    .Pending { background: rgba(245,158,11,.18); color: #fcd34d; }
    .Completed { background: rgba(34,197,94,.18); color: #86efac; }
    .actions { display: flex; gap: 8px; }
    .login-box {
      max-width: 420px; margin: 10vh auto; background: var(--panel);
      border: 1px solid var(--border); border-radius: 20px; padding: 26px;
    }
    .login-box input { width: 100%; margin: 12px 0 14px; }
    .err { color: #fca5a5; margin-bottom: 10px; }
    a { color: var(--accent); text-decoration: none; }
  </style>
</head>
<body>
<?php if (!$is_auth): ?>
  <div class="login-box">
    <div class="brand">SMM <span>Admin</span></div>
    <p style="color:var(--muted); margin:6px 0 0;">ចូលគ្រប់គ្រង Orders, KHQR Receipts និង Services</p>
    <?php if (!empty($login_error)): ?><div class="err"><?= htmlspecialchars($login_error) ?></div><?php endif; ?>
    <form method="post">
      <input type="password" name="login_pass" placeholder="បញ្ចូល Admin Password" required>
      <button class="btn" style="width:100%;" type="submit">ចូលប្រើប្រាស់</button>
    </form>
  </div>
<?php else: ?>
  <div class="wrap">
    <div class="topbar">
      <div class="brand">SMM Panel <span>Admin</span></div>
      <form method="post" style="margin:0;">
        <button class="btn ghost" name="logout" value="1">ចាកចេញ</button>
      </form>
    </div>

    <div class="grid">
      <div class="card"><div class="kpi-label">Orders សរុប</div><div class="kpi-val"><?= $total_orders ?></div></div>
      <div class="card"><div class="kpi-label">រង់ចាំ (Pending)</div><div class="kpi-val" style="color:var(--warn);"><?= $pending_count ?></div></div>
      <div class="card"><div class="kpi-label">ចំណូលប៉ាន់ស្មាន</div><div class="kpi-val" style="color:var(--ok);">$<?= number_format($revenue, 2) ?></div></div>
    </div>

    <div class="toolbar">
      <input id="searchInput" type="search" placeholder="ស្វែងរក #SMM-001, @username, សេវាកម្ម..." style="flex:1; min-width:240px;">
      <select id="statusFilter">
        <option value="">ស្ថានភាពទាំងអស់</option>
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
      </select>
    </div>

    <div class="table-wrap">
      <table id="ordersTable">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Service / Link</th>
            <th>Qty</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr data-status="<?= htmlspecialchars($o['status']) ?>">
              <td><strong>#<?= htmlspecialchars($o['id']) ?></strong></td>
              <td><?= htmlspecialchars($o['user']) ?></td>
              <td>
                <div><?= htmlspecialchars($o['service']) ?></div>
                <small><a href="<?= htmlspecialchars($o['link']) ?>" target="_blank" rel="noopener">បើក Link</a></small>
              </td>
              <td><?= number_format($o['qty']) ?></td>
              <td>$<?= number_format($o['amount'], 2) ?></td>
              <td><span class="badge <?= htmlspecialchars($o['status']) ?>"><?= htmlspecialchars($o['status']) ?></span></td>
              <td class="actions">
                <button class="btn ok" onclick="setStatus(this, 'Completed')">Approve</button>
                <button class="btn bad" onclick="setStatus(this, 'Pending')">Hold</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const rows = [...document.querySelectorAll('#ordersTable tbody tr')];

    function filterRows() {
      const q = searchInput.value.trim().toLowerCase();
      const st = statusFilter.value;
      rows.forEach(r => {
        const matchText = r.innerText.toLowerCase().includes(q);
        const matchStatus = !st || r.dataset.status === st;
        r.style.display = (matchText && matchStatus) ? '' : 'none';
      });
    }
    searchInput.addEventListener('input', filterRows);
    statusFilter.addEventListener('change', filterRows);

    function setStatus(btn, nextStatus) {
      const tr = btn.closest('tr');
      tr.dataset.status = nextStatus;
      const badge = tr.querySelector('.badge');
      badge.className = 'badge ' + nextStatus;
      badge.textContent = nextStatus;
      filterRows();
    }
  </script>
<?php endif; ?>
</body>
</html>
