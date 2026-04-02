<?php 
$page_title = "Admin Dashboard";
include 'includes/header.php';

// Stats - Revenue only when COMPLETED
$today_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(price) as total FROM bookings WHERE status = 'completed' AND DATE(pickup_datetime) = CURDATE()"))['total'] ?? 0;
$lifetime_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(price) as total FROM bookings WHERE status = 'completed'"))['total'] ?? 0;

$pending_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'"))['count'];
$unread_messages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM contact_messages WHERE replied = 0"))['count'];

$today_rides = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed' AND DATE(pickup_datetime) = CURDATE()"))['count'];
$active_vehicles = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM vehicles WHERE status = 'active'"))['count'];

// Handle Manual Booking Submission
if (isset($_POST['add_manual_booking'])) {
    $name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $trip_type = mysqli_real_escape_string($conn, $_POST['trip_type']);
    $pickup = mysqli_real_escape_string($conn, $_POST['pickup_location']);
    $dropoff = mysqli_real_escape_string($conn, $_POST['dropoff_location']);
    $datetime = mysqli_real_escape_string($conn, $_POST['pickup_datetime']);
    $vehicle = mysqli_real_escape_string($conn, $_POST['vehicle_type']);
    $adults = intval($_POST['adults']);
    $children = intval($_POST['children']);
    $price = floatval($_POST['price']);
    $flight = mysqli_real_escape_string($conn, $_POST['flight_number']);

    $sql = "INSERT INTO bookings (customer_name, phone_number, email, trip_type, pickup_location, dropoff_location, pickup_datetime, vehicle_type, adults, children, price, flight_number, status) 
            VALUES ('$name', '$phone', '$email', '$trip_type', '$pickup', '$dropoff', '$datetime', '$vehicle', $adults, $children, $price, '$flight', 'confirmed')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?manual_success=1");
        exit();
    }
}

// Status Update
if (isset($_GET['update_id']) && isset($_GET['new_status'])) {
    $id = intval($_GET['update_id']);
    $status = mysqli_real_escape_string($conn, $_GET['new_status']);
    mysqli_query($conn, "UPDATE bookings SET status = '$status' WHERE id = $id");
    header("Location: index.php");
    exit();
}

// Delete
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM bookings WHERE id = $id");
    header("Location: index.php");
    exit();
}

// Booking Search Logic
$booking_search = isset($_GET['bs']) ? mysqli_real_escape_string($conn, $_GET['bs']) : '';
$where_bookings = $booking_search ? "WHERE customer_name LIKE '%$booking_search%' OR phone_number LIKE '%$booking_search%'" : "";
$bookings = mysqli_query($conn, "SELECT * FROM bookings $where_bookings ORDER BY created_at DESC LIMIT 100");

// Fetch Vehicles for dropdown
$fleet_res = mysqli_query($conn, "SELECT name FROM vehicles WHERE status = 'active'");
$fleet_list = [];
while($f = mysqli_fetch_assoc($fleet_res)) { $fleet_list[] = $f; }
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
    <div>
        <h2 class="text-3xl font-black italic tracking-tighter uppercase text-white">Operations <span class="text-[#FFC000]">Pulse</span></h2>
        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-[0.3em] mt-1">Direct Command & Control Dashboard</p>
    </div>
    <div class="flex items-center gap-4 w-full md:w-auto">
        <button onclick="openManualModal()" class="flex-1 md:flex-none bg-[#FFC000] text-[#0A192F] px-8 py-4 rounded-[1.25rem] font-black uppercase text-xs shadow-xl shadow-yellow-500/10 hover:bg-yellow-400 transition transform active:scale-95 flex items-center justify-center gap-2">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Create Manual Booking
        </button>
        <div class="hidden lg:flex bg-gray-800 px-6 py-4 rounded-2xl text-xs font-black items-center gap-3 border border-white/5 shadow-xl text-gray-400">
            <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
            <span><?php echo date('l, M d | h:i A'); ?></span>
        </div>
    </div>
</div>

