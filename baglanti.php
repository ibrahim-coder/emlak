<?php
session_name('emlak');
session_start();
require __DIR__ . '/ayarlar.php';
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(16));

function e($m) { return htmlspecialchars((string) $m, ENT_QUOTES, 'UTF-8'); }
function post($a) { return is_string($_POST[$a] ?? null) ? trim($_POST[$a]) : ''; }
function token_alani() { return '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">'; }
function token_kontrol() { if (!hash_equals($_SESSION['token'], post('token'))) exit('Geçersiz istek.'); }
function git($sayfa) { header('Location: ' . $sayfa); exit; }
