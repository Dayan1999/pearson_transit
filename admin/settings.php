<?php 
$page_title = "Account Settings";
include 'includes/header.php';

if (isset($_POST['update_pass'])) {
    $cur = $_POST['current_pass'];
    $new = $_POST['new_pass'];
    $conf = $_POST['confirm_pass'];
    
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM admins WHERE id = " . $_SESSION['admin_id']));
    if (password_verify($cur, $row['password'])) {
        if ($new === $conf) {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE admins SET password = '$hashed' WHERE id = " . $_SESSION['admin_id']);
            $success = "Password updated successfully!";
        } else { $error = "New passwords do not match!"; }
    } else { $error = "Current password is incorrect!"; }
}
?>

<h2 class="text-3xl font-bold mb-8">Admin <span class="text-gray-500">Settings</span></h2>

<div class="max-w-md bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800 shadow-2xl">
    <h4 class="text-xl font-bold mb-6 text-[#FFC000]">Change Password</h4>
    <?php if(isset($success)) echo "<p class='bg-green-500/10 text-green-500 p-4 rounded-xl mb-6 text-sm'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='bg-red-500/10 text-red-500 p-4 rounded-xl mb-6 text-sm'>$error</p>"; ?>

    <form method="POST" class="space-y-5">
        <div>
            <label class="text-xs text-gray-500 uppercase font-bold block mb-1">Current Password</label>
            <input type="password" name="current_pass" required class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
        </div>
        <div>
            <label class="text-xs text-gray-500 uppercase font-bold block mb-1">New Password</label>
            <input type="password" name="new_pass" required class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
        </div>
        <div>
            <label class="text-xs text-gray-500 uppercase font-bold block mb-1">Confirm Password</label>
            <input type="password" name="confirm_pass" required class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
        </div>
        <button type="submit" name="update_pass" class="w-full bg-[#FFC000] text-[#0A192F] font-black py-4 rounded-xl shadow-lg hover:bg-yellow-400 transition">Update Account</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>