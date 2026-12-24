<?php
require 'baglanti.php';
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    $ad = post('ad');
    $sifre = post('sifre');
    if (strlen($ad) < 3 || strlen($ad) > 50 || strlen($sifre) < 6) {
        $hata = 'Kullanıcı adı en az 3, şifre en az 6 karakter olmalı.';
    } else {
        try {
            $s = $db->prepare('INSERT INTO kullanicilar (kullanici_adi, sifre) VALUES (?, ?)');
            $s->execute([$ad, password_hash($sifre, PASSWORD_DEFAULT)]);
            header('Location: giris.php');
            exit;
        } catch (PDOException $h) {
            if ($h->getCode() !== '23000') throw $h;
            $hata = 'Bu kullanıcı adı alınmış, başka bir ad deneyin.';
        }
    }
}
$baslik = 'Kayıt ol';
require 'ust.php';
?>
<form method="post" class="kutu">
  <p class="hata"><?= e($hata) ?></p>
  <?= token_alani() ?>
  <label>Kullanıcı adı <input name="ad" required></label>
  <label>Şifre <input type="password" name="sifre" minlength="6" required></label>
  <button>Kayıt ol</button>
</form>
<?php require 'alt.php'; ?>
