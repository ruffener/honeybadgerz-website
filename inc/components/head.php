<?php
$title = $title ?? $config['site']['legal_name'];
$description = $description ?? 'Honeybadgerz Wrestling Club';
$body_class = $body_class ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>" />
  <link rel="stylesheet" href="/assets/css/styles.css" />
</head>
<body class="<?= e($body_class) ?>">
<div class="site-shell">
