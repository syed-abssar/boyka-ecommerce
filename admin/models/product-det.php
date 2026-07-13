<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

function product_all(mysqli $mysqli): array {
  $products = [];
  $sql = 'SELECT id, title, images_json, new_price, old_price, colors_json, sizes_json, fabric, category 
          FROM product_details ORDER BY id DESC';
  if ($result = $mysqli->query($sql)) {
    while ($row = $result->fetch_assoc()) {
      $row['images'] = json_decode((string)($row['images_json'] ?? '[]'), true) ?: [];
      $row['colors'] = json_decode((string)($row['colors_json'] ?? '[]'), true) ?: [];
      $row['sizes']  = json_decode((string)($row['sizes_json'] ?? '[]'), true) ?: [];
      $row['fabric'] = json_decode((string)($row['fabric'] ?? '[]'), true) ?: [];
      $products[] = $row;
    }
    $result->free();
  }
  return $products;
}

function product_find(mysqli $mysqli, int $id): ?array {
  $stmt = $mysqli->prepare('SELECT id, title, images_json, new_price, old_price, colors_json, sizes_json, fabric, category 
                             FROM product_details WHERE id = ?');
  if (!$stmt) return null;
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();
  $stmt->close();
  if (!$row) return null;
  $row['images'] = json_decode((string)($row['images_json'] ?? '[]'), true) ?: [];
  $row['colors'] = json_decode((string)($row['colors_json'] ?? '[]'), true) ?: [];
  $row['sizes']  = json_decode((string)($row['sizes_json'] ?? '[]'), true) ?: [];
  $row['fabric'] = json_decode((string)($row['fabric'] ?? '[]'), true) ?: [];
  return $row;
}

function product_create(
  mysqli $mysqli,
  string $title,
  array $images,
  float $newPrice,
  float $oldPrice,
  array $colors,
  array $sizes,
  string $fabric,   // yahan form se string aata hai
  string $category
): bool {
  $imagesJson = json_encode(array_values(array_filter($images, 'strlen')));
  $colorsJson = json_encode(array_values(array_filter($colors, 'strlen')));
  $sizesJson  = json_encode(array_values(array_filter($sizes, 'strlen')));

  // fabric string → array → json
  $fabricArray = array_map('trim', explode(',', $fabric));
  $fabricJson  = json_encode(array_values(array_filter($fabricArray, 'strlen')));

  $stmt = $mysqli->prepare('INSERT INTO product_details 
    (title, images_json, new_price, old_price, colors_json, sizes_json, fabric, category) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
  if (!$stmt) return false;

  $stmt->bind_param(
    'ssddssss',
    $title, $imagesJson, $newPrice, $oldPrice, $colorsJson, $sizesJson, $fabricJson, $category
  );

  $ok = $stmt->execute();
  $stmt->close();
  return $ok;
}
function product_update(
  mysqli $mysqli,
  int $id,
  string $title,
  array $images,
  float $newPrice,
  float $oldPrice,
  array $colors,
  array $sizes,
  string $fabric,   // yahan bhi string milega
  string $category
): bool {
  $imagesJson = json_encode(array_values(array_filter($images, 'strlen')));
  $colorsJson = json_encode(array_values(array_filter($colors, 'strlen')));
  $sizesJson  = json_encode(array_values(array_filter($sizes, 'strlen')));

  $fabricArray = array_map('trim', explode(',', $fabric));
  $fabricJson  = json_encode(array_values(array_filter($fabricArray, 'strlen')));

  $stmt = $mysqli->prepare('
    UPDATE product_details 
    SET title = ?, images_json = ?, new_price = ?, old_price = ?, 
        colors_json = ?, sizes_json = ?, fabric = ?, category = ? 
    WHERE id = ?
  ');
  if (!$stmt) return false;

  $stmt->bind_param(
    'ssddssssi',
    $title, $imagesJson, $newPrice, $oldPrice, 
    $colorsJson, $sizesJson, $fabricJson, $category, $id
  );

  $ok = $stmt->execute();
  $stmt->close();
  return $ok;
}

function product_delete(mysqli $mysqli, int $id): bool {
  $stmt = $mysqli->prepare('DELETE FROM product_details WHERE id = ?');
  if (!$stmt) return false;
  $stmt->bind_param('i', $id);
  $ok = $stmt->execute();
  $stmt->close();
  return $ok;
}
