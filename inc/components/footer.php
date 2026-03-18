<footer class="site-footer">
  <div class="wrap footer-wrap">
    <div>
      <strong><?= e($config['site']['legal_name']) ?></strong>
      <p><?= e($config['site']['tagline']) ?></p>
    </div>
    <div class="footer-contact">
      <a href="mailto:<?= e($config['site']['email']) ?>"><?= e($config['site']['email']) ?></a>
      <span><?= e($config['site']['phone']) ?></span>
      <span><?= e($config['site']['location']) ?></span>
    </div>
  </div>
</footer>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
