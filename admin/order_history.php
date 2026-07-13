<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/models/product-det.php';
require_login();

if (isset($_GET['delete'])) {
  $id = (int)($_GET['delete'] ?? 0);
  if ($id > 0) {
    product_delete($mysqli, $id);
    header('Location: /boyka/admin/index.php');
    exit;
  }
}

$products = product_all($mysqli);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BOYKA Admin · Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style>
    :root{--bg:#0f172a;--panel:#111827;--muted:#94a3b8;--text:#e5e7eb;--brand:#7c3aed;--brand-2:#06b6d4;--accent:#1f2937;--success:#10b981;--danger:#ef4444}
    *{box-sizing:border-box}body{margin:0;font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:linear-gradient(135deg,#f8fafc,#eef2ff 45%,#e0e7ff);color:var(--text)}
    .layout{display:flex;min-height:100vh}
    .sidebar{width:260px;background:linear-gradient(180deg,var(--panel),#0b1220);border-right:1px solid #0b1220;padding:28px 18px;position:sticky;top:0;height:100vh}
    .brand{display:flex;align-items:center;gap:10px;margin-bottom:28px}
    .brand-logo{width:36px;height:36px;border-radius:12px;background:linear-gradient(135deg,var(--brand),var(--brand-2));box-shadow:0 10px 30px rgba(124,58,237,.35)}
    .brand-title{font-weight:700;letter-spacing:.3px}
    .nav a{display:flex;align-items:center;gap:10px;color:var(--muted);text-decoration:none;padding:12px 14px;border-radius:12px;margin:6px 0;transition:.2s}
    .nav a:hover{color:var(--text);background:rgba(124,58,237,.12);box-shadow:inset 0 0 0 1px rgba(124,58,237,.22)}
    .nav a.active{color:#fff;background:linear-gradient(135deg,rgba(124,58,237,.25),rgba(6,182,212,.25));box-shadow:inset 0 0 0 1px rgba(124,58,237,.35)}
    .content{flex:1;padding:28px}
    .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}
    .title{font-size:22px;font-weight:600;color: #000;}
    .actions a{display:inline-block;background:linear-gradient(135deg,var(--brand),var(--brand-2));padding:10px 14px;border-radius:10px;color:#fff;text-decoration:none;box-shadow:0 10px 25px rgba(124,58,237,.35)}
    .card{background:rgba(17,24,39,.6);backdrop-filter:blur(8px);border:1px solid #0b1220;border-radius:16px;box-shadow:0 10px 30px rgba(2,6,23,.6);padding:16px}
    table{width:100%;border-collapse:separate;border-spacing:0 10px}
    thead th{color:var(--muted);font-weight:600;text-align:center;padding:12px 14px; text-overflow: inherit !important;}
    tbody tr{background:#ffffffcc;border:1px solid #e2e8f0}
    tbody td{padding:14px}
    tbody tr{transition:.2s;border-radius:14px}
    tbody tr:hover{transform:translateY(-2px);box-shadow:0 14px 30px rgba(2,6,23,.8)}
    .thumb{width:54px;height:54px;border-radius:10px;object-fit:cover;border:1px solid #e2e8f0}
    .price{color:#8b9bdd;font-weight:600}
    .badge{display:inline-block;padding:6px 10px;border-radius:999px;font-size:12px}
    .badge.ok{background:rgba(16,185,129,.12);color:#34d399;border:1px solid rgba(16,185,129,.3)}
    .btn{display:inline-block;padding:8px 12px;border-radius:10px;text-decoration:none;font-weight:600;margin: 4px;}
    .btn.edit{background:rgba(6, 181, 212, 0.09);color:#49c9da;border:1px solid rgba(6, 181, 212, 0.55)}
    .btn.delete{background:rgba(239, 68, 68, 0.14);color:#ea8e8e;border:1px solid rgba(239,68,68,.3)}
    .text-dark{color: black;}
    td {vertical-align: middle;word-wrap: break-word;max-width: 200px; /* optional: ek limit set kar do */}
.color-badge, .size-badge, .fabric-badge {display: inline-block;margin: 2px;padding: 5px 10px;font-size: 13px;border-radius: 8px;background: #f3f4f6;
  color: #111;border: 1px solid #e2e8f0;}
  /* Keep horizontal overflow inside table area */
  .table-scroll{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
  .table-scroll table{min-width:1000px}
  .content {
  flex: 1;
  padding: 28px;
  overflow-x: hidden;   /* Prevent page-level horizontal scroll */
}

table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 10px;
  table-layout: fixed; /* ✅ Prevent table overflow */
}

thead th, tbody td {
  white-space: nowrap; /* ✅ Prevent unwanted wrapping */
  text-overflow: ellipsis;
  overflow: hidden;
}

tbody td {
  max-width: 180px; /* ✅ Column width control */
  word-break: break-word; /* ✅ Break long words safely */
}
.color-badge, .size-badge, .fabric-badge {
  display: inline-block;
  margin: 2px;
  padding: 5px 10px;
  font-size: 13px;
  border-radius: 8px;
  background: #f3f4f6;
  color: #111;
  border: 1px solid #e2e8f0;
}

/* Wrapper cell ke liye */
.table-cell-wrapper {
  max-width: 150px;
  overflow: hidden;
  white-space: nowrap;
  text-overflow: ellipsis;
  display: inline-block;
  vertical-align: top;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative; /* ✅ container for popover */
}
/* Popover box which shows full content without layout shift */
tbody tr, tbody td {
  position: relative;   /* taake popover properly stack ho sake */
  z-index: 1;
}
.table-cell-wrapper .popover-box {
  display: none;
  position: absolute;
  left: 0;
  top: 100%;
  width: max-content;
  max-width: 50vw;
  max-height: 30vh;
  overflow: auto;
  white-space: normal;
  overflow: hidden;
  background: #fff;
  padding: 6px;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.25);
  z-index: 9999;  /* zyada high rakhna */
}

td:hover {
  overflow: visible;
  z-index: 10; /* overlap ke liye */
}

/* ✅ Sirf usi wrapper ke liye popover show ho jisme hover ho */
.table-cell-wrapper:hover .popover-box {
  display: block;
}
.table-cell-wrapper:hover{overflow:visible}
.table-cell-wrapper:hover .popover-box{display:block}

    /* Ensure Actions column is always fully visible */
    thead th.actions-col {
  min-width: 220px;
  text-align: center; /* ✅ center align heading */
}

    td.actions-cell{max-width:none;overflow:visible;text-overflow:clip;white-space:nowrap}
    .row{display:grid;grid-template-columns:1fr;gap:10px}
    @media(min-width:860px){.row{grid-template-columns:2fr 1fr}}
    
  </style>
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-logo"></div>
        <div class="brand-title">BOYKA</div>
      </div>
      <nav class="nav">
        <a href="/boyka/admin/index.php">Dashboard</a>
        <a href="/boyka/admin/create.php">Create</a>
        <a class="active" href="/boyka/admin/order_history.php">Order History</a>
        <a href="/boyka/admin/logout.php">Logout</a>
      </nav>
    </aside>
    <main class="content">
      <div class="topbar">
        <div class="title">Dashboard</div>
        <div class="actions"><a href="/boyka/admin/create.php">+ Add product</a></div>
      </div>
      <div class="row">
        <section class="card" style="grid-column:1 / -1;">
          <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Order No</th>
                <th>username</th>
                <th>Email</th>
                <th>Category</th>
                <th>Images</th>
                <th>Tittle</th>
                <th>Color</th>
                <th>Size</th>
                <th>Fabric</th>
                <th>Address</th>
                <th>Phone No</th>
                <th>Price</th>
                <th>Status</th>
                <th class="actions-col" style="text-align:center; width:17%">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($products)): ?>
              <tr>
                <td colspan="5" style="color:var(--muted);padding:18px;">No products found. Click "Add product" to create one.</td>
              </tr>
              <?php else: ?>
              <?php foreach ($products as $p): ?>
              <tr class="text-dark">
                <?php $firstImg = ($p['images'][0] ?? ''); ?>
                <td><img class="thumb" src="<?php echo htmlspecialchars($firstImg); ?>" alt=""></td>
                <td title="<?php echo htmlspecialchars($p['category'] ?? '-'); ?>"><?php echo htmlspecialchars($p['category'] ?? '-'); ?></td>
                <td title="<?php echo htmlspecialchars($p['title'] ?? '-'); ?>">
                  <div class="table-cell-wrapper">
                    <?php echo htmlspecialchars($p['title'] ?? '-'); ?>
                    <div class="popover-box"><?php echo htmlspecialchars($p['title'] ?? '-'); ?></div>
                  </div>
                </td>
                <td class="price">$<?php echo number_format((float)($p['new_price'] ?? 0), 2); ?></td>
                <td style="color:#607695;">$<?php echo number_format((float)($p['old_price'] ?? 0), 2); ?></td>
                 <td>
                   <div class="table-cell-wrapper">
                     <?php 
                       $colors = json_decode($p['colors_json'], true);
                       if (!empty($colors)) {
                         foreach ($colors as $c) {
                           echo "<span class='color-badge'>" . htmlspecialchars($c) . "</span>";
                         }
                       } else {
                         echo "-";
                       }
                     ?>
                     <div class="popover-box">
                       <?php 
                         if (!empty($colors)) {
                           foreach ($colors as $c) {
                             echo "<span class='color-badge'>" . htmlspecialchars($c) . "</span>";
                           }
                         } else {
                           echo "-";
                         }
                       ?>
                     </div>
                   </div>
                 </td>

                 <td title="<?php echo htmlspecialchars($p['sizes_json'] ?? ''); ?>">
                   <div class="table-cell-wrapper">
                     <?php 
                       $sizes = json_decode($p['sizes_json'], true);
                       if (!empty($sizes)) {
                         foreach ($sizes as $s) {
                           echo "<span class='size-badge'>" . htmlspecialchars($s) . "</span>";
                         }
                       } else {
                         echo "-";
                       }
                     ?>
                     <div class="popover-box">
                       <?php 
                         if (!empty($sizes)) {
                           foreach ($sizes as $s) {
                             echo "<span class='size-badge'>" . htmlspecialchars($s) . "</span>";
                           }
                         } else {
                           echo "-";
                         }
                       ?>
                     </div>
                   </div>
                 </td>
                 <td title="<?php echo htmlspecialchars(is_array($p['fabric']) ? implode(', ', $p['fabric']) : (string)($p['fabric'] ?? '')); ?>">
                   <div class="table-cell-wrapper">
                     <?php 
                       $fabric = $p['fabric']; // already array hai
                       if (!empty($fabric)) {
                         foreach ($fabric as $f) {
                           echo "<span class='size-badge'>" . htmlspecialchars($f) . "</span>";
                         }
                       } else {
                         echo "-";
                       }
                     ?>
                     <div class="popover-box">
                       <?php 
                         if (!empty($fabric)) {
                           foreach ($fabric as $f) {
                             echo "<span class='size-badge'>" . htmlspecialchars($f) . "</span>";
                           }
                         } else {
                           echo "-";
                         }
                       ?>
                     </div>
                   </div>
                 </td>
                <td><span class="badge ok">Active</span></td>
                <td class="actions-cell" style="text-align:right; width:auto;">
                  <a class="btn edit" href="/boyka/admin/update.php?id=<?php echo (int)$p['id']; ?>">Edit</a>
                  <a class="btn delete" href="/boyka/admin/index.php?delete=<?php echo (int)$p['id']; ?>" onclick="return confirm('Delete this product?');">Delete</a>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
          </div>
        </section>
      </div>
    </main>
  </div>
</body>
</html>


