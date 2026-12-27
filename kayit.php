<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'fonksiyonlar.php';

$baslik = 'Kayıt ol';
$mesaj = '';
$karsilama = '';
$uyeler_dosya = 'uyeler.json';
function sifre_durumu($puan) {
    if ($puan <= 2) return ['Zayıf', 'danger'];
    if ($puan <= 4) return ['Orta', 'warning'];
    return ['Güçlü', 'success'];
}

$puan = 0;
$durum_metin = 'Zayıf';
$durum_renk = 'secondary';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ham_kadi = $_POST['kadi'] ?? '';
    $kadi     = kadi_temizle($ham_kadi);
    $eposta   = trim($_POST['eposta'] ?? '');
    $sifre    = $_POST['sifre'] ?? '';

    $puan = sifre_puani($sifre);
    [$durum_metin, $durum_renk] = sifre_durumu($puan);

    if ($kadi === '' || $eposta === '' || $sifre === '') {
        $mesaj = 'Bütün alanları doldurun (kullanıcı adı sadece harf, rakam ve _ içermelidir).';
    } elseif (mb_strlen($kadi, 'UTF-8') < 3) {
        $mesaj = 'Temizlenmiş kullanıcı adı en az 3 karakter olmalıdır.';
    } elseif (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
        $mesaj = 'Geçerli bir e-posta adresi yazın.';
    } elseif ($puan < 5) {
        $mesaj = "Şifreniz yeterince güçlü değil (Puan: $puan/5 - $durum_metin). En az 8 karakter, büyük harf, küçük harf, rakam ve özel karakter kullanın.";
    } else {
        // Mevcut üyeleri uyeler.json dosyasından oku
        $uyeler = file_exists($uyeler_dosya) ? json_decode(file_get_contents($uyeler_dosya), true) : [];
        if (!is_array($uyeler)) {
            $uyeler = [];
        }

        // Aynı kullanıcı adı var mı kontrol et
        $var_mi = false;
        foreach ($uyeler as $u) {
            if (($u['kadi'] ?? '') === $kadi) {
                $var_mi = true;
                break;
            }
        }

        if ($var_mi) {
            $mesaj = 'Bu kullanıcı adı alınmış.';
        } else {
            $yeni_id = empty($uyeler) ? 1 : max(array_column($uyeler, 'id')) + 1;

            $uyeler[] = [
                'id'     => $yeni_id,
                'kadi'   => $kadi,
                'eposta' => $eposta,
                'sifre'  => password_hash($sifre, PASSWORD_DEFAULT)
            ];

            file_put_contents($uyeler_dosya, json_encode($uyeler, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            $maskeli = eposta_maskele($eposta);
            $karsilama = "Hoş geldiniz, <strong>" . e($kadi) . "</strong>! Hesabınız <strong>" . e($maskeli) . "</strong> adresiyle başarıyla oluşturuldu.";
        }
    }
}

require 'ust.php';
?>
<h1>Kayıt ol</h1>

<?php if ($mesaj): ?>
  <div class="alert alert-danger"><?= e($mesaj) ?></div>
<?php endif; ?>

<?php if ($karsilama): ?>
  <div class="alert alert-success">
    <?= $karsilama ?>
    <div class="mt-2">
      <a href="giris.php?yeni=1" class="btn btn-sm btn-success">Giriş sayfasına git</a>
    </div>
  </div>
<?php endif; ?>

<form method="post" class="col-md-5" id="kayitFormu">
  <div class="mb-2">
    <input class="form-control" name="kadi" placeholder="Kullanıcı adı (örn: eray_akca)" value="<?= e($_POST['kadi'] ?? '') ?>">
    <div class="form-text">Boşluk ve özel karakterler otomatik temizlenir.</div>
  </div>

  <div class="mb-2">
    <input class="form-control" name="eposta" type="email" placeholder="E-posta" value="<?= e($_POST['eposta'] ?? '') ?>">
  </div>

  <div class="mb-2">
    <input class="form-control" name="sifre" id="sifreInput" type="password" placeholder="Güçlü şifre (en az 8 karakter)">
  </div>

  <!-- Formun altında şifre gücü göstergesi -->
  <div class="mb-3 p-2 border rounded bg-white">
    <div class="d-flex justify-content-between align-items-center">
      <span class="small text-muted">Şifre Gücü:</span>
      <span id="gucEtiketi" class="badge bg-<?= $durum_renk ?>">
        <?= $durum_metin ?> (<?= $puan ?>/5)
      </span>
    </div>
    <div class="progress mt-2" style="height: 6px;">
      <div id="gucCubugu" class="progress-bar bg-<?= $durum_renk ?>" style="width: <?= ($puan * 20) ?>%;"></div>
    </div>
  </div>

  <button class="btn btn-primary">Kayıt ol</button>
</form>

<script>
document.getElementById('sifreInput').addEventListener('input', function () {
  const s = this.value;
  let puan = 0;
  if (s.length >= 8) puan++;
  if (/[A-ZÇĞİÖŞÜ]/.test(s)) puan++;
  if (/[a-zçğıöşü]/.test(s)) puan++;
  if (/[0-9]/.test(s)) puan++;
  if (/[^A-Za-z0-9ÇĞİÖŞÜçğıöşü]/.test(s)) puan++;

  const etiket = document.getElementById('gucEtiketi');
  const cubuk = document.getElementById('gucCubugu');

  let metin = 'Zayıf';
  let renk = 'danger';
  if (puan === 0) {
    renk = 'secondary';
  } else if (puan >= 3 && puan <= 4) {
    metin = 'Orta';
    renk = 'warning';
  } else if (puan === 5) {
    metin = 'Güçlü';
    renk = 'success';
  }

  etiket.className = 'badge bg-' + renk;
  etiket.textContent = metin + ' (' + puan + '/5)';
  cubuk.className = 'progress-bar bg-' + renk;
  cubuk.style.width = (puan * 20) + '%';
});
</script>

<?php require 'alt.php'; ?>