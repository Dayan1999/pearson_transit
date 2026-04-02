<?php 
$page_title = "Manage FAQ";
include 'includes/header.php';

if (isset($_POST['add_faq'])) {
    $q = mysqli_real_escape_string($conn, $_POST['question']);
    $a = mysqli_real_escape_string($conn, $_POST['answer']);
    mysqli_query($conn, "INSERT INTO faqs (question, answer) VALUES ('$q', '$a')");
    header("Location: manage-faq.php");
}
if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM faqs WHERE id = " . intval($_GET['delete']));
    header("Location: manage-faq.php");
}
$faqs = mysqli_query($conn, "SELECT * FROM faqs ORDER BY id DESC");
?>

<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold">Manage <span class="text-[#FFC000]">FAQ</span></h2>
    <button onclick="document.getElementById('faq-modal').classList.remove('hidden')" class="bg-[#FFC000] text-[#0A192F] px-6 py-3 rounded-xl font-bold hover:bg-yellow-400 flex items-center gap-2">
        <i data-lucide="plus" class="w-5 h-5"></i> Add FAQ
    </button>
</div>

<div class="space-y-4 max-w-3xl">
    <?php while($f = mysqli_fetch_assoc($faqs)): ?>
    <div class="bg-[#0A192F] border border-gray-800 rounded-2xl p-6 group hover:border-gray-700">
        <div class="flex justify-between items-start">
            <div>
                <h4 class="text-lg font-bold mb-2 flex items-center gap-2">
                    <i data-lucide="help-circle" class="w-5 h-5 text-[#FFC000]"></i> <?php echo $f['question']; ?>
                </h4>
                <p class="text-gray-400 text-sm pl-7"><?php echo $f['answer']; ?></p>
            </div>
            <a href="?delete=<?php echo $f['id']; ?>" onclick="return confirm('Delete?')" class="text-red-500 opacity-0 group-hover:opacity-100">
                <i data-lucide="trash-2" class="w-5 h-5"></i>
            </a>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<!-- Modal -->
<div id="faq-modal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-[#0B1221] border border-gray-800 p-8 rounded-[2rem] max-w-lg w-full">
        <h3 class="text-xl font-bold mb-6">Add New FAQ</h3>
        <form method="POST" class="space-y-4">
            <input type="text" name="question" required placeholder="Question" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
            <textarea name="answer" rows="4" required placeholder="Answer" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]"></textarea>
            <div class="flex gap-4">
                <button type="button" onclick="document.getElementById('faq-modal').classList.add('hidden')" class="flex-1 bg-gray-800 py-3 rounded-xl font-bold">Cancel</button>
                <button type="submit" name="add_faq" class="flex-1 bg-[#FFC000] text-[#0A192F] py-3 rounded-xl font-black">Save</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>