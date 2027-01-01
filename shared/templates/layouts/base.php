<?php
/**
 * @var array<string, mixed> $site
 * @var string $title
 * @var string $description
 * @var list<string|array{src: string, integrity: string}> $scripts
 * @var list<string> $headerImages
 * @var string $content
 */
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> | <?= e($site['title']) ?></title>
<?php if ($description !== ''): ?>
  <meta name="description" content="<?= e($description) ?>">
<?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=WDXL+Lubrifont+JP+N&display=block">
  <link rel="stylesheet" href="/css/base.css">
  <link rel="stylesheet" href="/css/linkbar.css">
  <link rel="stylesheet" href="/css/site.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="icon" href="<?= e($site['brand']['favicon']) ?>" type="image/png">
<?php if ($headerImages !== []): ?>
  <script src="/js/header-image.js" data-images="<?= e((string) json_encode($headerImages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>" async></script>
<?php endif; ?>
</head>

<body class="home">

<?php require __DIR__ . '/../partials/site-header.php'; ?>

<?php require __DIR__ . '/../partials/mobile-nav.php'; ?>

  <div class="page-wrapper">

    <main class="content">
<?= $content ?>
<?php require __DIR__ . '/../partials/site-footer.php'; ?>
    </main>

  </div>

<?php foreach ($scripts as $script): ?>
<?php if (is_array($script)): ?>
  <script src="<?= e($script['src']) ?>" integrity="<?= e($script['integrity']) ?>" crossorigin="anonymous"></script>
<?php else: ?>
  <script src="<?= e($script) ?>"></script>
<?php endif; ?>
<?php endforeach; ?>

</body>

</html>
