<?php
// Resmi denetleyip uploads klasörüne kaydeder. Hata olursa null döner.
function resim_yukle($alan) {
    $d = $_FILES[$alan] ?? null;
    if (!$d || $d['error'] !== UPLOAD_ERR_OK || $d['size'] > 2 * 1024 * 1024) return null;
    // Kullanıcının verdiği ada güvenilmez: tür dosyanın içeriğinden okunur
    $turler = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $tur = (new finfo(FILEINFO_MIME_TYPE))->file($d['tmp_name']);
    if (!isset($turler[$tur])) return null;
    $yol = 'uploads/' . bin2hex(random_bytes(16)) . '.' . $turler[$tur];
    return move_uploaded_file($d['tmp_name'], __DIR__ . '/' . $yol) ? $yol : null;
}
function resim_sil($yol) {
    if (strpos($yol, 'uploads/') === 0 && is_file(__DIR__ . '/' . $yol)) unlink(__DIR__ . '/' . $yol);
}
