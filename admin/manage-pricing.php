<?php 
$page_title = "Manage Pricing";
include 'includes/header.php';

// Fetch Columns (Categories)
$cols_res = mysqli_query($conn, "SELECT * FROM pricing_columns ORDER BY sort_order");
$columns = [];
while($col = mysqli_fetch_assoc($cols_res)) { $columns[] = $col; }

// Save Rate (Add/Update)
if (isset($_POST['save_rate'])) {
    $id = isset($_POST['rate_id']) ? intval($_POST['rate_id']) : 0;
    $city = mysqli_real_escape_string($conn, $_POST['city_name']);
    $prices = [];
    foreach ($columns as $col) { $prices[$col['name']] = $_POST['price_' . $col['id']]; }
    $prices_json = mysqli_real_escape_string($conn, json_encode($prices));

    if ($id > 0) {
        mysqli_query($conn, "UPDATE pricing_rows SET city_name = '$city', prices_json = '$prices_json' WHERE id = $id");
    } else {
        mysqli_query($conn, "INSERT INTO pricing_rows (city_name, prices_json) VALUES ('$city', '$prices_json')");
    }
    header("Location: manage-pricing.php");
    exit();
}

// Delete Rate
if (isset($_GET['delete_row'])) {
    mysqli_query($conn, "DELETE FROM pricing_rows WHERE id = " . intval($_GET['delete_row']));
    header("Location: manage-pricing.php");
    exit();
}

$rates = mysqli_query($conn, "SELECT * FROM pricing_rows ORDER BY city_name ASC");
?>

<div class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-black italic tracking-tighter text-white">Pricing <span class="text-[#FFC000]">Strategy</span></h2>
        <p class="text-xs text-gray-400 uppercase font-bold tracking-widest mt-1 italic">Configure your international & regional rates</p>
    </div>
    <button onclick="openRateModal()" class="bg-[#FFC000] text-[#0A192F] px-8 py-4 rounded-[1.25rem] font-black hover:bg-yellow-400 shadow-xl shadow-yellow-500/10 active:scale-95 transition-all">
        + New Destination
    </button>
</div>

<div class="bg-[#0A192F] rounded-[2.5rem] border border-gray-800 overflow-hidden shadow-2xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 text-gray-500 uppercase text-[10px] font-black tracking-[0.2em] border-b border-gray-800">
                <tr>
                    <th class="p-6">Destination Hub</th>
                    <?php foreach($columns as $col): ?>
                        <th class="p-6"><?php echo htmlspecialchars($col['name']); ?></th>
                    <?php endforeach; ?>
                    <th class="p-6 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800/50">
                <?php while($row = mysqli_fetch_assoc($rates)): 
                    $prices = json_decode($row['prices_json'], true);
                ?>
                <tr class="hover:bg-white/5 transition group">
                    <td class="p-6">
                        <div class="font-black text-white text-lg tracking-tight"><?php echo htmlspecialchars($row['city_name']); ?></div>
                        <div class="text-[10px] text-gray-600 font-bold uppercase mt-1">Ontario Region</div>
                    </td>
                    <?php foreach($columns as $col): ?>
                        <td class="p-6">
                            <div class="text-[#FFC000] font-black text-base">$<?php echo number_format($prices[$col['name']] ?? 0, 2); ?></div>
                            <div class="text-[9px] text-gray-600 font-black uppercase tracking-tighter"><?php echo htmlspecialchars($col['name']); ?></div>
                        </td>
                    <?php endforeach; ?>
                    <td class="p-6 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick='openRateModal(<?php echo json_encode($row); ?>)' class="bg-gray-800 hover:bg-blue-600 text-gray-400 hover:text-white p-2.5 rounded-xl transition shadow-lg">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>
                            <a href="?delete_row=<?php echo $row['id']; ?>" onclick="return confirm('Erase pricing data for <?php echo htmlspecialchars($row['city_name']); ?>?')" class="bg-red-900/10 hover:bg-red-600 text-red-500 hover:text-white p-2.5 rounded-xl transition">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="rate-modal" class="hidden fixed inset-0 bg-black/90 backdrop-blur-md z-50 flex items-center justify-center p-6">
    <div class="bg-[#0B1221] border border-gray-800 p-10 rounded-[3rem] max-w-2xl w-full shadow-2xl">
        <div class="flex justify-between items-center mb-8">
            <h3 id="modal-title" class="text-2xl font-black italic text-white tracking-tight">Add <span class="text-[#FFC000]">Pricing Rate</span></h3>
            <button onclick="closeRateModal()" class="text-gray-500 hover:text-white transition"><i data-lucide="x" class="w-6 h-6"></i></button>
        </div>
        <form method="POST" class="space-y-6">
            <input type="hidden" name="rate_id" id="r-id">
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Destination Name</label>
                <input type="text" name="city_name" id="r-city" placeholder="e.g. Niagara Falls" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-2xl outline-none focus:border-[#FFC000] text-white font-bold transition-all">
            </div>
            
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($columns as $col): 
                    $default_val = ($col['name'] == 'Extra Stop (per stop)') ? '10.00' : '0.00';
                ?>
                <div class="space-y-2">
                    <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1"><?php echo htmlspecialchars($col['name']); ?> ($)</label>
                    <input type="number" name="price_<?php echo $col['id']; ?>" id="r-price-<?php echo $col['id']; ?>" placeholder="<?php echo $default_val; ?>" value="<?php echo $default_val; ?>" step="0.01" required class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-2xl outline-none focus:border-[#FFC000] text-[#FFC000] font-black text-lg transition-all">
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="flex gap-4 pt-6">
                <button type="button" onclick="closeRateModal()" class="flex-1 bg-gray-800 text-white py-4 rounded-[1.25rem] font-black hover:bg-gray-700 transition">Discard</button>
                <button type="submit" name="save_rate" class="flex-1 bg-[#FFC000] text-[#0A192F] py-4 rounded-[1.25rem] font-black shadow-xl shadow-yellow-500/10 hover:bg-yellow-400 transition transform active:scale-95">Save Rate Map</button>
            </div>
        </form>
    </div>
</div>

<script>
function openRateModal(data = null) {
    const modal = document.getElementById('rate-modal');
    const title = document.getElementById('modal-title');
    const idField = document.getElementById('r-id');
    const cityField = document.getElementById('r-city');
    
    // Process columns
    const columns = <?php echo json_encode($columns); ?>;

    if (data) {
        title.innerHTML = 'Update <span class="text-[#FFC000]">Pricing Rate</span>';
        idField.value = data.id;
        cityField.value = data.city_name;
        
        const prices = JSON.parse(data.prices_json);
        columns.forEach(col => {
            const field = document.getElementById('r-price-' + col.id);
            if (field) field.value = prices[col.name] || 0;
        });
    } else {
        title.innerHTML = 'Add <span class="text-[#FFC000]">Pricing Rate</span>';
        idField.value = '';
        document.querySelector('#rate-modal form').reset();
    }
    modal.classList.remove('hidden');
}

function closeRateModal() {
    document.getElementById('rate-modal').classList.add('hidden');
}
</script>

<?php include 'includes/footer.php'; ?>