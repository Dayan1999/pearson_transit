<?php
include 'includes/db.php';

$res = mysqli_query($conn, "SELECT * FROM pricing_rows");
while ($row = mysqli_fetch_assoc($res)) {
    $prices = json_decode($row['prices_json'], true);
    if (!isset($prices['Extra Stop (per stop)'])) {
        $prices['Extra Stop (per stop)'] = "10.00";
        $new_json = mysqli_real_escape_string($conn, json_encode($prices));
        mysqli_query($conn, "UPDATE pricing_rows SET prices_json = '$new_json' WHERE id = " . $row['id']);
        echo "Updated row ID: " . $row['id'] . "\n";
    }
}
echo "Migration complete.\n";
?>
