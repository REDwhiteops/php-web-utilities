<?php
require_once __DIR__ . '/../src/slugify.php';
require_once __DIR__ . '/../src/sanitize.php';

$input = $_GET['title'] ?? 'Hello World from REDwhiteops';
$clean = clean_text($input);
$slug = slugify($clean);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>PHP Web Utilities Demo</title>
  <style>body{font-family:Arial,sans-serif;max-width:760px;margin:40px auto;padding:0 16px;color:#222}code{background:#f4f4f4;padding:2px 6px;border-radius:4px}</style>
</head>
<body>
  <h1>PHP Web Utilities</h1>
  <p>Input: <code><?= $clean ?></code></p>
  <p>Slug: <code><?= $slug ?></code></p>
  <form method="get">
    <label>Try a title:</label>
    <input type="text" name="title" value="<?= $clean ?>" style="width:60%">
    <button type="submit">Generate</button>
  </form>
</body>
</html>
