<?php
$db = new mysqli('localhost', 'root', '', 'db_spp');
$result = $db->query('DESCRIBE pembayaran');
while($row = $result->fetch_assoc()) {
    if($row['Field'] == 'tgl_bayar') {
        echo 'tgl_bayar column type: ' . $row['Type'] . "\n";
        break;
    }
}
$db->close();
?>