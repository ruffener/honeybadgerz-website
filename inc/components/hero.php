<section class="hero-section">
  <div class="wrap hero-grid">
    <div class="panel hero-copy">
      <?php if (!empty($eyebrow)): ?><p class="eyebrow"><?= e($eyebrow) ?></p><?php endif; ?>
      <h1><?= e($headline) ?></h1>
      <p class="lead"><?= e($copy) ?></p>
      <?php if (!empty($pills)): ?>
      <div class="pill-row">
        <?php foreach ($pills as $pill): ?><span class="pill"><?= e($pill) ?></span><?php endforeach; ?>
      </div>
      <?php endif; ?>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= e($primary_href ?? $config['cta']['primary_href']) ?>"><?= e($primary_label ?? $config['cta']['primary_label']) ?></a>
        <a class="btn" href="<?= e($secondary_href ?? $config['cta']['secondary_href']) ?>"><?= e($secondary_label ?? $config['cta']['secondary_label']) ?></a>
      </div>
      <?php if (!empty($trust)): ?><p class="trust-line"><?= e($trust) ?></p><?php endif; ?>
    </div>
    <aside class="panel quick-panel">
      <h2><?= e($side_title ?? 'Quick Hit') ?></h2>
      <p><?= e($side_copy ?? '') ?></p>
      <?php if (!empty($side_links)): ?>
      <div class="quick-links">
        <?php foreach ($side_links as $link): ?>
          <a class="quick-link" href="<?= e($link['href']) ?>"><?= e($link['label']) ?></a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php if (!empty($side_note)): ?><p class="panel-note"><?= e($side_note) ?></p><?php endif; ?>
    </aside>
  </div>
</section>
