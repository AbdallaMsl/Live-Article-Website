<?php
include '../includes/config.php';
include '../includes/firebaseRDB.php';

$rdb = new firebaseRDB($databaseURL);

// --- ADD CATEGORY ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_name'])) {
  $name = trim($_POST['category_name']);
  if ($name !== "") {
    $rdb->insert("/categories", ["name" => $name]);
    echo "<script>alert('Category added successfully'); window.location='categories.php';</script>";
  }
}

// --- DELETE CATEGORY ---
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $rdb->delete("/categories", $id);
  echo "<script>window.location='categories.php';</script>";
}

// --- FETCH ALL CATEGORIES ---
$data = $rdb->retrieve("/categories");
$categories = json_decode($data, true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Categories</title>
  <link rel="stylesheet" href="../css/style.css">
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
  <h1 style="text-align:center;color:gold;">🗂 Manage Categories</h1>

  <form method="POST" style="text-align:center;margin:20px;">
    <input type="text" name="category_name" placeholder="New Category Name" required>
    <button type="submit">Add</button>
  </form>

  <table style="width:60%;margin:auto;border-collapse:collapse;background:#222;color:white;">
    <tr style="background:#000;">
      <th style="padding:10px;">Category Name</th>
      <th>Actions</th>
    </tr>

    <?php
    if ($categories) {
      foreach ($categories as $id => $cat) {
        echo "
        <tr>
          <td style='padding:10px;'>{$cat['name']}</td>
          <td><a href='?delete=$id' style='color:red;' onclick='return confirm(\"Delete this category?\")'>🗑 Delete</a></td>
        </tr>";
      }
    } else {
      echo "<tr><td colspan='2' style='text-align:center;'>No categories found.</td></tr>";
    }
    ?>
  </table>

  <div style="text-align:center;margin-top:30px;">
    <a href='dashboard.php' style='color:gold;text-decoration:none;'>← Back to Dashboard</a>
  </div>
</body>
</html>
