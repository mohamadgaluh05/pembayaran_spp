<?php
$db = new mysqli('localhost', 'root', '', 'db_spp');
if ($db->query('ALTER TABLE pembayaran MODIFY COLUMN tgl_bayar DATETIME DEFAULT NULL')) {
    echo 'Column changed to DATETIME successfully\n';
} else {
    echo 'Error: ' . $db->error . '\n';
}
$db->close();
?>