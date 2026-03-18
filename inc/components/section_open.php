<section class="content-section <?= !empty($section_class) ? e($section_class) : '' ?>">
  <div class="wrap">
    <?php if (!empty($section_title) || !empty($section_subtitle)): ?>
    <div class="section-heading">
      <?php if (!empty($section_title)): ?><h2><?= e($section_title) ?></h2><?php endif; ?>
      <?php if (!empty($section_subtitle)): ?><p><?= e($section_subtitle) ?></p><?php endif; ?>
    </div>
    <?php endif; ?>
