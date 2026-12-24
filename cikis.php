<?php
require 'baglanti.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    token_kontrol();
    session_destroy();
}
header('Location: index.php');
