<?php 
$page_title = "Manage Services";
include 'includes/header.php';

if (isset($_POST['add_service'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $img_path = "";
    if (!empty($_FILES['service_image']['name'])) {
        $img_name = time() . '_' . $_FILES['service_image']['name'];
        move_uploaded_file($_FILES['service_image']['tmp_name'], "../static/images/" . $img_name);
        $img_path = "static/images/" . $img_name;
    }
    mysqli_query($conn, "INSERT INTO services (title, description, image_url) VALUES ('$title', '$desc', '$img_path')");
    header("Location: manage-services.php");
}

if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM services WHERE id = " . intval($_GET['delete']));
    header("Location: manage-services.php");
}

$services = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
?>

<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold">Manage <span class="text-[#FFC000]">Services</span></h2>
    <button onclick="document.getElementById('service-modal').classList.remove('hidden')" class="bg-[#FFC000] text-[#0A192F] px-6 py-3 rounded-xl font-bold hover:bg-yellow-400">
        + Add New Service
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <?php while($s = mysqli_fetch_assoc($services)): ?>
    <div class="bg-[#0A192F] border border-gray-800 rounded-3xl overflow-hidden shadow-lg group">
        <div class="h-48 bg-gray-900 overflow-hidden">
            <img src="../<?php echo $s['image_url']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
        </div>
        <div class="p-6">
            <h3 class="text-xl font-bold mb-3"><?php echo $s['title']; ?></h3>
            <p class="text-gray-400 text-sm leading-relaxed"><?php echo $s['description']; ?></p>
            <div class="mt-6 pt-4 border-t border-gray-800 flex justify-end">
                <a href="?delete=<?php echo $s['id']; ?>" onclick="return confirm('Delete?')" class="text-red-500 hover:text-red-400 transition">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<!-- Modal -->
<div id="service-modal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-[#0B1221] border border-gray-800 p-10 rounded-[2.5rem] max-w-lg w-full">
        <h3 class="text-2xl font-bold mb-6">New Service</h3>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="text" name="title" placeholder="Service Title" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
            <textarea name="description" rows="4" placeholder="Description" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]"></textarea>
            <input type="file" name="service_image" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none">
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('service-modal').classList.add('hidden')" class="flex-1 bg-gray-800 py-4 rounded-xl font-bold">Cancel</button>
                <button type="submit" name="add_service" class="flex-1 bg-[#FFC000] text-[#0A192F] py-4 rounded-xl font-black">Save Service</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>