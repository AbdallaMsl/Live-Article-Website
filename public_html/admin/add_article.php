<?php
include '../includes/config.php';
include '../includes/firebaseRDB.php';
$rdb = new firebaseRDB($databaseURL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
  $title = $_POST['title'];
  $category = $_POST['category'];
  $short_desc = $_POST['short_desc'];
  $content = $_POST['content'];
  $image = $_POST['image']; // you can later replace this with upload feature
  $date = date('Y-m-d H:i');
  $tags = array_map('trim', explode(',', $_POST['tags'] ?? ''));

$data = [
  "title" => $title,
  "category" => $category,
  "short_desc" => $short_desc,
  "content" => $content,
  "image" => $image,
  "date" => $date,
  "tags" => $tags
];


  $rdb->insert("/articles", $data);
  echo "<script>alert('Article added successfully!'); window.location='dashboard.php';</script>";



}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Article</title>
  <link rel="stylesheet" href="../css/header.css" class="">
  <link rel="stylesheet" href="../css/add_article.css">
</head>
<body>
  <header class="navbar">
  <div class="logo">
    <img src="../images/logo.PNG" alt="PrimeX TV Logo">
  </div>

  <nav>
    <a href="index.php">Home</a>

    <?php
    include_once '../includes/config.php';
    include_once '../includes/firebaseRDB.php';
    $rdb_nav = new firebaseRDB($databaseURL);
    $catData = $rdb_nav->retrieve("/categories");
    $categories = json_decode($catData, true);

    if ($categories) {
      foreach ($categories as $cat) {
        $name = htmlspecialchars($cat['name']);
        echo "<a href='../views/category.php?cat=" . urlencode($name) . "'>$name</a>";
      }
    }
    ?>

    <a href="dashboard.php">Admin</a>
        <a href="categories.php">Add Category</a>

  </nav>
</header>
  <h1>Add New Article</h1>
 <form method="POST">
  <input type="text" name="title" placeholder="Title" required>
<!-- 🔽 Dropdown for categories -->
<label>Category:</label>
<select name="category" required>
  <option value="">Select Category</option>
  <?php
  $catData = $rdb->retrieve("/categories");
  $catList = json_decode($catData, true);
  if ($catList) {
    foreach ($catList as $cat) {
      echo "<option value='{$cat['name']}'>{$cat['name']}</option>";
    }
  }
  ?>
</select>
  <input type="text" name="image" placeholder="Image URL">
  <textarea name="short_desc" placeholder="Short Description"></textarea>
  <textarea name="content" placeholder="Full Article Content" rows="10"></textarea>

  <!-- ✅ New tags field -->
  <input type="text" name="tags" placeholder="Tags (comma separated)">
  
  <button type="submit">Add</button>
</form>

</body>
</html>
