<?php 
$page_title = "Admin Inbox";
include 'includes/header.php';

// Mark as Read/Replied
if (isset($_GET['replied'])) {
    mysqli_query($conn, "UPDATE contact_messages SET replied = 1 WHERE id = " . intval($_GET['replied']));
    header("Location: manage-messages.php");
    exit();
}

// Delete Message
if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id = " . intval($_GET['delete']));
    header("Location: manage-messages.php");
    exit();
}

// Search Logic
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$where = $search ? "WHERE name LIKE '%$search%' OR subject LIKE '%$search%' OR message LIKE '%$search%' OR email LIKE '%$search%'" : "";
$messages = mysqli_query($conn, "SELECT * FROM contact_messages $where ORDER BY created_at DESC");
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
    <div>
        <h2 class="text-3xl font-black italic tracking-tighter text-white">Message <span class="text-[#FFC000]">Vault</span></h2>
        <p class="text-xs text-gray-500 uppercase font-black tracking-widest mt-1">Manage customer inquiries & requests</p>
    </div>
    
    <!-- Search Bar -->
    <form class="w-full md:w-96 relative group" method="GET">
        <i data-lucide="search" class="absolute left-4 top-4 text-gray-600 group-focus-within:text-[#FFC000] transition-colors w-5 h-5"></i>
        <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search name, subject, or content..." class="w-full bg-[#0A192F] border border-gray-800 p-4 pl-12 rounded-2xl outline-none focus:border-[#FFC000] text-sm text-white transition-all shadow-xl">
        <?php if($search): ?>
            <a href="manage-messages.php" class="absolute right-4 top-4 text-gray-600 hover:text-white"><i data-lucide="x" class="w-5 h-5"></i></a>
        <?php endif; ?>
    </form>
</div>

<?php if(mysqli_num_rows($messages) == 0): ?>
    <div class="bg-[#0A192F] border border-dashed border-gray-800 p-20 rounded-[3rem] text-center">
        <div class="w-20 h-20 bg-gray-900 rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-lucide="inbox" class="w-10 h-10 text-gray-700"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-600">No messages found</h3>
        <p class="text-sm text-gray-700 mt-2">Try adjusting your search criteria</p>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-6 pb-20">
    <?php while($msg = mysqli_fetch_assoc($messages)): ?>
    <div class="bg-[#0A192F] border <?php echo $msg['replied'] ? 'border-gray-800' : 'border-[#FFC000]/20 shadow-[0_0_30px_rgba(255,192,0,0.03)]'; ?> rounded-[2.5rem] p-8 group transition duration-500 relative overflow-hidden">
        
        <?php if(!$msg['replied']): ?>
            <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-500/5 blur-3xl rounded-full -mr-10 -mt-10"></div>
        <?php endif; ?>

        <div class="flex flex-col lg:flex-row justify-between gap-8 relative z-10">
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <h4 class="text-2xl font-black text-white tracking-tight italic"><?php echo htmlspecialchars($msg['name']); ?></h4>
                    <?php if(!$msg['replied']): ?>
                        <span class="bg-[#FFC000] text-[#0A192F] text-[9px] font-black px-3 py-1 rounded-full uppercase tracking-tighter shadow-lg shadow-yellow-500/10">Active Inquiry</span>
                    <?php else: ?>
                        <span class="bg-gray-800 text-gray-500 text-[9px] font-black px-3 py-1 rounded-full uppercase tracking-tighter">Processed</span>
                    <?php endif; ?>
                </div>

                <div class="flex flex-wrap gap-4 text-xs font-bold uppercase tracking-wider text-gray-600 mb-6">
                    <a href="mailto:<?php echo $msg['email']; ?>" class="flex items-center gap-2 hover:text-white transition"><i data-lucide="mail" class="w-3.5 h-3.5 text-[#FFC000]"></i> <?php echo htmlspecialchars($msg['email']); ?></a>
                    <a href="tel:<?php echo $msg['phone']; ?>" class="flex items-center gap-2 hover:text-white transition"><i data-lucide="phone" class="w-3.5 h-3.5 text-[#FFC000]"></i> <?php echo htmlspecialchars($msg['phone']); ?></a>
                    <span class="flex items-center gap-2 text-gray-700 italic"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> <?php echo date('M d, Y - h:i A', strtotime($msg['created_at'])); ?></span>
                </div>

                <div class="bg-black/20 p-6 rounded-2xl border border-white/5">
                    <p class="text-xs text-[#FFC000] font-black uppercase mb-2 tracking-widest opacity-60">Subject: <?php echo htmlspecialchars($msg['subject'] ?: 'No Subject'); ?></p>
                    <p class="text-gray-400 text-base leading-relaxed"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                </div>
            </div>

            <!-- Dashboard Actions -->
            <div class="flex lg:flex-col justify-start lg:justify-center items-end gap-3 border-t lg:border-t-0 lg:border-l border-gray-800 pt-6 lg:pt-0 lg:pl-10">
                <div class="grid grid-cols-2 lg:grid-cols-1 gap-3 w-full lg:w-48">
                    <a href="tel:<?php echo $msg['phone']; ?>" class="flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-500 text-white py-4 rounded-2xl text-xs font-black uppercase transition shadow-xl shadow-blue-600/10 active:scale-95" title="Call Customer">
                        <i data-lucide="phone-outgoing" class="w-4 h-4"></i> Call
                    </a>
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo urlencode($msg['email']); ?>&su=Re: <?php echo urlencode($msg['subject']); ?>" target="_blank" class="flex items-center justify-center gap-2 bg-yellow-600 hover:bg-yellow-500 text-white py-4 rounded-2xl text-xs font-black uppercase transition shadow-xl shadow-yellow-600/10 active:scale-95" title="Reply with Gmail">
                        <i data-lucide="mail-plus" class="w-4 h-4"></i> Reply
                    </a>
                </div>
                <div class="flex gap-2 w-full lg:w-auto mt-4 lg:mt-0">
                    <?php if(!$msg['replied']): ?>
                        <a href="?replied=<?php echo $msg['id']; ?>" class="flex-1 lg:flex-none flex items-center justify-center gap-2 bg-gray-800 hover:bg-green-600 text-gray-500 hover:text-white p-4 rounded-2xl transition" title="Mark as Read">
                            <i data-lucide="check-check" class="w-5 h-5"></i>
                        </a>
                    <?php endif; ?>
                    <a href="?delete=<?php echo $msg['id']; ?>" onclick="return confirm('Erase this message permanently?')" class="flex-1 lg:flex-none flex items-center justify-center gap-2 bg-red-900/10 hover:bg-red-600 text-red-500 hover:text-white p-4 rounded-2xl transition" title="Delete Permanent">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>