<!-- Primary Stats Row -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-[#040D1A] p-8 rounded-[2.5rem] border border-gray-800 relative overflow-hidden group hover:border-[#FFC000]/30 transition shadow-2xl">
        <p class="text-gray-500 text-[10px] uppercase font-black tracking-[0.2em] mb-1">Today's Revenue</p>
        <h3 class="text-4xl font-black text-[#FFC000]">$<?php echo number_format($today_revenue, 2); ?></h3>
        <p class="text-[10px] text-gray-500 mt-4 uppercase font-bold tracking-tighter italic">Completed Missions Only</p>
        <i data-lucide="zap" class="absolute -right-4 -bottom-4 w-24 h-24 text-white/5 group-hover:text-[#FFC000]/5 transition"></i>
    </div>

    <div class="bg-[#040D1A] p-8 rounded-[2.5rem] border border-gray-800 relative overflow-hidden group hover:border-blue-500/30 transition shadow-2xl">
        <p class="text-gray-500 text-[10px] uppercase font-black tracking-[0.2em] mb-1">Life-Time Revenue</p>
        <h3 class="text-4xl font-black text-blue-500">$<?php echo number_format($lifetime_revenue, 0); ?></h3>
        <p class="text-[10px] text-gray-500 mt-4 uppercase font-bold tracking-tighter italic">Gross Historical Completed</p>
        <i data-lucide="trending-up" class="absolute -right-4 -bottom-4 w-24 h-24 text-white/5 group-hover:text-blue-500/5 transition"></i>
    </div>

    <div class="bg-[#040D1A] p-8 rounded-[2.5rem] border border-gray-800 relative overflow-hidden group hover:border-yellow-500/30 transition shadow-2xl">
        <p class="text-gray-500 text-[10px] uppercase font-black tracking-[0.2em] mb-1">New Inquiries</p>
        <h3 class="text-4xl font-black text-yellow-500"><?php echo $pending_bookings; ?></h3>
        <p class="text-[10px] text-gray-500 mt-4 uppercase font-bold tracking-tighter italic">Pending Confirmation</p>
        <i data-lucide="bell" class="absolute -right-4 -bottom-4 w-24 h-24 text-white/5 group-hover:text-yellow-500/5 transition"></i>
    </div>

    <div class="bg-[#040D1A] p-8 rounded-[2.5rem] border border-gray-800 relative overflow-hidden group hover:border-purple-500/30 transition shadow-2xl">
        <p class="text-gray-500 text-[10px] uppercase font-black tracking-[0.2em] mb-1">Active Leads</p>
        <h3 class="text-4xl font-black text-purple-500"><?php echo $unread_messages; ?></h3>
        <p class="text-[10px] text-gray-500 mt-4 uppercase font-bold tracking-tighter italic">Unread Support Chats</p>
        <i data-lucide="mail-warning" class="absolute -right-4 -bottom-4 w-24 h-24 text-white/5 group-hover:text-purple-500/5 transition"></i>
    </div>
</div>

<!-- Secondary Row -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <div class="bg-[#040D1A]/50 p-8 rounded-[2.5rem] border border-gray-800 hover:border-green-500/40 transition group flex flex-col justify-center shadow-xl">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-green-500/10 rounded-2xl flex items-center justify-center text-green-500 group-hover:scale-110 transition-transform"><i data-lucide="calendar"></i></div>
            <div>
                <p class="text-gray-500 text-[10px] uppercase font-black tracking-widest">Active Schedule</p>
                <h3 class="text-2xl font-black text-white italic"><?php echo $today_rides; ?> Confirmed</h3>
            </div>
        </div>
    </div>
    
    <div class="bg-[#040D1A]/50 p-8 rounded-[2.5rem] border border-gray-800 hover:border-red-500/40 transition group flex flex-col justify-center shadow-xl">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-red-500/10 rounded-2xl flex items-center justify-center text-red-500 group-hover:scale-110 transition-transform"><i data-lucide="car"></i></div>
            <div>
                <p class="text-gray-500 text-[10px] uppercase font-black tracking-widest">Fleet Readiness</p>
                <h3 class="text-2xl font-black text-white italic"><?php echo $active_vehicles; ?> Asset Ready</h3>
            </div>
        </div>
    </div>

    <!-- Quick Toolbars -->
    <div class="lg:col-span-2 bg-[#040D1A]/50 p-8 rounded-[2.5rem] border border-gray-800 flex items-center justify-around gap-4 overflow-hidden relative shadow-xl">
        <a href="manage-fleet.php" class="text-center group">
            <div class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-2 text-gray-500 group-hover:bg-[#FFC000] group-hover:text-[#0A192F] transition"><i data-lucide="car" class="w-5 h-5"></i></div>
            <span class="text-[9px] uppercase font-black tracking-widest text-gray-600 group-hover:text-white transition">Vehicles</span>
        </a>
        <a href="manage-pricing.php" class="text-center group">
            <div class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-2 text-gray-500 group-hover:bg-[#FFC000] group-hover:text-[#0A192F] transition"><i data-lucide="dollar-sign" class="w-5 h-5"></i></div>
            <span class="text-[9px] uppercase font-black tracking-widest text-gray-600 group-hover:text-white transition">Rates</span>
        </a>
        <a href="manage-messages.php" class="text-center group">
            <div class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-2 text-gray-500 group-hover:bg-[#FFC000] group-hover:text-[#0A192F] transition"><i data-lucide="mail" class="w-5 h-5"></i></div>
            <span class="text-[9px] uppercase font-black tracking-widest text-gray-600 group-hover:text-white transition">Chat</span>
        </a>
        <a href="settings.php" class="text-center group">
            <div class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-2 text-gray-500 group-hover:bg-[#FFC000] group-hover:text-[#0A192F] transition"><i data-lucide="settings" class="w-5 h-5"></i></div>
            <span class="text-[9px] uppercase font-black tracking-widest text-gray-600 group-hover:text-white transition">Control</span>
        </a>
    </div>
</div>

<!-- Bookings Table -->
<div class="bg-[#040D1A] rounded-[3rem] border border-gray-800 overflow-hidden shadow-2xl">
    <div class="p-10 border-b border-gray-800 bg-white/5 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h4 class="font-black text-2xl tracking-tighter italic text-white uppercase">Reservation <span class="text-[#FFC000]">Intelligence</span></h4>
            <p class="text-xs text-gray-500 mt-1 uppercase font-black tracking-widest opacity-60">Global customer logs and mission status</p>
        </div>
        
        <div class="flex flex-col md:flex-row items-center gap-4 w-full lg:w-auto">
            <form class="relative w-full md:w-80 group">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-600 group-focus-within:text-[#FFC000] w-4 h-4 transition"></i>
                <input type="text" name="bs" value="<?php echo htmlspecialchars($booking_search); ?>" placeholder="Search Client or Phone..." class="w-full bg-[#040D1A] border border-gray-800 p-4 pl-12 rounded-2xl outline-none focus:border-[#FFC000] text-sm text-white font-bold transition shadow-inner">
                <?php if($booking_search): ?>
                    <a href="index.php" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white"><i data-lucide="x" class="w-4 h-4"></i></a>
                <?php endif; ?>
            </form>
            <a href="export-bookings.php?bs=<?php echo urlencode($booking_search); ?>" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-4 rounded-2xl font-black uppercase text-xs transition shadow-xl shadow-blue-500/10 flex items-center gap-2 active:scale-95">
                <i data-lucide="download-cloud" class="w-4 h-4"></i> Download CSV
            </a>
        </div>
    </div>
    <div class="overflow-x-auto px-4">
        <table class="w-full text-left text-sm border-spacing-y-4 border-separate">
            <thead class="text-gray-500 uppercase text-[10px] font-black tracking-[0.25em] h-14">
                <tr>
                    <th class="px-6">Primary Identity</th>
                    <th class="px-6">Flight & Logistics</th>
                    <th class="px-6">Engagement Asset</th>
                    <th class="px-6 text-center">Status</th>
                    <th class="px-6 text-right">Mission Actions</th>
                </tr>
            </thead>
            <tbody class="">
                <?php while($row = mysqli_fetch_assoc($bookings)): 
                    $sc = "bg-yellow-500/10 text-yellow-500 border-yellow-500/20";
                    if($row['status'] == 'confirmed') $sc = "bg-blue-500/10 text-blue-500 border-blue-500/20";
                    if($row['status'] == 'completed') $sc = "bg-green-500/10 text-green-500 border-green-500/20";
                    if($row['status'] == 'cancelled') $sc = "bg-red-500/10 text-red-500 border-red-500/20";
                ?>
                <tr class="bg-white/5 hover:bg-white/10 transition-all rounded-3xl group">
                    <td class="p-6 rounded-l-[1.5rem]">
                        <div class="font-black text-white tracking-tight uppercase text-base italic"><?php echo htmlspecialchars($row['customer_name']); ?></div>
                        <div class="text-[10px] text-gray-400 font-bold flex items-center gap-2 mt-2 uppercase tracking-widest">
                            <i data-lucide="hash" class="w-3 h-3 text-[#FFC000]"></i> 72<?php echo $row['id']; ?> | <i data-lucide="phone" class="w-3 h-3 text-[#FFC000]"></i> <?php echo htmlspecialchars($row['phone_number']); ?>
                        </div>
                    </td>
                    <td class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-[9px] bg-[#FFC000] text-[#0A192F] px-3 py-1 rounded-full font-black uppercase tracking-tighter"><?php echo htmlspecialchars($row['trip_type']); ?></span>
                        </div>
                        <div class="flex items-center gap-2 text-white font-bold tracking-tight text-sm">
                            <span class="truncate max-w-[120px] text-gray-500"><?php echo htmlspecialchars($row['pickup_location']); ?></span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-[#FFC000]"></i>
                            <span class="truncate max-w-[120px]"><?php echo htmlspecialchars($row['dropoff_location']); ?></span>
                        </div>
                        <div class="text-[10px] text-gray-600 mt-2 font-black uppercase tracking-widest flex items-center gap-2 italic">
                            <i data-lucide="calendar" class="w-3 h-3 text-blue-500"></i> <?php echo date('M d | h:i A', strtotime($row['pickup_datetime'])); ?>
                        </div>
                    </td>
                    <td class="p-6">
                        <div class="text-white font-black italic tracking-tighter uppercase mb-1 text-base"><?php echo htmlspecialchars($row['vehicle_type']); ?></div>
                        <div class="text-[10px] text-gray-500 font-bold uppercase tracking-[0.1em] flex items-center gap-2">
                             <i data-lucide="user-plus" class="w-3.5 h-3.5 text-[#FFC000]"></i> <?php echo $row['adults']; ?> Adults <?php if(isset($row['children']) && $row['children'] > 0) echo '· ' . $row['children'] . ' Kids'; ?>
                        </div>
                    </td>
                    <td class="p-6 text-center">
                        <span class="px-6 py-2 rounded-xl text-[9px] font-black uppercase border <?php echo $sc; ?> shadow-lg">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td class="p-6 text-right rounded-r-[1.5rem]">
                        <div class="flex justify-end gap-2">
                            <button onclick='viewBooking(<?php echo json_encode($row); ?>)' class="bg-gray-800 hover:bg-gray-700 text-gray-300 p-3 rounded-2xl transition" title="View Full Intel"><i data-lucide="eye" class="w-5 h-5"></i></button>
                            <?php if($row['status'] == 'pending'): ?>
                                <a href="?update_id=<?php echo $row['id']; ?>&new_status=confirmed" class="bg-blue-600 hover:bg-blue-500 text-white p-3 rounded-2xl transition shadow-xl shadow-blue-500/20" title="Confirm Reservation"><i data-lucide="check" class="w-5 h-5"></i></a>
                            <?php endif; ?>
                            <?php if($row['status'] == 'confirmed'): ?>
                                <a href="?update_id=<?php echo $row['id']; ?>&new_status=completed" class="bg-green-600 hover:bg-green-500 text-white p-3 rounded-2xl transition shadow-xl shadow-green-500/20" title="Mission Complete"><i data-lucide="flag" class="w-5 h-5"></i></a>
                            <?php endif; ?>
                            <?php if($row['status'] != 'cancelled' && $row['status'] != 'completed'): ?>
                                <a href="?update_id=<?php echo $row['id']; ?>&new_status=cancelled" class="bg-red-900/10 hover:bg-red-600 text-red-500 hover:text-white p-3 rounded-2xl transition" title="Abort Mission"><i data-lucide="slash" class="w-5 h-5"></i></a>
                            <?php endif; ?>
                            <a href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Erase transaction log?')" class="bg-red-800/20 hover:bg-red-600 text-red-500 hover:text-white p-3 rounded-2xl transition"><i data-lucide="trash-2" class="w-5 h-5"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Manual Booking Modal -->
<div id="manual-modal" class="hidden fixed inset-0 bg-black/95 backdrop-blur-md z-50 flex items-center justify-center p-6 overflow-y-auto">
    <div class="bg-[#0B1221] border border-gray-800 p-10 rounded-[3rem] max-w-4xl w-full shadow-2xl my-auto">
        <div class="flex justify-between items-center mb-10 text-white">
            <h3 class="text-3xl font-black italic uppercase tracking-tighter">Manual <span class="text-[#FFC000]">Reservation</span></h3>
            <button onclick="closeManualModal()"><i data-lucide="x" class="w-8 h-8 text-gray-500 hover:text-white transition"></i></button>
        </div>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Client Name</label>
                <input type="text" name="customer_name" required class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none focus:border-[#FFC000]">
            </div>
            <div class="space-y-1">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Phone Number</label>
                <input type="text" name="phone_number" required class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none focus:border-[#FFC000]">
            </div>
            <div class="space-y-1">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Email Address</label>
                <input type="email" name="email" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none focus:border-[#FFC000]">
            </div>
            <div class="space-y-1">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Trip Type</label>
                <select name="trip_type" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none appearance-none focus:border-[#FFC000]">
                    <option value="arrival">Arrival (Pickup from Airport)</option>
                    <option value="departure">Departure (To Airport)</option>
                </select>
            </div>
            <div class="space-y-1">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Pickup Location</label>
                <input type="text" name="pickup_location" required class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none focus:border-[#FFC000]">
            </div>
            <div class="space-y-1">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Dropoff Location</label>
                <input type="text" name="dropoff_location" required class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none focus:border-[#FFC000]">
            </div>
            <div class="space-y-1">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Schedule Date & Time</label>
                <input type="datetime-local" name="pickup_datetime" required class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none focus:border-[#FFC000]">
            </div>
            <div class="space-y-1">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Vehicle Type</label>
                <select name="vehicle_type" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none appearance-none focus:border-[#FFC000]">
                    <?php foreach($fleet_list as $f): ?>
                        <option value="<?php echo $f['name']; ?>"><?php echo $f['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Adults</label>
                    <input type="number" name="adults" value="1" min="1" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none focus:border-[#FFC000]">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Children</label>
                    <input type="number" name="children" value="0" min="0" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none focus:border-[#FFC000]">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Quoted Price ($)</label>
                    <input type="number" name="price" step="0.01" required class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-[#FFC000] font-black outline-none focus:border-[#FFC000]">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest ml-1">Flight Number</label>
                    <input type="text" name="flight_number" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl text-white font-bold outline-none focus:border-[#FFC000]">
                </div>
            </div>
            <div class="col-span-1 md:col-span-2 pt-6">
                <button type="submit" name="add_manual_booking" class="w-full bg-[#FFC000] text-[#0A192F] py-5 rounded-2xl font-black uppercase text-sm shadow-2xl hover:bg-yellow-400 transition transform active:scale-95">Dispatch Reservation</button>
            </div>
        </form>
    </div>
</div>

<!-- View Intel Modal -->
<div id="view-modal" class="hidden fixed inset-0 bg-black/95 backdrop-blur-md z-50 flex items-center justify-center p-6">
    <div class="bg-[#0B1221] border border-gray-800 p-10 rounded-[3rem] max-w-2xl w-full shadow-2xl">
        <div class="flex justify-between items-center mb-8 text-white">
            <h3 class="text-2xl font-black italic uppercase tracking-tighter">Mission <span class="text-[#FFC000]">Intel</span></h3>
            <button onclick="closeViewModal()"><i data-lucide="x" class="w-6 h-6 text-gray-500 hover:text-white transition"></i></button>
        </div>
        <div id="view-content" class="space-y-8 text-white">
            <!-- Dynamic Content -->
        </div>
        <div class="mt-10 pt-8 border-t border-gray-800 grid grid-cols-2 gap-4">
            <button onclick="closeViewModal()" class="bg-gray-800 py-4 rounded-2xl font-black uppercase text-[10px] text-gray-400 hover:bg-gray-700 transition">Exit Intel</button>
            <a id="view-whatsapp" target="_blank" class="bg-green-600 hover:bg-green-500 py-4 rounded-2xl font-black uppercase text-[10px] text-white flex items-center justify-center gap-2 transition">Contact Client</a>
        </div>
    </div>
</div>

<script>
function openManualModal() {
    document.getElementById('manual-modal').classList.remove('hidden');
}
function closeManualModal() {
    document.getElementById('manual-modal').classList.add('hidden');
}

function viewBooking(data) {
    const content = document.getElementById('view-content');
    const waLink = document.getElementById('view-whatsapp');
    
    let cleanDate = data.pickup_datetime.replace(' ', ' @ ');
    
    content.innerHTML = `
        <div class="grid grid-cols-2 gap-8">
            <div class="space-y-1">
                <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Client Identity</p>
                <p class="text-xl font-black italic uppercase tracking-tighter">${data.customer_name}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Contact Signal</p>
                <p class="text-xl font-black text-[#FFC000]">${data.phone_number}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Current Status</p>
                <p class="text-base font-black uppercase tracking-widest text-blue-500">${data.status}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Revenue Quoted</p>
                <p class="text-xl font-black text-green-500">$${data.price}</p>
            </div>
        </div>
        <div class="bg-white/5 p-6 rounded-2xl border border-white/5 space-y-4">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-[#FFC000]/10 rounded-xl flex items-center justify-center text-[#FFC000]"><i data-lucide="map-pin" class="w-5 h-5"></i></div>
                <div>
                    <p class="text-[9px] text-gray-600 uppercase font-black">Pickup Location</p>
                    <p class="text-sm font-bold text-gray-300">${data.pickup_location}</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-white"><i data-lucide="navigation" class="w-5 h-5"></i></div>
                <div>
                    <p class="text-[9px] text-gray-600 uppercase font-black">Dropoff Location</p>
                    <p class="text-sm font-bold text-white">${data.dropoff_location}</p>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-white/5 p-4 rounded-xl">
                <p class="text-[8px] text-gray-600 uppercase font-black mb-1">Vehicle Asset</p>
                <p class="text-xs font-bold">${data.vehicle_type}</p>
            </div>
             <div class="bg-white/5 p-4 rounded-xl">
                <p class="text-[8px] text-gray-600 uppercase font-black mb-1">Payload (PAX)</p>
                <p class="text-xs font-bold">${data.adults} Adults · ${data.children} Kids</p>
            </div>
        </div>
        <div class="bg-white/5 p-4 rounded-xl">
            <p class="text-[8px] text-gray-600 uppercase font-black mb-1">Flight Identity</p>
            <p class="text-xs font-bold">${data.flight_number || 'N/A'}</p>
        </div>
    `;
    
    waLink.href = `https://wa.me/${data.phone_number.replace(/[^0-9]/g, '')}`;
    
    document.getElementById('view-modal').classList.remove('hidden');
    lucide.createIcons();
}

function closeViewModal() {
    document.getElementById('view-modal').classList.add('hidden');
}
</script>

<?php include 'includes/footer.php'; ?>