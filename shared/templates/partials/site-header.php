<?php
/** @var array<string, mixed> $site */
?>
  <header class="site-header">
    <div class="header-banner">
      <div class="header-inner">
        <a href="<?= e($site['brand']['href']) ?>" class="brand-mark">
          <img src="<?= e($site['brand']['logo']) ?>" alt="yh.contact" class="banner" height="40">
        </a>
      </div>
    </div>
    <nav class="linkbar" aria-label="メインナビゲーション">
      <ul id="normal" class="dropmenu">
<?php foreach ($site['linkbar'] as $menu): ?>
        <li><a href="<?= e($menu['href']) ?>"><?= e($menu['label']) ?></a>
          <ul>
<?php foreach ($menu['items'] as $item): ?>
            <li><a href="<?= e($item['href']) ?>"<?php if (!empty($item['external'])): ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?= e($item['label']) ?></a></li>
<?php endforeach; ?>
          </ul>
        </li>
<?php endforeach; ?>
      </ul>
    </nav>
  </header>
