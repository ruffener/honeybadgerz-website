<div class="faq-list">
  <?php foreach ($items as $item): ?>
    <details class="panel faq-item">
      <summary><?= e($item['q']) ?></summary>
      <p><?= e($item['a']) ?></p>
    </details>
  <?php endforeach; ?>
</div>
