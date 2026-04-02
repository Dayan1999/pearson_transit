<?php 
$page_title = "Why Choose Us";
include 'includes/header.php';

if (isset($_POST['add_feature'])) {
    $t = mysqli_real_escape_string($conn, $_POST['title']);
    $d = mysqli_real_escape_string($conn, $_POST['description']);
    $i = mysqli_real_escape_string($conn, $_POST['icon_name']);
    mysqli_query($conn, "INSERT INTO why_choose_us (title, description, icon_name) VALUES ('$t', '$d', '$i')");
    header("Location: manage-why-us.php");
}

if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM why_choose_us WHERE id = " . intval($_GET['delete']));
    header("Location: manage-why-us.php");
}

$items = mysqli_query($conn, "SELECT * FROM why_choose_us ORDER BY id DESC");
?>

<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold">Why <span class="text-[#FFC000]">Choose Us</span></h2>
    <button onclick="document.getElementById('add-modal').classList.remove('hidden')" class="bg-[#FFC000] text-[#0A192F] px-6 py-3 rounded-xl font-bold hover:bg-yellow-400">
        + Add Feature
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php while($item = mysqli_fetch_assoc($items)): ?>
    <div class="bg-[#0A192F] border border-gray-800 rounded-2xl p-6 group hover:border-[#FFC000]/30 transition shadow-lg">
        <div class="flex justify-between items-start">
            <div class="flex gap-4">
                <div class="w-12 h-12 bg-[#FFC000]/10 rounded-xl flex items-center justify-center text-[#FFC000]">
                    <i data-lucide="<?php echo $item['icon_name']; ?>" class="w-6 h-6"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-white mb-1"><?php echo $item['title']; ?></h4>
                    <p class="text-gray-400 text-sm leading-relaxed"><?php echo $item['description']; ?></p>
                </div>
            </div>
            <a href="?delete=<?php echo $item['id']; ?>" onclick="return confirm('Delete?')" class="text-red-500 opacity-0 group-hover:opacity-100 transition">
                <i data-lucide="trash-2" class="w-5 h-5"></i>
            </a>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<!-- Modal -->
<div id="add-modal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-[#0B1221] border border-gray-800 p-8 rounded-[2rem] max-w-lg w-full">
        <h3 class="text-xl font-bold mb-6">New Feature Item</h3>
        <form method="POST" class="space-y-4">
            <input type="text" name="title" required placeholder="Feature Title" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
            <textarea name="description" rows="3" required placeholder="Description" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]"></textarea>
            <select name="icon_name" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none">
                <?php 
                $icons = ['clock','award','zap','shield-check','phone','star','users','briefcase','heart'];
                foreach($icons as $icon) echo "<option value='$icon'>$icon</option>";
                ?>
            </select>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('add-modal').classList.add('hidden')" class="flex-1 bg-gray-800 py-4 rounded-xl font-bold">Cancel</button>
                <button type="submit" name="add_feature" class="flex-1 bg-[#FFC000] text-[#0A192F] py-4 rounded-xl font-black">Save</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>