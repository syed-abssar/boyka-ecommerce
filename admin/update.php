<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/models/product-det.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  header('Location: /boyka/admin/index.php');
  exit;
}
$errors = [];
$product = product_find($mysqli, $id);
if (!$product) {
  header('Location: /boyka/admin/index.php');
  exit;
}

function handle_image_uploads_update(array $existing): array {
  $savedUrls = $existing;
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
  return array_slice($savedUrls, 0, 5);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $existing = (array)($product['images'] ?? []);

  // 🚩 handle removed images
  $removeList = json_decode($_POST['remove_images'] ?? '[]', true);
  if ($removeList) {
    foreach ($removeList as $imgPath) {
      // remove from array
      $existing = array_filter($existing, fn($p) => $p !== $imgPath);

      // delete file physically
      $filePath = __DIR__ . '/..' . str_replace('/boyka', '', $imgPath);
      if (is_file($filePath)) {
        @unlink($filePath);
      }
    }
    // reset array indexes
    $existing = array_values($existing);
  }

  // 🚩 add new uploads
  $images = handle_image_uploads_update($existing);

  // 🚩 reorder for main image
  $mainImage = trim($_POST['main_image'] ?? '');
  if ($mainImage && in_array($mainImage, $images, true)) {
    // move mainImage to 0 index
    $images = array_values(array_merge([$mainImage], array_diff($images, [$mainImage])));
  }

  $newPrice = (float)($_POST['new_price'] ?? 0);
  $oldPrice = (float)($_POST['old_price'] ?? 0);
  $colors = array_values(array_filter(array_map('trim', explode(',', $_POST['colors'] ?? ''))));
  $sizes = array_values(array_filter(array_map('trim', explode(',', $_POST['sizes'] ?? ''))));
  $fabric = trim($_POST['fabric'] ?? '');
  $category = trim($_POST['category'] ?? '');

  if ($title === '') $errors[] = 'Title is required';
  if ($newPrice <= 0) $errors[] = 'New price must be greater than 0';
  if (!$images) $errors[] = 'At least one image is required';

  if (!$errors) {
    if (product_update($mysqli, $id, $title, $images, $newPrice, $oldPrice, $colors, $sizes, $fabric, $category)) {
      header('Location: /boyka/admin/index.php');
      exit;
    } else {
      $errors[] = 'Failed to update product';
    } 
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BOYKA Admin · Update</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    .main-img {
    border: 4px solid rgb(64, 99, 108) !important; /* green highlight */
    box-shadow: 2px 2px 6px rgba(68, 109, 119, 0.6);
  }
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
          <a href="/boyka/admin/order_history.php">Order History</a>
          <a class="active" href="#">Update</a>
          <a href="/boyka/admin/logout.php">Logout</a>
        </nav>
      </aside>
      <main class="content">
        <div class="title">Update product</div>
        <section class="card">
          <?php if ($errors): ?>
            <div class="error" style="background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);color:#fecaca;padding:10px 12px;border-radius:10px;margin-bottom:10px"><?php echo htmlspecialchars(implode(' · ', $errors)); ?></div>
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
              <input id="title" name="title" placeholder="Product title" value="<?php echo htmlspecialchars($_POST['title'] ?? $product['title'] ?? ''); ?>" />
            </div>
            <div class="field">
              <label for="new_price">New price</label>
              <input id="new_price" name="new_price" type="number" step="0.01" min="0" placeholder="0.00" value="<?php echo htmlspecialchars($_POST['new_price'] ?? (string)($product['new_price'] ?? '')); ?>" />
            </div>
            <div class="field">
              <label for="old_price">Old price (optional)</label>
              <input id="old_price" name="old_price" type="number" step="0.01" min="0" placeholder="0.00" value="<?php echo htmlspecialchars($_POST['old_price'] ?? (string)($product['old_price'] ?? '')); ?>" />
            </div>
            <div class="field">
              <label for="images">Images (up to 5 files)</label>
              <input id="images" name="images[]" type="file" accept="image/*" multiple />

              <?php 
                $imgs = $product['images'] ?? []; 
                if ($imgs): 
              ?>
                <div style="margin-top:10px;color:#94a3b8">Current images:</div>
                <div id="current-images" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:6px">
                  <?php foreach (array_slice($imgs,0,5) as $index => $img): ?>
                    <div class="img-wrapper" style="position:relative;display:inline-block">
                      <img src="<?php echo htmlspecialchars($img); ?>" 
                          data-name="<?php echo htmlspecialchars($img); ?>"
                          data-type="existing"
                          class="preview-img <?php echo $index === 0 ? 'main-img' : ''; ?>"
                          style="width:60px;height:60px;border-radius:8px;border:1px solid #0b1220;object-fit:cover;cursor:pointer" />
                      <span class="remove-btn" 
                            data-type="existing" 
                            data-name="<?php echo htmlspecialchars($img); ?>" 
                            style="position:absolute;top:-6px;right:-6px;background:#ef4444;color:#fff;border-radius:50%;padding:2px 6px;cursor:pointer;font-size:12px;display:none">×</span>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <!-- Preview for new images -->
              <div id="preview" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px"></div>

              <!-- Hidden inputs -->
              <input type="hidden" name="remove_images" id="remove_images" value="">
              <input type="hidden" name="main_image" id="main_image" value="<?php echo $imgs[0] ?? ''; ?>">
            </div>
            <div class="field">
              <label for="colors">Colors (comma separated)</label>
              <?php $colorsVal = implode(', ', (array)($product['colors'] ?? [])); ?>
              <input id="colors" name="colors" placeholder="red, blue, green" value="<?php echo htmlspecialchars($_POST['colors'] ?? $colorsVal); ?>" />
            </div>
            <div class="field">
              <label for="sizes">Sizes (comma separated)</label>
              <?php $sizesVal = implode(', ', (array)($product['sizes'] ?? [])); ?>
              <input id="sizes" name="sizes" placeholder="S, M, L, XL" value="<?php echo htmlspecialchars($_POST['sizes'] ?? $sizesVal); ?>" />
            </div>
            <div class="field">
              <label for="fabric">Fabric (comma separated)</label>
              <?php $fabricVal = implode(', ', (array)($product['fabric'] ?? [])); ?>
              <input id="fabric" name="fabric" placeholder="Cotton, Leather, ..." value="<?php echo htmlspecialchars($_POST['fabric'] ?? $fabricVal); ?>" />
            </div>
            <div class="actions">
              <button class="btn" type="submit">Update</button>
              <a class="btn" href="/boyka/admin/index.php" style="background:rgba(2,6,23,.5);border:1px solid #0b1220">Cancel</a>
            </div>
          </form>
        </section>
      </main>
    </div>
    <script>
  const input = document.getElementById("images");
  const preview = document.getElementById("preview");
  const removeImagesInput = document.getElementById("remove_images");
  const mainImageInput = document.getElementById("main_image");
  let removeList = [];

  // Show remove button on hover
  document.addEventListener("mouseover", e => {
    if (e.target.closest(".img-wrapper")) {
      e.target.closest(".img-wrapper").querySelector(".remove-btn").style.display = "block";
    }
  });
  document.addEventListener("mouseout", e => {
    if (e.target.closest(".img-wrapper")) {
      e.target.closest(".img-wrapper").querySelector(".remove-btn").style.display = "none";
    }
  });

  // Handle remove click
  document.addEventListener("click", e => {
    if (e.target.classList.contains("remove-btn")) {
      const wrapper = e.target.closest(".img-wrapper");
      const type = e.target.dataset.type;
      const name = e.target.dataset.name;

      if (type === "existing") {
        removeList.push(name);
        removeImagesInput.value = JSON.stringify(removeList);
      }

      wrapper.remove();

      // If removed image was main → reset hidden input
      if (mainImageInput.value === name) {
        mainImageInput.value = "";
        document.querySelectorAll(".preview-img").forEach(img => img.classList.remove("main-img"));
      }
    }
  });

  // Handle main image select (click on any image)
  document.addEventListener("click", e => {
    if (e.target.classList.contains("preview-img")) {
      document.querySelectorAll(".preview-img").forEach(img => img.classList.remove("main-img"));
      e.target.classList.add("main-img");
      mainImageInput.value = e.target.dataset.name || e.target.src; // save main image
    }
  });

  // Add new images dynamically
  input.addEventListener("change", () => {
    Array.from(input.files).forEach(file => {
      const reader = new FileReader();
      reader.onload = e => {
        const div = document.createElement("div");
        div.className = "img-wrapper";
        div.style = "position:relative;display:inline-block";
        div.innerHTML = `
          <img src="${e.target.result}" 
               data-type="new" 
               data-name="${file.name}" 
               class="preview-img" 
               style="width:60px;height:60px;border-radius:8px;border:1px solid #0b1220;object-fit:cover;cursor:pointer" />
          <span class="remove-btn" data-type="new" data-name="${file.name}" 
                style="position:absolute;top:-6px;right:-6px;background:#ef4444;color:#fff;border-radius:50%;padding:2px 6px;cursor:pointer;font-size:12px;display:none">×</span>
        `;
        preview.appendChild(div);
      };
      reader.readAsDataURL(file);
    });
  });
</script>


  </body>
  </html>

