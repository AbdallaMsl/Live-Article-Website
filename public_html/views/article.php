<?php
include '../includes/config.php';
include '../includes/firebaseRDB.php';
include '../includes/header.php';

$rdb = new firebaseRDB($databaseURL);
$id = $_GET['id'] ?? '';
$data = $rdb->retrieve("/articles/$id");
$article = json_decode($data, true);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Content-Language" content="ar">
  <title><?= $article ? htmlspecialchars($article['title']) . ' - برايم إكس الإخبارية' : 'الخبر غير موجود' ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../zzcss/style.css">

  <style>
    img {
      -webkit-user-drag: none;
      user-drag: none;
      pointer-events: none;
    }
    body {
                  font-family: 'Tajawal', sans-serif;

      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
    }
  </style>
</head>
<body>

<?php if ($article): ?>
  <section class="article">
    <!-- article.php -->
<img src="image.php?src=<?= urlencode($article['image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>">
    <h1><?= htmlspecialchars($article['title']) ?></h1>
    <p class="meta">الفئة: <?= htmlspecialchars($article['category']) ?> | التاريخ: <?= htmlspecialchars($article['date']) ?></p>
    <p><?= nl2br(htmlspecialchars($article['content'])) ?></p>
  </section>

  <?php if (!empty($article['tags'])): ?>
    <div class="tags">
      <h3>المواضيع ذات الصلة:</h3>
      <?php foreach ($article['tags'] as $tag): ?>
        <a href="tag.php?tag=<?= urlencode($tag) ?>" class="tag"><?= htmlspecialchars($tag) ?></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

<?php else: ?>
  <p style="text-align:center;margin:80px auto;color:#999;">الخبر غير موجود أو تمت إزالته.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>

<script>
  document.addEventListener('contextmenu', event => event.preventDefault());
</script>

</body>
</html>
