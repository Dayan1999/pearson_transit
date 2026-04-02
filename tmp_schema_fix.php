<?php
include 'includes/db.php';

$columns_to_add = [
    'hero_title' => 'TEXT',
    'hero_highlight' => 'VARCHAR(255)',
    'hero_description' => 'TEXT',
    'phone_number' => 'VARCHAR(50)',
    'email' => 'VARCHAR(100)',
    'contact_address' => 'TEXT',
    'call_service_text' => 'VARCHAR(255)',
    'contact_label' => 'VARCHAR(255)',
    'contact_title' => 'VARCHAR(255)',
    'contact_description' => 'TEXT',
    'mission_title' => 'VARCHAR(255)',
    'mission_description' => 'TEXT',
    'mission_icon' => 'VARCHAR(50)',
    'vision_title' => 'VARCHAR(255)',
    'vision_description' => 'TEXT',
    'vision_icon' => 'VARCHAR(50)',
    'why_choose_us_label' => 'VARCHAR(255)',
    'why_choose_us_title' => 'VARCHAR(255)',
    'why_choose_us_description' => 'TEXT',
    'why_choose_us_image' => 'VARCHAR(255)',
    'fleet_heading' => 'VARCHAR(255)',
    'fleet_description' => 'TEXT',
    'services_label' => 'VARCHAR(255)',
    'services_title' => 'VARCHAR(255)',
    'services_description' => 'TEXT',
    'pricing_label' => 'VARCHAR(255)',
    'pricing_title' => 'VARCHAR(255)',
    'pricing_description' => 'TEXT',
    'faq_label' => 'VARCHAR(255)',
    'faq_title' => 'VARCHAR(255)',
    'working_hours_mon' => 'VARCHAR(100)',
    'working_hours_tue' => 'VARCHAR(100)',
    'working_hours_wed' => 'VARCHAR(100)',
    'working_hours_thu' => 'VARCHAR(100)',
    'working_hours_fri' => 'VARCHAR(100)',
    'working_hours_sat' => 'VARCHAR(100)',
    'working_hours_sun' => 'VARCHAR(100)',
    'airports_list' => 'TEXT',
    'background_images' => 'TEXT'
];

$existing_columns = [];
$res = mysqli_query($conn, "SHOW COLUMNS FROM site_content");
while ($row = mysqli_fetch_assoc($res)) {
    $existing_columns[] = $row['Field'];
}

foreach ($columns_to_add as $col => $type) {
    if (!in_array($col, $existing_columns)) {
        $q = "ALTER TABLE site_content ADD $col $type";
        if (mysqli_query($conn, $q)) {
            echo "Added column: $col\n";
        } else {
            echo "Error adding $col: " . mysqli_error($conn) . "\n";
        }
    } else {
        echo "Column already exists: $col\n";
    }
}

echo "Schema update complete.\n";
?>
