<?php 
$page_title = "Manage Fleet";
include 'includes/header.php';

// Add/Update Vehicle
if (isset($_POST['save_vehicle'])) {
    $id = isset($_POST['vehicle_id']) ? intval($_POST['vehicle_id']) : 0;
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $plate = mysqli_real_escape_string($conn, $_POST['plate_number']);
    $type = mysqli_real_escape_string($conn, $_POST['vehicle_type']);
    
    $img_sql = "";
    if (!empty($_FILES['vehicle_image']['name'])) {
        $img_name = time() . '_' . $_FILES['vehicle_image']['name'];
        if (move_uploaded_file($_FILES['vehicle_image']['tmp_name'], "../static/images/" . $img_name)) {
            $img_path = "static/images/" . $img_name;
            $img_sql = ", image_url = '$img_path'";
        }
    }

    if ($id > 0) {
        mysqli_query($conn, "UPDATE vehicles SET name = '$name', plate_number = '$plate', vehicle_type = '$type' $img_sql WHERE id = $id");
    } else {
        mysqli_query($conn, "INSERT INTO vehicles (name, plate_number, vehicle_type, image_url, status) VALUES ('$name', '$plate', '$type', '" . ($img_path ?? '') . "', 'active')");
    }
    header("Location: manage-fleet.php");
    exit();
}

// Delete Vehicle
if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM vehicles WHERE id = " . intval($_GET['delete']));
    header("Location: manage-fleet.php");
    exit();
}

$vehicles = mysqli_query($conn, "SELECT * FROM vehicles ORDER BY id DESC");
?>

<div class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-black italic tracking-tighter text-white">Fleet <span class="text-[#FFC000]">Management</span></h2>
        <p class="text-xs text-gray-500 uppercase font-bold tracking-widest mt-1">Control your luxury transit assets</p>
    </div>
    <button onclick="openModal()" class="bg-[#FFC000] text-[#0A192F] px-8 py-4 rounded-[1.25rem] font-black hover:bg-yellow-400 flex items-center gap-2 shadow-xl shadow-yellow-500/10 active:scale-95 transition-all">
        <i data-lucide="plus" class="w-5 h-5"></i> Add New Vehicle
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
    <?php while($car = mysqli_fetch_assoc($vehicles)): ?>
    <div class="bg-[#0A192F] border border-gray-800 rounded-[2.5rem] overflow-hidden group hover:border-[#FFC000]/30 transition-all duration-500 shadow-2xl">
        <div class="h-56 bg-gray-900 relative overflow-hidden">
            <img src="../<?php echo htmlspecialchars($car['image_url']); ?>" class="w-full h-full object-cover opacity-70 group-hover:opacity-100 group-hover:scale-110 transition-all duration-700">
            <div class="absolute top-6 right-6 bg-[#FFC000] text-[#0A192F] text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-tighter shadow-xl">
                <?php echo htmlspecialchars($car['vehicle_type']); ?>
            </div>
            <div class="absolute bottom-4 left-6">
                 <span class="text-[10px] bg-black/60 backdrop-blur-md text-white px-3 py-1 rounded-lg font-bold border border-white/10 uppercase tracking-widest">
                    ID: #PT-<?php echo $car['id']; ?>
                 </span>
            </div>
        </div>
        <div class="p-8">
            <h3 class="text-2xl font-black text-white tracking-tight"><?php echo htmlspecialchars($car['name']); ?></h3>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mt-1 flex items-center gap-2">
                <i data-lucide="hash" class="w-3 h-3"></i> <?php echo htmlspecialchars($car['plate_number']); ?>
            </p>
            
            <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-800/50">
                <span class="text-[10px] text-green-500 font-black uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse shadow-[0_0_10px_rgba(34,197,94,0.5)]"></span> Ready
                </span>
                <div class="flex gap-2">
                    <button onclick='openModal(<?php echo json_encode($car); ?>)' class="bg-gray-800 hover:bg-blue-600 text-gray-400 hover:text-white p-2.5 rounded-xl transition shadow-lg">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                    </button>
                    <a href="?delete=<?php echo $car['id']; ?>" onclick="return confirm('Decommission vehicle?')" class="bg-red-900/10 hover:bg-red-600 text-red-500 hover:text-white p-2.5 rounded-xl transition">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<!-- Modal -->
<div id="v-modal" class="hidden fixed inset-0 bg-black/90 backdrop-blur-md z-50 flex items-center justify-center p-6">
    <div class="bg-[#0B1221] border border-gray-800 p-10 rounded-[3rem] max-w-lg w-full shadow-2xl">
        <div class="flex justify-between items-center mb-8">
            <h3 id="modal-title" class="text-2xl font-black italic text-white tracking-tight">Add New <span class="text-[#FFC000]">Vehicle</span></h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-white"><i data-lucide="x" class="w-6 h-6"></i></button>
        </div>
        <form method="POST" enctype="multipart/form-data" class="space-y-5">
            <input type="hidden" name="vehicle_id" id="v-id">
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Vehicle Name / Model</label>
                <input type="text" name="name" id="v-name" placeholder="Mercedes-Benz V-Class" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-2xl outline-none focus:border-[#FFC000] text-white transition-all font-bold">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Plate Number</label>
                    <input type="text" name="plate_number" id="v-plate" placeholder="XYZ-1234" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-2xl outline-none focus:border-[#FFC000] text-white font-bold uppercase">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Type</label>
                    <select name="vehicle_type" id="v-type" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-2xl outline-none focus:border-[#FFC000] text-white font-bold">
                        <option value="SUV 4 Passengers">SUV 4 Passengers</option>
                        <option value="SUV 7 Passengers">SUV 7 Passengers</option>
                        <option value="VAN 10 Passengers">VAN 10 Passengers</option>
                    </select>
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Upload Display Image</label>
                <input type="file" name="vehicle_image" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-2xl outline-none text-xs text-gray-400 file:bg-[#FFC000] file:border-none file:px-4 file:py-1 file:rounded-full file:mr-4 file:text-[#0A192F] file:font-black">
            </div>
            <div class="flex gap-4 pt-6">
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-800 text-white py-4 rounded-2xl font-black hover:bg-gray-700 transition">Discard</button>
                <button type="submit" name="save_vehicle" class="flex-1 bg-[#FFC000] text-[#0A192F] py-4 rounded-2xl font-black shadow-xl shadow-yellow-500/10 hover:bg-yellow-400 transition transform active:scale-95">Complete Mission</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(data = null) {
    const modal = document.getElementById('v-modal');
    const title = document.getElementById('modal-title');
    const idField = document.getElementById('v-id');
    const nameField = document.getElementById('v-name');
    const plateField = document.getElementById('v-plate');
    const typeField = document.getElementById('v-type');

    if (data) {
        title.innerHTML = 'Modify <span class="text-[#FFC000]">Vehicle</span>';
        idField.value = data.id;
        nameField.value = data.name;
        plateField.value = data.plate_number;
        typeField.value = data.vehicle_type;
    } else {
        title.innerHTML = 'Add New <span class="text-[#FFC000]">Vehicle</span>';
        idField.value = '';
        document.querySelector('#v-modal form').reset();
    }
    modal.classList.remove('hidden');
}

function closeModal() {
    document.getElementById('v-modal').classList.add('hidden');
}
</script>

<?php include 'includes/footer.php'; ?>