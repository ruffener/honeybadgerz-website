<div class="card-grid cols-<?= (int)($columns ?? 3) ?>">
  <?php foreach ($items as $item): ?>
    <article class="panel info-card">
      <?php if (!empty($item['eyebrow'])): ?><p class="card-eyebrow"><?= e($item['eyebrow']) ?></p><?php endif; ?>
      <h3><?= e($item['title']) ?></h3>
      <?php if (!empty($item['tagline'])): ?><p class="card-tagline"><?= e($item['tagline']) ?></p><?php endif; ?>
      <?php if (!empty($item['copy'])): ?><p><?= e($item['copy']) ?></p><?php endif; ?>
      <?php if (!empty($item['bullets'])): ?>
        <ul class="clean-list">
          <?php foreach ($item['bullets'] as $bullet): ?><li><?= e($bullet) ?></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if (!empty($item['cta'])): ?><a class="text-link" href="<?= e($item['cta']['href']) ?>"><?= e($item['cta']['label']) ?></a><?php endif; ?>
    </article>
  <?php endforeach; ?>
</div>
