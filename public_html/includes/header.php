<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alraeesya</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header class="navbar">
  <div class="logo">
    <img src="../images/logo.PNG" alt="PrimeX TV Logo">
  </div>

  <nav>
    <a href="../views/public.php">الصفحة الرئيسية</a>

    <?php
    include_once 'includes/config.php';
    include_once 'includes/firebaseRDB.php';
    $rdb_nav = new firebaseRDB($databaseURL);
    $catData = $rdb_nav->retrieve("/categories");
    $categories = json_decode($catData, true);

    if ($categories) {
      foreach ($categories as $cat) {
        $name = htmlspecialchars($cat['name']);
        echo "<a href='category.php?cat=" . urlencode($name) . "'>$name</a>";
      }
    }
    ?>

  </nav>
</header>

<!-- Banner under nav -->
<div class="banner">
  <img src="../images/channels4_banner.jpg" alt="PrimeX TV Banner">
</div>

<main>
