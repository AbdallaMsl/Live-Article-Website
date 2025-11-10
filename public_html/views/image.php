<?php
$src = $_GET['src'] ?? '';
if (!$src || !preg_match('/^https?:\/\//', $src)) { exit; }
header('Content-Type: image/jpeg');
header('X-Robots-Tag: noimageindex'); // hide from Google image search
readfile($src);
?>
