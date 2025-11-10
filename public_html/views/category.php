<?php
include '../includes/config.php';
include '../includes/firebaseRDB.php';
include '../includes/header.php';

$rdb = new firebaseRDB($databaseURL);
$cat = $_GET['cat'] ?? '';
$data = $rdb->retrieve("/articles");
$articles = json_decode($data, true);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Content-Language" content="ar">
  <title>الأخبار - <?= htmlspecialchars($cat) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <style>
 
     
    img {
      -webkit-user-drag: none;
      user-drag: none;
      pointer-events: none;
    }
    body {
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
    }

  </style>
</head>
<body>

<!-- ===== عنوان الفئة ===== -->
<section class="hero">
  <h1 style="color:black;text-align:center"> أخبار <?= htmlspecialchars($cat) ?></h1>
</section>

<!-- ===== عرض الأخبار حسب الفئة ===== -->
<section class="news-grid">
<?php
$found = false;

if ($articles) {
  foreach ($articles as $id => $article) {
    if (strtolower($article['category']) == strtolower($cat)) {
      echo "
      <div class='news-card'>
        <div class='news-image'>
          <img src='{$article['image']}' alt='{$article['title']}'>
        </div>
        <div class='news-info'>
          <h2>{$article['title']}</h2>
          <p>{$article['short_desc']}</p>
          <a href='article.php?id=$id' class='btn'>اقرأ المزيد</a>
        </div>
      </div>";
      $found = true;
    }
  }
}

if (!$found) {
  echo "<p style='text-align:center;color:#999;'>لا توجد مقالات ضمن هذه الفئة حالياً.</p>";
}
?>
</section>

<?php include '../includes/footer.php'; ?>
</body>
</html>
