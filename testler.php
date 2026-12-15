<?php
// Hafta 12: Yazılan her fonksiyon için en az iki birim test
require_once 'fonksiyonlar.php';
$baslik = 'Birim Testler';

$testler = [
    [
        'fonksiyon' => 'kadi_temizle()',
        'aciklama'  => 'Boşluk ve özel karakter temizleme ("  Eray Akça!!  " -> "erayaka")',
        'sonuc'     => kadi_temizle('  Eray Akça!!  ') === 'erayaka',
    ],
    [
        'fonksiyon' => 'kadi_temizle()',
        'aciklama'  => 'Geçerli alt çizgi ve rakamları koruma ("Eray_2026" -> "eray_2026")',
        'sonuc'     => kadi_temizle('Eray_2026') === 'eray_2026',
    ],

    [
        'fonksiyon' => 'sifre_puani()',
        'aciklama'  => 'Zayıf şifre puanı kontrolü ("12345" -> 1 puan)',
        'sonuc'     => sifre_puani('12345') === 1,
    ],
    [
        'fonksiyon' => 'sifre_puani()',
        'aciklama'  => 'Güçlü şifre tam puan kontrolü ("Eray.1234!" -> 5 puan)',
        'sonuc'     => sifre_puani('Eray.1234!') === 5,
    ],

    [
        'fonksiyon' => 'eposta_maskele()',
        'aciklama'  => 'Uzun kullanıcı adlı e-posta maskeleme ("eray.akca@gmail.com" -> "er*******@gmail.com")',
        'sonuc'     => eposta_maskele('eray.akca@gmail.com') === 'er*******@gmail.com',
    ],
    [
        'fonksiyon' => 'eposta_maskele()',
        'aciklama'  => 'Kısa kullanıcı adlı e-posta maskeleme ("ali@test.com" -> "al***@test.com")',
        'sonuc'     => eposta_maskele('ali@test.com') === 'al***@test.com',
    ],

    [
        'fonksiyon' => 'kabarcik_sirala()',
        'aciklama'  => 'Karışık fiyatlı arabaları küçükten büyüğe sıralama',
        'sonuc'     => array_column(
            kabarcik_sirala([['fiyat' => 950000], ['fiyat' => 450000], ['fiyat' => 720000]]),
            'fiyat'
        ) === [450000, 720000, 950000],
    ],
    [
        'fonksiyon' => 'kabarcik_sirala()',
        'aciklama'  => 'Kabarcık sıralama sonucunun PHP usort() ile birebir eşleşmesi',
        'sonuc'     => (function () {
            $dizi = [['fiyat' => 1200000], ['fiyat' => 300000], ['fiyat' => 850000]];
            $k = kabarcik_sirala($dizi);
            $u = $dizi;
            usort($u, fn($a, $b) => $a['fiyat'] <=> $b['fiyat']);
            return $k === $u;
        })(),
    ],
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Birim Testler · Araba Galerisi</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light py-4">
<div class="container">
  <h1 class="mb-3">Fonksiyon Birim Testleri (<code>testler.php</code>)</h1>
  <table class="table table-bordered bg-white align-middle">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Fonksiyon</th>
        <th>Test Senaryosu</th>
        <th class="text-center">Durum</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($testler as $i => $t): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><code><?= e($t['fonksiyon']) ?></code></td>
          <td><?= e($t['aciklama']) ?></td>
          <td class="text-center fs-5">
            <?= $t['sonuc'] ? '<span class="badge bg-success">✓ Başarılı</span>' : '<span class="badge bg-danger">✗ Hatalı</span>' ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>