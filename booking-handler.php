<?php
// 1. Database සම්බන්ධතාවය ලබාගැනීම
include 'includes/db.php';

// 2. Form එක Submit කරලා තියෙනවාදැයි බැලීම
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Form එකෙන් එන දත්ත ලබාගැනීම (Sanitize කිරීම සමඟ)
    $customer_name  = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $phone_number   = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $email          = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : 'N/A';
    $trip_type      = mysqli_real_escape_string($conn, $_POST['trip_type']); // arrival හෝ departure
    $airport        = mysqli_real_escape_string($conn, $_POST['airport']);
    $address        = mysqli_real_escape_string($conn, $_POST['address']);
    $pickup_time    = mysqli_real_escape_string($conn, $_POST['pickup_datetime']);
    $flight_no      = mysqli_real_escape_string($conn, $_POST['flight_number']);
    $vehicle_type   = mysqli_real_escape_string($conn, $_POST['vehicle_type']);
    $adults         = intval($_POST['adults']);
    $children       = isset($_POST['children']) ? intval($_POST['children']) : 0;
    
    // Trip Type එක අනුව Pickup සහ Dropoff තීරණය කිරීම
    if ($trip_type == 'arrival') {
        $pickup_location = $airport;
        $dropoff_location = $address;
    } else {
        $pickup_location = $address;
        $dropoff_location = $airport;
    }

    // 4. Database එකට Data Insert කිරීම (Prepared Statement පාවිච්චි කිරීම වඩා ආරක්ෂිතයි)
    $stmt = $conn->prepare("INSERT INTO bookings (customer_name, phone_number, email, trip_type, pickup_location, dropoff_location, pickup_datetime, flight_number, vehicle_type, adults, children, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    
    $stmt->bind_param("sssssssssii", $customer_name, $phone_number, $email, $trip_type, $pickup_location, $dropoff_location, $pickup_time, $flight_no, $vehicle_type, $adults, $children);

    if ($stmt->execute()) {
        // --- 5. WhatsApp Notification එක සෑදීම ---
        
        // Admin ගේ අංකය Database එකෙන් ලබාගැනීම
        $site_res = mysqli_query($conn, "SELECT phone_number FROM site_content WHERE id = 1");
        $site_data = mysqli_fetch_assoc($site_res);
        $admin_phone = $site_data['phone_number'] ?? "+94711557715";
        
        // WhatsApp සඳහා අංකය පිරිසිදු කිරීම (Country code එකක් නොමැති නම් +94 එක් කිරීම)
        $wa_number = preg_replace('/[^0-9]/', '', $admin_phone);
        if (strlen($wa_number) == 9 || (strlen($wa_number) == 10 && strpos($wa_number, '0') === 0)) {
            $wa_number = "94" . ltrim($wa_number, '0');
        }

        $passengers_text = "$adults Adults" . ($children > 0 ? ", $children Kids" : "");
        $clean_time = str_replace('T', ' ', $pickup_time);

        $wa_message = "🚀 *NEW BOOKING RECEIVED*\n"
                    . "━━━━━━━━━━━━━━━━━━\n"
                    . "👤 *Customer:* $customer_name\n"
                    . "📞 *Phone:* $phone_number\n"
                    . "━━━━━━━━━━━━━━━━━━\n"
                    . "📍 *Route:*\n"
                    . "  • From: $pickup_location\n"
                    . "  • To: $dropoff_location\n"
                    . "━━━━━━━━━━━━━━━━━━\n"
                    . "🕙 *Schedule:*\n"
                    . "  • Date/Time: $clean_time\n"
                    . "━━━━━━━━━━━━━━━━━━\n"
                    . "🚗 *Assets:*\n"
                    . "  • Vehicle: $vehicle_type\n"
                    . "  • Pax: $passengers_text\n"
                    . "  • Flight: " . ($flight_no ?: 'None') . "\n"
                    . "━━━━━━━━━━━━━━━━━━\n"
                    . "✅ *Action Required: Confirm this ride*";

        $encoded_message = urlencode($wa_message);
        $whatsapp_url = "https://wa.me/$wa_number?text=$encoded_message";

        // 6. සාර්ථක නම් WhatsApp එකට Redirect කරවා, නැවත index.php වෙත යැවීම
        echo "<script>
                window.open('$whatsapp_url', '_blank');
                window.location.href = 'index.php?success=1';
              </script>";
        exit();

    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    mysqli_close($conn);
}
?>