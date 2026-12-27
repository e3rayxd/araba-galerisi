<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'fonksiyonlar.php';

if (!isset($_SESSION['kullanici_id'])) {
    header('Location: giris.php');
    exit;
}