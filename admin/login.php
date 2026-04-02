<?php
session_start();
include '../includes/db.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username'");
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // මෙතන තමයි password එක check කරන්නේ
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Password verify failed!"; // Password එක වැරදියි
        }
    } else {
        $error = "Username not found in database!"; // ඔය නමින් කෙනෙක් නැහැ
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Login</title>
</head>
<body class="bg-[#0A192F] flex items-center justify-center h-screen">
    <form method="POST" class="bg-[#0B1221] p-10 rounded-3xl border border-gray-800 w-96 shadow-2xl">
        <h2 class="text-white text-3xl font-bold mb-6 text-center">Admin <span class="text-[#FFC000]">Login</span></h2>
        
        <?php if(isset($error)): ?>
            <div class="bg-red-500/10 text-red-500 p-3 rounded-lg mb-4 text-sm text-center border border-red-500/20">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Username" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl text-white mb-4 outline-none focus:border-[#FFC000]">
        <input type="password" name="password" placeholder="Password" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl text-white mb-6 outline-none focus:border-[#FFC000]">
        <button type="submit" name="login" class="w-full bg-[#FFC000] text-[#0A192F] font-black py-4 rounded-xl hover:bg-yellow-400 transition-all">LOGIN</button>
    </form>
</body>
</html>