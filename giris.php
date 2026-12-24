<?php
require 'baglanti.php';
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    $s = $db->prepare('SELECT * FROM kullanicilar WHERE kullanici_adi = ?');
    $s->execute([post('ad')]);
    $k = $s->fetch();
    if ($k && password_verify(post('sifre'), $k['sifre'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $k['id'];
        $_SESSION['ad'] = $k['kullanici_adi'];
        header('Location: index.php');
        exit;
    }
    $hata = 'Kullanıcı adı veya şifre yanlış.';
}
$baslik = 'Giriş yap';
require 'ust.php';
?>
<form method="post" class="kutu">
  <p class="hata"><?= e($hata) ?></p>
  <?= token_alani() ?>
  <label>Kullanıcı adı <input name="ad" required></label>
  <label>Şifre <input type="password" name="sifre" required></label>
  <button>Giriş yap</button>
</form>
<?php require 'alt.php'; ?>
