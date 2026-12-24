<?php
require 'giris_kontrol.php';
require 'yukle.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    $s = $db->prepare('SELECT resim FROM ilanlar WHERE id = ? AND kullanici_id = ?');
    $s->execute([(int) post('id'), $_SESSION['id']]);
    if ($resim = $s->fetchColumn()) {
        $db->prepare('DELETE FROM ilanlar WHERE id = ?')->execute([(int) post('id')]);
        resim_sil($resim);
    }
}
git('index.php');
