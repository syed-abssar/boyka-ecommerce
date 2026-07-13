<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/models/product-det.php';
require_login();

$errors = [];
function handle_image_uploads(): array {
  $savedUrls = [];
  if (empty($_FILES['images']) || empty($_FILES['images']['name'])) {
    return $savedUrls;
  }
  $uploadDir = realpath(__DIR__ . '/../assets/images/product');
  if ($uploadDir === false) {
    $uploadDir = __DIR__ . '/../assets/images/product';
  }
  if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0777, true);
  }
  $names = $_FILES['images']['name'];
  $tmpNames = $_FILES['images']['tmp_name'];
  $errorsArr = $_FILES['images']['error'];
  $types = $_FILES['images']['type'];
  $count = is_array($names) ? min(count($names), 5) : 0;
  for ($i = 0; $i < $count; $i++) {
    if ($errorsArr[$i] !== UPLOAD_ERR_OK) { continue; }
    $tmp = $tmpNames[$i];
    if (!is_uploaded_file($tmp)) { continue; }
    $finfo = @finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $tmp) : '';
    if ($finfo) { finfo_close($finfo); }
    if (!in_array($mime, ['image/jpeg','image/png','image/webp','image/gif'])) { continue; }
    $ext = pathinfo($names[$i], PATHINFO_EXTENSION) ?: 'jpg';
    $base = pathinfo($names[$i], PATHINFO_FILENAME);
    $base = preg_replace('/[^A-Za-z0-9_-]/', '-', $base);
    $unique = $base . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . strtolower($ext);
    $destPath = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $unique;
    if (move_uploaded_file($tmp, $destPath)) {
      $savedUrls[] = '/boyka/assets/images/product/' . $unique;
    }
  }
  return $savedUrls;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $images = handle_image_uploads();
  $newPrice = (float)($_POST['new_price'] ?? 0);
  $oldPrice = (float)($_POST['old_price'] ?? 0);
  $colors = array_values(array_filter(array_map('trim', explode(',', $_POST['colors'] ?? ''))));
  $sizes = array_values(array_filter(array_map('trim', explode(',', $_POST['sizes'] ?? ''))));
  $fabric = trim($_POST['fabric'] ?? '');
  $category = trim($_POST['category'] ?? ''); // 🔥 yeh line add karo

  if ($title === '') $errors[] = 'Title is required';
  if ($newPrice <= 0) $errors[] = 'New price must be greater than 0';
  if (!$images) $errors[] = 'At least one image URL is required';
  
  if (!$errors) {
    if (product_create($mysqli, $title, $images, $newPrice, $oldPrice, $colors, $sizes, $fabric, $category)) { // 🔥 yahan category bhejo
      header('Location: /boyka/admin/index.php');
      exit;
    } else {
      $errors[] = 'Failed to create product';
    }
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BOYKA Admin · Create</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style>
    :root{--bg:#0f172a;--panel:#111827;--muted:#94a3b8;--text:#e5e7eb;--brand:#7c3aed;--brand-2:#06b6d4}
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
    .title{font-size:22px;font-weight:600;margin-bottom:16px;color:#0f172a}
    .card{background:rgba(17,24,39,.6);backdrop-filter:blur(8px);border:1px solid #0b1220;border-radius:16px;box-shadow:0 10px 30px rgba(2,6,23,.6);padding:16px;max-width:680px}
    .field{margin:12px 0}
    label{display:block;color:var(--muted);margin-bottom:6px}
    input{width:100%;padding:12px 12px;border-radius:12px;border:1px solid #0b1220;background:rgba(2,6,23,.5);color:var(--text)}
    .actions{margin-top:14px}
    select.input-select {
  width: 100%;
  padding: 12px 12px;
  border-radius: 12px;
  border: 1px solid #0b1220;
  background: rgba(2,6,23,.5);
  color: var(--text);
  appearance: none;
  cursor: pointer;
}
select.input-select:focus {
  outline: none;
  border-color: var(--brand);
  box-shadow: 0 0 0 2px rgba(124,58,237,.3);
}

    .btn{display:inline-block;background:linear-gradient(135deg,var(--brand),var(--brand-2));padding:10px 14px;border-radius:10px;color:#fff;text-decoration:none;border:0;cursor:pointer}
    .error{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);color:#fecaca;padding:10px 12px;border-radius:10px;margin-bottom:10px}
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
          <a class="active" href="/boyka/admin/create.php">Create</a>
          <a href="/boyka/admin/order_history.php">Order History</a>
          <a href="/boyka/admin/logout.php">Logout</a>
        </nav>
      </aside>
      <main class="content">
        <div class="title">Create product</div>
        <section class="card">
          <?php if ($errors): ?>
            <div class="error"><?php echo htmlspecialchars(implode(' · ', $errors)); ?></div>
          <?php endif; ?>
          <form method="post" enctype="multipart/form-data">
          <div class="field">
            <label for="category">Category</label>
            <select id="category" name="category" class="input-select">
              <option value="men_jacket"  <?php echo (($_POST['category'] ?? $product['category'] ?? '') === 'men_jacket') ? 'selected' : ''; ?>>Men Jacket</option>
              <option value="women_jacket"<?php echo (($_POST['category'] ?? $product['category'] ?? '') === 'women_jacket') ? 'selected' : ''; ?>>Women Jacket</option>
              <option value="bags"        <?php echo (($_POST['category'] ?? $product['category'] ?? '') === 'bags') ? 'selected' : ''; ?>>Bags</option>
              <option value="gloves"      <?php echo (($_POST['category'] ?? $product['category'] ?? '') === 'gloves') ? 'selected' : ''; ?>>Gloves</option>
            </select>
          </div>
            <div class="field">
              <label for="title">Title</label>
              <input id="title" name="title" placeholder="Product title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" />
            </div>
            <div class="field">
              <label for="new_price">New price</label>
              <input id="new_price" name="new_price" type="number" step="0.01" min="0" placeholder="0.00" value="<?php echo htmlspecialchars($_POST['new_price'] ?? ''); ?>" />
            </div>
            <div class="field">
              <label for="old_price">Old price (optional)</label>
              <input id="old_price" name="old_price" type="number" step="0.01" min="0" placeholder="0.00" value="<?php echo htmlspecialchars($_POST['old_price'] ?? ''); ?>" />
            </div>
            <div class="field">
              <label for="images">Images (up to 5 files)</label>
              <input id="images" name="images[]" type="file" accept="image/*" multiple />
              <div id="preview" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2"></div>
            </div>
            <div class="field">
              <label for="colors">Colors (comma separated)</label>
              <input id="colors" name="colors" placeholder="red, blue, green" value="<?php echo htmlspecialchars($_POST['colors'] ?? ''); ?>" />
            </div>
            <div class="field">
              <label for="sizes">Sizes (comma separated)</label>
              <input id="sizes" name="sizes" placeholder="S, M, L, XL" value="<?php echo htmlspecialchars($_POST['sizes'] ?? ''); ?>" />
            </div>
            <div class="field">
              <label for="fabric">Fabric (comma separated)</label>
              <input id="fabric" name="fabric" placeholder="Cotton, Leather, ..." value="<?php echo htmlspecialchars($_POST['fabric'] ?? ''); ?>" />
            </div>
            <div class="actions">
              <button class="btn" type="submit">Create</button>
              <a class="btn" href="/boyka/admin/index.php" style="background:rgba(2,6,23,.5);border:1px solid #0b1220">Cancel</a>
            </div>
          </form>
        </section>
      </main>
    </div>
<script>
const input = document.getElementById('images');
const preview = document.getElementById('preview');
let filesArray = [];

input.addEventListener('change', () => {
  filesArray = Array.from(input.files);
  renderPreviews();
});

function renderPreviews() {
  preview.innerHTML = ''; // Clear old previews

  filesArray.forEach((file, index) => {
    const reader = new FileReader();
    reader.onload = e => {
      const div = document.createElement('div');
      div.className = "relative group";

      div.innerHTML = `
        <img src="${e.target.result}" alt="Preview" class="w-full h-28 mt-2 object-cover rounded-lg shadow-md border" />
        <button type="button" 
          class="absolute top-2 right-2 bg-black bg-opacity-60 text-white rounded-full w-7 h-7 flex items-center justify-center opacity-0 group-hover:opacity-100 transition"
          onclick="removeImage(${index})">
          ✕
        </button>
      `;

      preview.appendChild(div);
    };
    reader.readAsDataURL(file);
  });

  updateFileInput();
}

function removeImage(index) {
  filesArray.splice(index, 1);
  renderPreviews();
}

function updateFileInput() {
  const dataTransfer = new DataTransfer();
  filesArray.forEach(file => dataTransfer.items.add(file));
  input.files = dataTransfer.files; // update real input
}
</script>
  </body>
  </html>

