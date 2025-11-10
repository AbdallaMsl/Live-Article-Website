<?php
include '../includes/config.php';
include '../includes/firebaseRDB.php';
include '../includes/header.php';

$rdb = new firebaseRDB($databaseURL);
$tag = strtolower($_GET['tag'] ?? '');
$data = $rdb->retrieve("/articles");
$articles = json_decode($data, true);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Content-Language" content="ar">
  <title>المقالات المرتبطة بـ "<?= htmlspecialchars($tag) ?>" - برايم إكس الإخبارية</title>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      direction: rtl;
      text-align: right;
      font-family: 'Tajawal', sans-serif;
      background: #0f0f0f;
      color: #eee;
      margin: 0;
      padding: 0;
    }
    .hero h1 {
      text-align: right;
      color: #d4af37;
      margin: 40px 30px 20px;
      border-right: 4px solid #d4af37;
      padding-right: 10px;
      font-size: 1.6rem;
    }
    .news-grid {
      display: flex;
      flex-direction: column;
      gap: 18px;
      padding: 20px;
      max-width: 1100px;
      margin: 0 auto;
    }
    .news-card {
      display: flex;
      flex-direction: row-reverse;
      justify-content: space-between;
      background: #181818;
      border-radius: 12px;
      border: 1px solid rgba(212,175,55,0.1);
      overflow: hidden;
      transition: 0.3s;
    }
    .news-card:hover {
      box-shadow: 0 0 20px rgba(212,175,55,0.2);
      transform: translateY(-3px);
    }
    .news-info {
      flex: 1;
      padding: 20px;
    }
    .news-info h2 {
      color: #d4af37;
      font-size: 1.2rem;
      margin-bottom: 6px;
    }
    .news-info p {
      color: #ccc;
      font-size: 0.9rem;
      line-height: 1.6;
      margin-bottom: 10px;
    }
    .news-image {
      flex: 0 0 300px;
      height: 180px;
      overflow: hidden;
    }
    .news-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: 0.3s;
    }
    .news-card:hover img {
      transform: scale(1.05);
    }
    .btn {
      display: inline-block;
      background: #d4af37;
      color: #000;
      text-decoration: none;
      padding: 7px 16px;
      border-radius: 6px;
      font-size: 0.85rem;
      font-weight: 600;
      transition: 0.2s;
    }
    .btn:hover {
      background: #e0c065;
    }
    @media (max-width: 768px) {
      .news-card {
        flex-direction: column;
      }
      .news-image {
        width: 100%;
        height: 220px;
      }
      .news-info {
        text-align: center;
      }
    }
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

<section class="hero">
  <h1> المقالات المرتبطة ب "<span style="color:#fff;"><?= htmlspecialchars($tag) ?></span>"</h1>
</section>

<section class="news-grid">
<?php
$found = false;

if ($articles) {
  foreach ($articles as $id => $article) {
    if (!empty($article['tags'])) {
      $articleTags = array_map('strtolower', $article['tags']);
      if (in_array($tag, $articleTags)) {
        $found = true;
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
      }
    }
  }
}

if (!$found) {
  echo "<p style='padding:40px;text-align:center;color:#999;'>لا توجد مقالات مرتبطة بهذا الوسم حالياً.</p>";
}
?>
</section>

<?php include '../includes/footer.php'; ?>
</body>
</html>
