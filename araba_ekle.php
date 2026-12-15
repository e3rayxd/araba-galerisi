<?php
require 'giris_kontrol.php';
require_once 'fonksiyonlar.php';
$baslik = 'Araba Ekle';
require 'ust.php';
?>
<div class="alert alert-success">
  Merhaba, <strong><?= e($_SESSION['kadi']) ?></strong>! Bu sayfa oturum korumalıdır.
</div>
<?php require 'alt.php'; ?>