<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pearson_transit";

// Connection එක හදනවා
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Connection එකේ වැරැද්දක් තිබුණොත් පෙන්වන්න
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Unicode (සිංහල හෝ වෙනත් අකුරු) හරියට පෙන්වන්න මේක ඕනේ
mysqli_set_charset($conn, "utf8mb4");
?>