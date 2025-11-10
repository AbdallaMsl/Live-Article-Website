<?php
include '../includes/config.php';
include '../includes/firebaseRDB.php';
include '../includes/header.php';

$rdb = new firebaseRDB($databaseURL);
$data = $rdb->retrieve("/articles");
$articles = json_decode($data, true);

// === الأخبار العالمية من NewsAPI ===
$apiKey = "d996634be1be4dd79d9748e4e81fa188";
$apiUrl = "https://newsapi.org/v2/everything?q=world&language=ar&sortBy=publishedAt&pageSize=6&apiKey=$apiKey";

$externalNews = [];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'User-Agent: PrimeX-TV/1.0'
]);
$response = curl_exec($ch);
curl_close($ch);

if ($response) {
  $externalNews = json_decode($response, true);
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Content-Language" content="ar">
  <link rel="stylesheet" href="../css/style.css">
  
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
  
</head>
<body>

<!-- شريط الأخبار العاجلة -->
<section class="breaking-news">
  <div class="ticker">
    <marquee direction="right" scrollamount="6">
      <?php
      if ($articles) {
        $titles = array_column($articles, 'title');
        echo implode(" • ", array_slice($titles, -5));
      } else {
        echo "لا توجد أخبار عاجلة حالياً";
      }
      ?>
    </marquee>
  </div>
</section>

<!-- البث المباشر -->
<section class="live-section" style="text-align:center;margin:30px 0;">
  <div class="video-container" style="max-width:800px;margin:auto;">
    <iframe width="100%" height="450"
      src="https://www.youtube.com/embed/ZRkucgKR8uU?autoplay=1&mute=1"
      title="البث المباشر"
      frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen>
    </iframe>
  </div>
</section>

<!-- أخبار برايم إكس المحلية -->
<section class="hero">
 <h1 style="color: black; text-align:center"> آخر أخبار  </h1>
</section>

<section class="news-grid">
<?php
if ($articles) {
  $sorted = array_reverse($articles);
  foreach ($sorted as $id => $article) {
    echo "
    <div class='news-card'>
      <div class='news-info'>
        <h2>{$article['title']}</h2>
        <p>{$article['short_desc']}</p>
        <p style='font-size:0.8rem;color:#aaa;'>التاريخ: {$article['date']}</p>

        <a href='article.php?id=$id' class='btn'>اقرأ المزيد</a>
      </div>
      <div class='news-image'>

        <img src='{$article['image']}' alt='{$article['title']}'>
      </div>
    </div>";
  }
} else {
  echo '<p style="text-align:center;color:#999;">لا توجد مقالات محلية حالياً.</p>';
}
?>
</section>

<!-- الأخبار العالمية -->
<section class="hero">
  <h1 style="color: black; text-align:center"> الأخبار العالمية</h1>
</section>

<section class="news-grid external-news">
<?php
if (!empty($externalNews['articles'])) {
  foreach ($externalNews['articles'] as $ext) {
    $title = htmlspecialchars($ext['title']);
    $desc  = htmlspecialchars($ext['description'] ?? '');
    $img   = $ext['urlToImage'] ?: 'images/default.jpg';
    $link  = $ext['url'];
    $source = htmlspecialchars($ext['source']['name'] ?? '');
    echo "
    <div class='news-card'>
      <div class='news-info'>
        <h2>$title</h2>
        <p>$desc</p>
        <p style='font-size:0.8rem;color:#aaa;'>المصدر: $source</p>
        <a href='$link' target='_blank' class='btn'>عرض الخبر الكامل</a>
      </div>
      <div class='news-image'>
        <img src='$img' alt='$title'>
      </div>
    </div>";
  }
} else {
  echo '<p style="text-align:center;color:#999;">لا توجد أخبار عالمية حالياً.</p>';
}
?>
</section>

<!-- الأخبار اللبنانية -->
<section class="hero">
  <h1 style="color: black; text-align:center">🇱🇧 الأخبار اللبنانية</h1>
</section>

<section class="news-grid lebanon-news">
<?php
function fetchRSS($url) {
  $context = stream_context_create([
    'http' => [
      'timeout' => 8,
      'user_agent' => 'PrimeX-TV-Reader/1.0 (+https://primexofficial.com)'
    ]
  ]);
  $xmlData = @file_get_contents($url, false, $context);
  if (!$xmlData) return null;
  libxml_use_internal_errors(true);
  $rss = simplexml_load_string($xmlData, "SimpleXMLElement", LIBXML_NOCDATA);
  libxml_clear_errors();
  return $rss ?: null;
}

$feeds = [
  "الوكالة الوطنية للإعلام" => "https://www.nna-leb.gov.lb/ar/rss.xml",
  "النهار" => "https://www.annahar.com/rss",
  "الديار" => "https://addiyar.com/rss.xml",
  "L'Orient Today" => "https://today.lorientlejour.com/rss.xml"
];

$articlesLoaded = false;
foreach ($feeds as $source => $feedUrl) {
  $rss = fetchRSS($feedUrl);
  if ($rss && isset($rss->channel->item)) {
    $count = 0;
    foreach ($rss->channel->item as $item) {
      if ($count >= 3) break;
      $title = htmlspecialchars((string)$item->title);
      $link  = htmlspecialchars((string)$item->link);
      $desc  = htmlspecialchars(strip_tags((string)$item->description));
      $date  = date("M d, Y", strtotime((string)$item->pubDate));
      echo "
      <div class='news-card'>
        <div class='news-info'>
          <h2>$title</h2>
          <p>$desc</p>
          <p style='font-size:0.8rem;color:#aaa;'>المصدر: $source | $date</p>
          <a href='$link' target='_blank' class='btn'>قراءة على موقع $source</a>
        </div>
      </div>";
      $count++;
      $articlesLoaded = true;
    }
  }
}
if (!$articlesLoaded) {
  echo '<p style="text-align:center;color:#999;">لا توجد أخبار لبنانية حالياً.</p>';
}
?>
</section>

<?php include '../includes/footer.php'; ?>
</body>
</html>
