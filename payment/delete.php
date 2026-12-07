<?php
// payment/delete.php -> DELETE (POST)
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ctype_digit($_POST['id'] ?? '')) {
    header('Location: index.php?err=' . urlencode('Permintaan hapus tidak valid.')); exit;
}
if (pg_query_params($conn, "DELETE FROM payment WHERE id_payment = $1", [(int)$_POST['id']])) {
    header('Location: index.php?msg=' . urlencode('Pembayaran berhasil dihapus.'));
} else {
    header('Location: index.php?err=' . urlencode('Gagal menghapus: ' . pg_last_error($conn)));
}
exit;
