<?php
/** @var array<string, mixed> $site */
?>
      <footer class="site-footer">
        <div class="footer-badges">
          <a href="https://www.php.net/" target="_blank" rel="noopener noreferrer" class="powered-by">
            <img src="/img/php-power-white.png" alt="Powered by PHP" width="88" height="31">
          </a>
          <a href="https://frankenphp.dev/" target="_blank" rel="noopener noreferrer" class="powered-by">
            <img src="/img/frankenphp-wordmark.svg" alt="FrankenPHP" width="41" height="31">
          </a>
          <a href="https://www.debian.org/" target="_blank" rel="noopener noreferrer" class="powered-by">
            <img src="/img/powered-by-debian.png" alt="Powered by Debian" width="88" height="30">
          </a>
          <a href="https://www.proxmox.com/" target="_blank" rel="noopener noreferrer" class="powered-by powered-by-wide">
            <img src="/img/proxmox-full-lockup-color.svg" alt="Proxmox" width="132" height="22">
          </a>
          <a href="https://www.cloudflare.com/" target="_blank" rel="noopener noreferrer" class="powered-by">
            <img src="/img/protected-by-cloudflare.png" alt="Protected by Cloudflare" width="89" height="31">
          </a>
        </div>
        <div class="footer-row">
          <div class="footer-links">
<?php foreach ($site['footerLinks'] as $link): ?>
            <a href="<?= e($link['href']) ?>"><?= e($link['label']) ?></a>
<?php endforeach; ?>
<?php if (!empty($site['creditsLink'])): ?>
            <a href="<?= e($site['creditsLink']['href']) ?>"><?= e($site['creditsLink']['label']) ?></a>
<?php endif; ?>
          </div>
          <p>&copy; <?= e($site['copyright']) ?></p>
        </div>
      </footer>
