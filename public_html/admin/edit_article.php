<?php
include '../includes/config.php';
include '../includes/firebaseRDB.php';

$rdb = new firebaseRDB($databaseURL);
$id = $_GET['id'] ?? '';
$data = $rdb->retrieve("/articles/$id");
$article = json_decode($data, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $category = $_POST['category'];
  $short_desc = $_POST['short_desc'];
  $content = $_POST['content'];
  $image = $_POST['image'];
  $tags = array_map('trim', explode(',', $_POST['tags'] ?? ''));
  $update = [
  "title" => $title,
  "category" => $category,
  "short_desc" => $short_desc,
  "content" => $content,
  "image" => $image,
  "tags" => $tags
];


  $rdb->update("/articles", $id, $update);
  echo "<script>alert('Updated successfully');window.location='dashboard.php';</script>";


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Article</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <h1>Edit Article</h1>
  <?php if ($article): ?>
  <form method="POST">
    <input type="text" name="title" value="<?= $article['title'] ?>" required>
<label>Category:</label>
<select name="category" required>
  <?php
  $catData = $rdb->retrieve("/categories");
  $catList = json_decode($catData, true);
  if ($catList) {
    foreach ($catList as $cat) {
      $selected = ($cat['name'] == $article['category']) ? 'selected' : '';
      echo "<option value='{$cat['name']}' $selected>{$cat['name']}</option>";
    }
  }
  ?>
</select>
    <input type="text" name="tags" value="<?= implode(',', $article['tags'] ?? []) ?>" placeholder="Tags (comma separated)">

    <input type="text" name="image" value="<?= $article['image'] ?>">
    <textarea name="short_desc"><?= $article['short_desc'] ?></textarea>
    <textarea name="content" rows="10"><?= $article['content'] ?></textarea>
    <button type="submit">Save Changes</button>
  </form>
  <?php else: ?>
    <p>Article not found.</p>
  <?php endif; ?>
</body>
</html>
