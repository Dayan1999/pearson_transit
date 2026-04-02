<?php 
$page_title = "Manage Site Content";
include 'includes/header.php';

// 1. දැනට පවතින දත්ත ලබාගැනීම
$res = mysqli_query($conn, "SELECT * FROM site_content WHERE id = 1");
$site = mysqli_fetch_assoc($res);

// 2. Background Image එකක් ඉවත් කිරීමේ Logic එක
if (isset($_GET['remove_bg'])) {
    $img_to_remove = $_GET['remove_bg'];
    $images = json_decode($site['background_images'] ?? '[]', true);
    $images = array_values(array_filter($images, function($img) use ($img_to_remove) {
        return $img !== $img_to_remove;
    }));
    $new_json = mysqli_real_escape_string($conn, json_encode($images));
    mysqli_query($conn, "UPDATE site_content SET background_images = '$new_json' WHERE id = 1");
    header("Location: manage-content.php");
    exit();
}

// 3. Form එක Submit කළ විට Update කිරීම
if (isset($_POST['update_content'])) {
    
    // සියලුම සාමාන්‍ය Text Inputs ලබාගැනීම
    $data = [];
    foreach ($_POST as $key => $value) {
        if ($key != 'update_content') {
            $data[$key] = mysqli_real_escape_string($conn, $value);
        }
    }

    // Airports List JSON කිරීම
    $airports_array = array_map('trim', explode(',', $_POST['airports_list']));
    $airports_json = mysqli_real_escape_string($conn, json_encode($airports_array));

    // Multiple Background Images Upload
    $current_bg_images = json_decode($site['background_images'] ?? '[]', true);
    if (!empty($_FILES['bg_images']['name'][0])) {
        foreach ($_FILES['bg_images']['tmp_name'] as $key => $tmp_name) {
            if (!empty($tmp_name)) {
                $filename = time() . "_bg_" . $key . "_" . $_FILES['bg_images']['name'][$key];
                if (move_uploaded_file($tmp_name, "../static/images/" . $filename)) {
                    $current_bg_images[] = "static/images/" . $filename;
                }
            }
        }
    }
    $bg_images_json = mysqli_real_escape_string($conn, json_encode($current_bg_images));

    // Why Choose Us Image Upload
    $wcu_image_sql = "";
    if (!empty($_FILES['why_choose_us_image']['name'])) {
        $wcu_filename = time() . "_wcu_" . $_FILES['why_choose_us_image']['name'];
        if (move_uploaded_file($_FILES['why_choose_us_image']['tmp_name'], "../static/images/" . $wcu_filename)) {
            $wcu_path = "static/images/" . $wcu_filename;
            $wcu_image_sql = ", why_choose_us_image = '$wcu_path'";
        }
    }

    // මහා SQL Query එක (සියලුම Fields සමඟ)
    $sql = "UPDATE site_content SET 
        hero_title = '{$data['hero_title']}',
        hero_highlight = '{$data['hero_highlight']}',
        hero_description = '{$data['hero_description']}',
        phone_number = '{$data['phone_number']}',
        email = '{$data['email']}',
        contact_address = '{$data['contact_address']}',
        call_service_text = '{$data['call_service_text']}',
        contact_label = '{$data['contact_label']}',
        contact_title = '{$data['contact_title']}',
        contact_description = '{$data['contact_description']}',
        mission_title = '{$data['mission_title']}',
        mission_description = '{$data['mission_description']}',
        mission_icon = '{$data['mission_icon']}',
        vision_title = '{$data['vision_title']}',
        vision_description = '{$data['vision_description']}',
        vision_icon = '{$data['vision_icon']}',
        why_choose_us_label = '{$data['why_choose_us_label']}',
        why_choose_us_title = '{$data['why_choose_us_title']}',
        why_choose_us_description = '{$data['why_choose_us_description']}',
        fleet_heading = '{$data['fleet_heading']}',
        fleet_description = '{$data['fleet_description']}',
        services_label = '{$data['services_label']}',
        services_title = '{$data['services_title']}',
        services_description = '{$data['services_description']}',
        pricing_label = '{$data['pricing_label']}',
        pricing_title = '{$data['pricing_title']}',
        pricing_description = '{$data['pricing_description']}',
        faq_label = '{$data['faq_label']}',
        faq_title = '{$data['faq_title']}',
        working_hours_mon = '{$data['working_hours_mon']}',
        working_hours_tue = '{$data['working_hours_tue']}',
        working_hours_wed = '{$data['working_hours_wed']}',
        working_hours_thu = '{$data['working_hours_thu']}',
        working_hours_fri = '{$data['working_hours_fri']}',
        working_hours_sat = '{$data['working_hours_sat']}',
        working_hours_sun = '{$data['working_hours_sun']}',
        airports_list = '$airports_json',
        background_images = '$bg_images_json'
        $wcu_image_sql
        WHERE id = 1";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Content updated successfully!'); window.location.href='manage-content.php';</script>";
    } else {
        echo "<div class='bg-red-600 p-4 mb-4'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold">Manage <span class="text-[#FFC000]">Site Content</span></h2>
</div>

<form method="POST" enctype="multipart/form-data" class="space-y-10 max-w-5xl pb-32">
    
    <!-- Hero & Slideshow -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800 shadow-xl">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="image"></i> Hero Section & Background Slideshow</h3>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <?php 
            $bgs = json_decode($site['background_images'] ?? '[]', true);
            foreach($bgs as $bg): ?>
                <div class="relative group rounded-xl overflow-hidden h-28 border border-gray-700">
                    <img src="../<?php echo $bg; ?>" class="w-full h-full object-cover">
                    <a href="?remove_bg=<?php echo urlencode($bg); ?>" class="absolute inset-0 bg-red-600/80 opacity-0 group-hover:opacity-100 flex items-center justify-center text-xs font-bold transition">Remove</a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Add Slideshow Images</label>
                <input type="file" name="bg_images[]" multiple class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Hero Title</label>
                <input type="text" name="hero_title" value="<?php echo htmlspecialchars($site['hero_title']); ?>" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl outline-none focus:border-[#FFC000]">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Hero Highlight (Yellow)</label>
                <input type="text" name="hero_highlight" value="<?php echo htmlspecialchars($site['hero_highlight']); ?>" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl outline-none focus:border-[#FFC000]">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Hero Description</label>
                <textarea name="hero_description" rows="2" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-2xl outline-none focus:border-[#FFC000]"><?php echo htmlspecialchars($site['hero_description']); ?></textarea>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="briefcase"></i> Services Section Header</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Label</label>
                <input type="text" name="services_label" value="<?php echo htmlspecialchars($site['services_label']); ?>" placeholder="Label" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Title</label>
                <input type="text" name="services_title" value="<?php echo htmlspecialchars($site['services_title']); ?>" placeholder="Title" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="col-span-2 space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Description</label>
                <textarea name="services_description" rows="2" placeholder="Description (Leave empty to hide)" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none"><?php echo htmlspecialchars($site['services_description']); ?></textarea>
            </div>
        </div>
    </div>

    <!-- Pricing Section -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="dollar-sign"></i> Pricing Section Header</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Label</label>
                <input type="text" name="pricing_label" value="<?php echo htmlspecialchars($site['pricing_label']); ?>" placeholder="Label" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Title</label>
                <input type="text" name="pricing_title" value="<?php echo htmlspecialchars($site['pricing_title']); ?>" placeholder="Title" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="col-span-2 space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Description</label>
                <textarea name="pricing_description" rows="2" placeholder="Description (Leave empty to hide)" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none"><?php echo htmlspecialchars($site['pricing_description']); ?></textarea>
            </div>
        </div>
    </div>

    <!-- Fleet Section -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="car"></i> Fleet Section Heading</h3>
        <div class="grid grid-cols-1 gap-4">
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Heading</label>
                <input type="text" name="fleet_heading" value="<?php echo htmlspecialchars($site['fleet_heading'] ?? ''); ?>" placeholder="Fleet Heading" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Description</label>
                <textarea name="fleet_description" rows="2" placeholder="Fleet Description" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none"><?php echo htmlspecialchars($site['fleet_description'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>

    <!-- Why Choose Us Global -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="award"></i> Why Choose Us Section Header</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Label</label>
                <input type="text" name="why_choose_us_label" value="<?php echo htmlspecialchars($site['why_choose_us_label'] ?? ''); ?>" placeholder="Label" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Title</label>
                <input type="text" name="why_choose_us_title" value="<?php echo htmlspecialchars($site['why_choose_us_title'] ?? ''); ?>" placeholder="Title" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="col-span-2 space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Description</label>
                <textarea name="why_choose_us_description" rows="2" placeholder="Description" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none"><?php echo htmlspecialchars($site['why_choose_us_description'] ?? ''); ?></textarea>
            </div>
            
            <div class="col-span-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest block mb-2">Featured Image</label>
                <?php if(!empty($site['why_choose_us_image'])): ?>
                    <div class="mb-4 relative w-48 h-32 rounded-xl overflow-hidden border border-gray-700">
                        <img src="../<?php echo $site['why_choose_us_image']; ?>" class="w-full h-full object-cover">
                    </div>
                <?php endif; ?>
                <input type="file" name="why_choose_us_image" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="heart"></i> Mission & Vision Icons & Text</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-4 p-4 border border-white/5 rounded-2xl bg-white/5">
                <p class="text-blue-400 font-bold uppercase text-xs">Mission Settings</p>
                <input type="text" name="mission_title" value="<?php echo htmlspecialchars($site['mission_title']); ?>" placeholder="Title" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
                <input type="text" name="mission_icon" value="<?php echo htmlspecialchars($site['mission_icon']); ?>" placeholder="Icon Name (e.g. heart, zap, award)" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
                <textarea name="mission_description" rows="3" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none"><?php echo htmlspecialchars($site['mission_description']); ?></textarea>
            </div>
            <div class="space-y-4 p-4 border border-white/5 rounded-2xl bg-white/5">
                <p class="text-yellow-400 font-bold uppercase text-xs">Vision Settings</p>
                <input type="text" name="vision_title" value="<?php echo htmlspecialchars($site['vision_title']); ?>" placeholder="Title" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
                <input type="text" name="vision_icon" value="<?php echo htmlspecialchars($site['vision_icon']); ?>" placeholder="Icon Name (e.g. eye, star, clock)" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
                <textarea name="vision_description" rows="3" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none"><?php echo htmlspecialchars($site['vision_description']); ?></textarea>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="help-circle"></i> FAQ Section Header</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Label</label>
                <input type="text" name="faq_label" value="<?php echo htmlspecialchars($site['faq_label'] ?? ''); ?>" placeholder="Label" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Title</label>
                <input type="text" name="faq_title" value="<?php echo htmlspecialchars($site['faq_title'] ?? ''); ?>" placeholder="Title" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="mail"></i> Contact Section & Details</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Label</label>
                <input type="text" name="contact_label" value="<?php echo htmlspecialchars($site['contact_label']); ?>" placeholder="Label" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Title</label>
                <input type="text" name="contact_title" value="<?php echo htmlspecialchars($site['contact_title']); ?>" placeholder="Title" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="col-span-2 space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Description</label>
                <textarea name="contact_description" rows="2" placeholder="Contact Description" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none"><?php echo htmlspecialchars($site['contact_description']); ?></textarea>
            </div>
            
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Phone Number</label>
                <input type="text" name="phone_number" value="<?php echo htmlspecialchars($site['phone_number']); ?>" placeholder="Phone" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Email Address</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($site['email']); ?>" placeholder="Email" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Physical Address</label>
                <input type="text" name="contact_address" value="<?php echo htmlspecialchars($site['contact_address']); ?>" placeholder="Address" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] text-gray-500 uppercase font-black tracking-widest">Call Service Subtext</label>
                <input type="text" name="call_service_text" value="<?php echo htmlspecialchars($site['call_service_text']); ?>" placeholder="Call Service 24/7 Text" class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none">
            </div>
        </div>
    </div>

    <!-- Airports List -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="plane"></i> Supported Airports (Booking Form)</h3>
        <p class="text-xs text-gray-500 mb-4 font-medium italic">Enter airport names separated by commas. These will appear in the booking form dropdown.</p>
        <?php 
            $airports_val = "";
            if (!empty($site['airports_list'])) {
                $airports_arr = json_decode($site['airports_list'], true);
                if (is_array($airports_arr)) $airports_val = implode(', ', $airports_arr);
            }
        ?>
        <input type="text" name="airports_list" value="<?php echo htmlspecialchars($airports_val); ?>" placeholder="Pearson International Airport, Billy Bishop Town Airport..." class="w-full bg-[#040D1A] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
    </div>

    <!-- Working Hours -->
    <div class="bg-[#0A192F] p-8 rounded-[2.5rem] border border-gray-800">
        <h3 class="text-xl font-bold text-[#FFC000] mb-6 flex items-center gap-2"><i data-lucide="clock"></i> Business / Working Hours</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php 
            $days = [
                'mon' => 'Monday', 'tue' => 'Tuesday', 'wed' => 'Wednesday', 
                'thu' => 'Thursday', 'fri' => 'Friday', 'sat' => 'Saturday', 'sun' => 'Sunday'
            ];
            foreach($days as $key => $day):
                $field = "working_hours_" . $key;
            ?>
            <div class="space-y-1">
                <label class="text-[10px] text-gray-500 uppercase font-black"><?php echo $day; ?></label>
                <input type="text" name="<?php echo $field; ?>" value="<?php echo htmlspecialchars($site[$field] ?? ''); ?>" placeholder="e.g. 24 Hours" class="w-full bg-[#040D1A] border border-gray-700 p-3 rounded-xl outline-none text-sm focus:border-[#FFC000]">
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Floating Save Button -->
    <div class="fixed bottom-10 right-10 z-50">
        <button type="submit" name="update_content" class="bg-[#FFC000] text-[#0A192F] font-black py-5 px-12 rounded-2xl hover:bg-yellow-400 shadow-2xl flex items-center gap-3 active:scale-95 transition-all">
            <i data-lucide="save" class="w-6 h-6"></i> SAVE ALL CHANGES
        </button>
    </div>
</form>

<?php include 'includes/footer.php'; ?>