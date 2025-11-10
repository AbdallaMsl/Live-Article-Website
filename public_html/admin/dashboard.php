<?php
include '../includes/config.php';
include '../includes/firebaseRDB.php';

$rdb = new firebaseRDB($databaseURL);
$data = $rdb->retrieve("/articles");
$articles = json_decode($data, true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | PrimeX TV</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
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
<body>
  <h1 style="text-align:center;color:gold;">📰 PrimeX TV — Admin Dashboard</h1>
  <div style="text-align:center;margin:20px;">
    <a href="add_article.php" class="btn" style="background:gold;padding:10px 20px;border-radius:10px;color:black;text-decoration:none;">➕ Add New Article</a>
  </div>

  <table style="width:90%;margin:auto;border-collapse:collapse;background:#222;color:white;">
    <tr style="background:#000;">
      <th style="padding:10px;">Title</th>
      <th>Category</th>
      <th>Date</th>
      <th>Actions</th>
    </tr>

    <?php
    if ($articles) {
      foreach ($articles as $id => $article) {
        echo "
        <tr>
          <td style='padding:10px;'>{$article['title']}</td>
          <td>{$article['category']}</td>
          <td>{$article['date']}</td>
          <td>
            <a href='edit_article.php?id=$id' style='color:gold;'>✏️ Edit</a> |
            <a href='delete_article.php?id=$id' style='color:red;' onclick='return confirm(\"Are you sure?\")'>🗑 Delete</a>
          </td>
        </tr>";
      }
    } else {
      echo "<tr><td colspan='4' style='text-align:center;'>No articles found.</td></tr>";
    }
    ?>
  </table>
</body>
</html>
