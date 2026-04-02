<?php
// දැනට ඉන්න පිටුව මොකක්ද කියලා අල්ලගන්නවා (Active Link පෙන්වන්න)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="w-64 min-h-screen bg-[#0A192F] border-r border-gray-800 p-6 fixed top-0 left-0 z-40 overflow-y-auto">
    <h1 class="text-xl font-bold mb-10 cursor-pointer" onclick="window.location.href='index.php'">
        <span class="text-[#FFC000]">PEARSON</span> ADMIN
    </h1>
    
    <nav class="space-y-2">
        <?php
        // Menu Items Array එකක් විදිහට (ලේසියෙන් manage කරන්න)
        $menu = [
            ['file' => 'index.php',            'name' => 'Dashboard',     'icon' => 'layout-dashboard'],
            ['file' => 'manage-content.php',   'name' => 'Site Content',  'icon' => 'edit-3'],
            ['file' => 'manage-fleet.php',     'name' => 'Vehicles',      'icon' => 'car'],
            ['file' => 'manage-services.php',  'name' => 'Services',      'icon' => 'briefcase'],
            ['file' => 'manage-pricing.php',   'name' => 'Pricing Rates', 'icon' => 'dollar-sign'],
            ['file' => 'manage-faq.php',       'name' => 'FAQ',           'icon' => 'help-circle'],
            ['file' => 'manage-why-us.php',    'name' => 'Why Choose Us', 'icon' => 'award'],
            ['file' => 'manage-messages.php',  'name' => 'Messages',      'icon' => 'mail'],
            ['file' => 'settings.php',         'name' => 'Settings',      'icon' => 'settings'],
        ];

        foreach($menu as $item):
            $is_active = ($current_page == $item['file']);
        ?>
            <a href="<?php echo $item['file']; ?>" 
               class="block p-3 rounded-xl transition-all flex items-center gap-3 
               <?php echo $is_active 
                    ? 'bg-[#FFC000] text-[#0A192F] font-bold shadow-lg shadow-yellow-500/10' 
                    : 'text-gray-400 hover:bg-white/5 hover:text-white'; ?>">
                <i data-lucide="<?php echo $item['icon']; ?>" class="w-5 h-5"></i>
                <?php echo $item['name']; ?>
            </a>
        <?php endforeach; ?>

        <!-- Logout (වෙනම තියන්න ඕන) -->
        <div class="pt-8 mt-8 border-t border-gray-800">
            <a href="logout.php" class="block p-3 rounded-xl transition-all flex items-center gap-3 text-red-400 hover:bg-red-500/10 hover:text-red-300">
                <i data-lucide="log-out" class="w-5 h-5"></i> Logout
            </a>
        </div>
    </nav>
</div>