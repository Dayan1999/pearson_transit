<?php
include __DIR__ . '/../includes/db.php';

session_start();
if (!isset($_SESSION['admin_id'])) { die("Access Denied."); }

$search = isset($_GET['bs']) ? mysqli_real_escape_string($conn, $_GET['bs']) : '';
$where = $search ? "WHERE customer_name LIKE '%$search%' OR phone_number LIKE '%$search%'" : "";

$query = "SELECT id, customer_name, phone_number, email, trip_type, pickup_location, dropoff_location, pickup_datetime, vehicle_type, adults, children, price, status, created_at FROM bookings $where ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

$filename = "bookings_export_" . date('Y-m-d_H-i') . ".csv";

// Force download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');

// Header row
fputcsv($output, ['ID', 'Customer Name', 'Phone', 'Email', 'Trip Type', 'Pickup Location', 'Dropoff Location', 'Pickup DateTime', 'Vehicle Type', 'Adults', 'Children', 'Price', 'Status', 'Booking Date']);

while ($row = mysqli_fetch_assoc($result)) {
    // Basic formatting for ID
    $row['id'] = "72" . $row['id'];
    fputcsv($output, $row);
}

fclose($output);
exit();
?>
