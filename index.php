<?php
require 'baglanti.php';
$sehir = is_string($_GET['sehir'] ?? null) ? trim($_GET['sehir']) : '';
$s = $db->prepare('SELECT * FROM ilanlar' . ($sehir !== '' ? ' WHERE sehir = ?' : '') . ' ORDER BY id DESC');
$s->execute($sehir !== '' ? [$sehir] : []);
$baslik = 'İlanlar';
require 'ust.php';
?>
<form method="get">
  <select name="sehir"><option value="">Tüm şehirler</option>
  <?php foreach ($db->query('SELECT DISTINCT sehir FROM ilanlar ORDER BY sehir') as $r): ?>
    <option <?= $sehir === $r['sehir'] ? 'selected' : '' ?>><?= e($r['sehir']) ?></option>
  <?php endforeach; ?>
  </select> <button>Filtrele</button>
</form><br>
<div class="galeri">
<?php foreach ($s as $i): ?>
  <article>
    <img src="<?= e($i['resim']) ?>" alt="<?= e($i['baslik']) ?>">
    <h2><?= e($i['baslik']) ?></h2>
    <p><?= e($i['sehir']) ?>, <?= e($i['oda']) ?> oda, <?= e($i['m2']) ?> m²</p>
    <p><?= nl2br(e($i['aciklama'])) ?></p>
    <p class="fiyat"><?= number_format($i['fiyat'], 0, ',', '.') ?> TL</p>
    <?php if (($_SESSION['id'] ?? 0) == $i['kullanici_id']): ?>
      <p><a href="ilan_duzenle.php?id=<?= e($i['id']) ?>">Düzenle</a>
      <form method="post" action="ilan_sil.php"><?= token_alani() ?><input type="hidden" name="id" value="<?= e($i['id']) ?>"><button class="duz">Sil</button></form></p>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
<?php require 'alt.php'; ?>
