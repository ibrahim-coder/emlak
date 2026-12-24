<?php
require 'giris_kontrol.php';
require 'yukle.php';
// Hem ekleme (id = 0) hem düzenleme formu
$id = (int) ($_GET['id'] ?? 0);
$ilan = ['baslik' => '', 'sehir' => '', 'oda' => '', 'm2' => '', 'fiyat' => '', 'resim' => '', 'aciklama' => ''];
if ($id) {
    $s = $db->prepare('SELECT * FROM ilanlar WHERE id = ? AND kullanici_id = ?');
    $s->execute([$id, $_SESSION['id']]);
    $ilan = $s->fetch() ?: git('index.php');
}
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    foreach (['baslik', 'sehir', 'oda', 'm2', 'fiyat', 'aciklama'] as $a) $ilan[$a] = post($a);
    $secildi = ($_FILES['resim']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if ($ilan['baslik'] === '' || $ilan['sehir'] === '' || $ilan['oda'] === '' || (int) $ilan['m2'] <= 0 || (int) $ilan['fiyat'] <= 0) {
        $hata = 'Bilgileri kontrol edin.';
    } else {
        $yeni = $secildi ? resim_yukle('resim') : null;
        if (($secildi || !$id) && !$yeni) {
            $hata = 'En fazla 2 MB boyutunda JPG, PNG veya WEBP resim seçin.';
        } else {
            $veri = [$ilan['baslik'], $ilan['sehir'], $ilan['oda'], (int) $ilan['m2'], (int) $ilan['fiyat'], $yeni ?: $ilan['resim'], $ilan['aciklama']];
            if ($id) {
                $db->prepare('UPDATE ilanlar SET baslik=?, sehir=?, oda=?, m2=?, fiyat=?, resim=?, aciklama=? WHERE id=?')->execute([...$veri, $id]);
                if ($yeni) resim_sil($ilan['resim']);
            } else {
                $db->prepare('INSERT INTO ilanlar (baslik, sehir, oda, m2, fiyat, resim, aciklama, kullanici_id) VALUES (?,?,?,?,?,?,?,?)')->execute([...$veri, $_SESSION['id']]);
            }
            git('index.php');
        }
    }
}
$baslik = $id ? 'İlanı düzenle' : 'İlan ekle';
require 'ust.php';
?>
<form method="post" enctype="multipart/form-data" class="kutu">
  <p class="hata"><?= e($hata) ?></p>
  <?= token_alani() ?>
  <?php foreach (['baslik' => 'Başlık', 'sehir' => 'Şehir', 'oda' => 'Oda (ör. 2+1)', 'm2' => 'm²', 'fiyat' => 'Fiyat (TL)'] as $a => $etiket): ?>
    <label><?= $etiket ?> <input name="<?= $a ?>" value="<?= e($ilan[$a]) ?>" required></label>
  <?php endforeach; ?>
  <label>Açıklama <textarea name="aciklama" rows="4"><?= e($ilan['aciklama']) ?></textarea></label>
  <label>Resim<?= $id ? ' (değiştirmek isterseniz)' : '' ?> <input type="file" name="resim" accept="image/jpeg,image/png,image/webp" <?= $id ? '' : 'required' ?>></label>
  <button>Kaydet</button>
</form>
<?php require 'alt.php'; ?>
