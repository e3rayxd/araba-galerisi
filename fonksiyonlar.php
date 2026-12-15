<?php
function e($metin) {
    return htmlspecialchars((string)$metin, ENT_QUOTES, 'UTF-8');
}

function kadi_temizle($ham) {
    $temiz = mb_strtolower(trim((string)$ham), 'UTF-8');
    return preg_replace('/[^a-z0-9_]/', '', $temiz);
}

function eposta_maskele($eposta) {
    $parcalar = explode('@', (string)$eposta);
    if (count($parcalar) !== 2) return $eposta;
    $ad = $parcalar[0];
    $alan = $parcalar[1];
    $ilk_iki = mb_substr($ad, 0, 2, 'UTF-8');
    return $ilk_iki . str_repeat('*', max(3, mb_strlen($ad, 'UTF-8') - 2)) . '@' . $alan;
}

function sifre_puani($s) {
    $s = (string)$s;
    $puan = 0;
    if (mb_strlen($s, 'UTF-8') >= 8) $puan++;
    if (preg_match('/[A-ZÇĞİÖŞÜ]/u', $s)) $puan++;
    if (preg_match('/[a-zçğıöşü]/u', $s)) $puan++;
    if (preg_match('/[0-9]/', $s)) $puan++;
    if (preg_match('/[^A-Za-z0-9ÇĞİÖŞÜçğıöşü]/u', $s)) $puan++;
    return $puan;
}

function kabarcik_sirala(array $arabalar): array {
    $n = count($arabalar);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ((float)$arabalar[$j]['fiyat'] > (float)$arabalar[$j + 1]['fiyat']) {
                $gecici = $arabalar[$j];
                $arabalar[$j] = $arabalar[$j + 1];
                $arabalar[$j + 1] = $gecici;
            }
        }
    }
    return $arabalar;
}