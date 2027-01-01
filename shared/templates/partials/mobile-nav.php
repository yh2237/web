<?php
/** @var array<string, mixed> $site */
?>
  <nav class="mobile-nav" role="navigation" aria-label="モバイルナビゲーション">
    <ul>
<?php foreach ($site['footerLinks'] as $link): ?>
      <li><a href="<?= e($link['href']) ?>"><?= e($link['label']) ?></a></li>
<?php endforeach; ?>
    </ul>
  </nav>
