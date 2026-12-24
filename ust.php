<!doctype html><html lang="tr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($baslik) ?></title><link rel="stylesheet" href="style.css"></head><body>
<header><a class="logo" href="index.php">Emlak</a><nav>
<?php if (!empty($_SESSION['id'])): ?>
  <a href="ilan_ekle.php">İlan ekle</a>
  <form method="post" action="cikis.php"><?= token_alani() ?><button class="duz">Çıkış yap</button></form>
<?php else: ?>
  <a href="giris.php">Giriş yap</a><a href="kayit.php">Kayıt ol</a>
<?php endif; ?>
</nav></header><main><h1><?= e($baslik) ?></h1>
