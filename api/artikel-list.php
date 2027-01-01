<?php
// Dipanggil lewat router: /api/artikel (sesi sudah diperiksa di index.php)
if (!isset($artikel)) { http_response_code(403); exit; }
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => true] + $artikel->cari(
    mb_substr(input('q', $_GET), 0, 100),
    input('kategori', $_GET),
    input('sort', $_GET),
    (int) input('page', $_GET),
    5
), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
