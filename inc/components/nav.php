<?php $current = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
<header class="site-header">
  <div class="wrap nav-wrap">
    <a class="brand" href="index.php">
      <span class="brand-logo"><img src="../assets/img/logo-primary.png" alt="<?= e($config['site']['brand']) ?> logo"></span>
      <span class="brand-text">
        <strong><?= e($config['site']['brand']) ?></strong>
        <small><?= e($config['site']['tagline']) ?></small>
      </span>
    </a>

    <nav class="main-nav" aria-label="Primary">
      <?php foreach ($config['nav'] as $item): ?>
        <a class="nav-link <?= basename($item['href']) === $current ? 'is-active' : '' ?>" href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
      <?php endforeach; ?>
      <a class="btn btn-primary" href="<?= e($config['cta']['primary_href']) ?>"><?= e($config['cta']['primary_label']) ?></a>
    </nav>
  </div>
</header>
