<?php
include 'includes/db.php';

$site_res = mysqli_query($conn, "SELECT * FROM site_content WHERE id = 1");
$site = mysqli_fetch_assoc($site_res);

$bg_images = json_decode($site['background_images'] ?? '[]', true);
$airports = json_decode($site['airports_list'] ?? '[]', true);

$services = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
$why_us = mysqli_query($conn, "SELECT * FROM why_choose_us ORDER BY id ASC");
$fleet = mysqli_query($conn, "SELECT * FROM vehicles WHERE status = 'active'");
$faqs = mysqli_query($conn, "SELECT * FROM faqs");
$pricing_cols = mysqli_query($conn, "SELECT * FROM pricing_columns ORDER BY sort_order");
$pricing_rows = mysqli_query($conn, "SELECT * FROM pricing_rows ORDER BY city_name ASC");

$v_types = ['SUV 4 Passengers', 'SUV 7 Passengers', 'VAN 10 Passengers'];
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site['hero_title']; ?> | Pearson Transit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @keyframes fade-in-up { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
        @keyframes slide-in-right { from { opacity:0; transform:translateX(50px); } to { opacity:1; transform:translateX(0); } }
        .animate-fade-in-up { animation: fade-in-up 0.8s ease-out forwards; }
        .animate-slide-in-right { animation: slide-in-right 0.8s ease-out 0.3s forwards; opacity:0; }
        .custom-scrollbar::-webkit-scrollbar { width:5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background:#040D1A; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background:#FFC000; border-radius:10px; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="min-h-screen bg-[#0A192F] text-white font-sans overflow-x-hidden">

    <!-- NAVBAR (Logo Animation + Scroll Effect) -->
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-500 border-b border-transparent py-4">
        <div class="max-w-[1600px] mx-auto px-6 flex justify-between items-center">
            <!-- Logo: assets/logo.png -->
            <div onclick="window.scrollTo({top:0, behavior:'smooth'})" class="cursor-pointer transition-all duration-700 ease-in-out" id="logo-wrap">
                <img src="assets/logo.png" alt="Pearson Transit" id="site-logo" class="transition-all duration-700 ease-in-out h-14 md:h-20">
            </div>
            
            <div class="hidden lg:flex space-x-10 font-medium text-base uppercase tracking-wide">
                <a href="#home" class="hover:text-[#FFC000] transition">Home</a>
                <a href="#services" class="hover:text-[#FFC000] transition">Services</a>
                <a href="#about" class="hover:text-[#FFC000] transition">About</a>
                <a href="#fleet" class="hover:text-[#FFC000] transition">Fleet</a>
                <a href="#contact" class="hover:text-[#FFC000] transition">Contact</a>
            </div>

            <a href="tel:<?php echo $site['phone_number']; ?>" class="bg-[#FFC000] text-[#0A192F] px-6 py-2.5 rounded-full font-bold hover:bg-yellow-400 flex items-center gap-2 shadow-lg shadow-yellow-500/20 hover:scale-105 transition-all">
                <i data-lucide="phone" class="w-5 h-5"></i> <span class="text-lg hidden sm:inline"><?php echo $site['phone_number']; ?></span>
            </a>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <div id="home" class="relative pt-32 pb-20 min-h-[95vh] flex items-center">
        <!-- Background Slideshow + Gradient -->
        <div class="absolute inset-0 z-0">
            <!-- Dark Gradient Overlay -->
            <div class="absolute inset-0 z-10 bg-gradient-to-r from-[#0A192F] via-[#0A192F]/85 to-[#0A192F]/30"></div>
            <div class="absolute inset-0 z-[9] bg-gradient-to-t from-[#0A192F] via-transparent to-[#0A192F]/50"></div>
            
            <!-- Slideshow Images -->
            <?php if(count($bg_images) > 0): ?>
                <?php foreach($bg_images as $idx => $img): ?>
                    <img src="<?php echo $img; ?>" class="hero-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-[2000ms] ease-in-out <?php echo $idx==0?'opacity-70':'opacity-0'; ?>">
                <?php endforeach; ?>
            <?php else: ?>
                <div class="absolute inset-0 bg-[#0A192F]"></div>
            <?php endif; ?>
        </div>
        
        <div class="relative z-20 max-w-[1600px] mx-auto px-6 grid lg:grid-cols-12 gap-12 items-center w-full">
            <!-- Left Side Content -->
            <div class="lg:col-span-7 space-y-8 animate-fade-in-up">
                <div class="inline-block px-4 py-1 border border-[#FFC000]/50 rounded-full text-[#FFC000] text-sm font-bold tracking-widest uppercase">Premium Airport Chauffeur</div>
                <h1 class="text-5xl md:text-7xl xl:text-8xl font-bold leading-tight">
                    <?php echo $site['hero_title']; ?> <br/>
                    <span class="text-[#FFC000] drop-shadow-[0_0_30px_rgba(255,192,0,0.3)]"><?php echo $site['hero_highlight']; ?></span>
                </h1>
                <p class="text-gray-300 text-xl max-w-xl leading-relaxed"><?php echo $site['hero_description']; ?></p>
                <div class="flex gap-8 pt-4">
                    <div class="flex items-center gap-3"><i data-lucide="shield-check" class="text-[#FFC000] w-7 h-7"></i> <span class="font-bold text-lg">Safe & Secure</span></div>
                    <div class="flex items-center gap-3"><i data-lucide="clock" class="text-[#FFC000] w-7 h-7"></i> <span class="font-bold text-lg">Always On Time</span></div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="lg:col-span-5 animate-slide-in-right">
                <div class="bg-[#0A192F]/80 backdrop-blur-2xl p-8 rounded-3xl border border-white/10 shadow-[0_0_60px_rgba(0,0,0,0.5)] hover:border-[#FFC000]/20 transition-all duration-500">
                    
                    <div class="flex bg-[#040D1A] p-1.5 rounded-xl mb-6">
                        <button type="button" onclick="setTripType('arrival')" id="tab-arrival" class="flex-1 py-3 rounded-lg text-sm font-bold transition-all bg-[#FFC000] text-[#0A192F] shadow-lg">Pickup from Airport</button>
                        <button type="button" onclick="setTripType('departure')" id="tab-departure" class="flex-1 py-3 rounded-lg text-sm font-bold text-gray-400 hover:text-white transition-all">Drop-off to Airport</button>
                    </div>

                    <form action="booking-handler.php" method="POST" class="space-y-4">
                        <input type="hidden" name="trip_type" id="input_trip_type" value="arrival">
                        
                        <!-- Airport Input with Search -->
                        <div class="relative">
                            <i data-lucide="map-pin" class="absolute left-4 top-4 text-[#FFC000] w-5 h-5 z-10"></i>
                            <input type="text" id="airport-input" name="airport" placeholder="Search Airport..." autocomplete="off" required class="w-full bg-[#040D1A] border border-gray-600 pl-12 p-4 rounded-xl text-white outline-none focus:border-[#FFC000] text-lg transition-all">
                            <div id="suggestions" class="hidden absolute w-full mt-1 bg-[#0B1221] border border-gray-700 rounded-xl shadow-2xl z-50 max-h-48 overflow-y-auto custom-scrollbar"></div>
                        </div>

                        <div class="relative">
                            <i data-lucide="map-pin" class="absolute left-4 top-4 text-gray-500 w-5 h-5"></i>
                            <input type="text" name="address" required id="address-input" placeholder="Drop-off Address" class="w-full bg-[#040D1A] border border-gray-600 pl-12 p-4 rounded-xl text-white outline-none focus:border-[#FFC000] text-lg transition-all">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <input type="datetime-local" name="pickup_datetime" required class="bg-[#040D1A] border border-gray-600 p-4 rounded-xl text-white outline-none focus:border-[#FFC000] text-sm [color-scheme:dark]">
                            <input type="text" name="flight_number" placeholder="Flight No (Opt)" class="bg-[#040D1A] border border-gray-600 p-4 rounded-xl text-white outline-none focus:border-[#FFC000] text-sm">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <select name="vehicle_type" required class="bg-[#040D1A] border border-gray-600 p-4 rounded-xl text-white outline-none focus:border-[#FFC000] text-sm">
                                <option value="">Select Vehicle</option>
                                <?php foreach($v_types as $type): ?>
                                    <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" name="adults" value="1" min="1" class="bg-[#040D1A] border border-gray-600 p-4 rounded-xl text-white outline-none focus:border-[#FFC000] text-sm">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="customer_name" required placeholder="Your Name" class="bg-[#040D1A] border border-gray-600 p-4 rounded-xl text-white outline-none focus:border-[#FFC000] text-sm">
                            <input type="tel" name="phone_number" required placeholder="Phone Number" class="bg-[#040D1A] border border-gray-600 p-4 rounded-xl text-white outline-none focus:border-[#FFC000] text-sm">
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-[#FFC000] to-yellow-600 hover:to-yellow-500 text-[#0A192F] font-extrabold py-4 rounded-xl text-xl shadow-lg shadow-yellow-500/20 mt-2 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                            BOOK YOUR RIDE NOW
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SERVICES SECTION -->
    <section id="services" class="py-24 bg-white text-[#0A192F]">
        <div class="max-w-[1600px] mx-auto px-6 text-center">
            <span class="text-[#FFC000] font-bold uppercase tracking-wider text-sm"><?php echo $site['services_label']; ?></span>
            <h2 class="text-4xl md:text-5xl font-bold mt-3 mb-6"><?php echo $site['services_title']; ?></h2>
            <?php if(!empty($site['services_description'])): ?>
                <p class="text-gray-500 max-w-3xl mx-auto mb-16 text-lg"><?php echo $site['services_description']; ?></p>
            <?php else: ?>
                <div class="mb-16"></div>
            <?php endif; ?>
            <div class="grid md:grid-cols-3 gap-12">
                <?php while($s = mysqli_fetch_assoc($services)): ?>
                <div class="group hover:-translate-y-2 transition-transform duration-300">
                    <div class="h-64 overflow-hidden rounded-2xl mb-8 shadow-xl">
                        <img src="<?php echo $s['image_url']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <h3 class="text-2xl font-bold mb-4 group-hover:text-[#FFC000] transition-colors"><?php echo $s['title']; ?></h3>
                    <p class="text-gray-600 px-4 leading-relaxed text-center"><?php echo $s['description']; ?></p>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="py-24 bg-[#0B1221] relative overflow-hidden">
        <div class="max-w-[1600px] mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <div>
                    <span class="text-[#FFC000] font-bold uppercase tracking-wider"><?php echo $site['why_choose_us_label']; ?></span>
                    <h2 class="text-4xl md:text-6xl font-bold text-white mt-3 mb-8"><?php echo $site['why_choose_us_title']; ?></h2>
                    <p class="text-gray-400 text-lg mb-10 leading-relaxed"><?php echo $site['why_choose_us_description']; ?></p>
                    <div class="grid sm:grid-cols-2 gap-8">
                        <?php while($w = mysqli_fetch_assoc($why_us)): ?>
                        <div class="bg-[#0A192F] p-6 rounded-2xl border border-gray-800 hover:border-[#FFC000]/50 transition group">
                            <div class="text-[#FFC000] mb-4"><i data-lucide="<?php echo $w['icon_name']; ?>" class="w-8 h-8"></i></div>
                            <h4 class="text-xl font-bold text-white mb-2"><?php echo $w['title']; ?></h4>
                            <p class="text-gray-400 text-sm"><?php echo $w['description']; ?></p>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <div class="relative h-[600px] rounded-3xl overflow-hidden shadow-2xl border border-gray-700">
                    <?php if($site['why_choose_us_image']): ?>
                        <img src="<?php echo $site['why_choose_us_image']; ?>" class="w-full h-full object-cover">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section class="py-24 bg-[#0A192F]">
        <div class="max-w-[1600px] mx-auto px-6 text-center">
            <span class="text-[#FFC000] font-bold uppercase tracking-wider text-sm"><?php echo $site['pricing_label'] ?: 'Transparent Pricing'; ?></span>
            <h2 class="text-4xl md:text-5xl font-bold mt-3 mb-6"><?php echo $site['pricing_title'] ?: 'Competitive <span class="text-[#FFC000]">Rates</span>'; ?></h2>
            <?php if(!empty($site['pricing_description'])): ?>
                <p class="text-gray-400 max-w-3xl mx-auto mb-16 text-lg"><?php echo $site['pricing_description']; ?></p>
            <?php else: ?>
                <div class="mb-16"></div>
            <?php endif; ?>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while($row = mysqli_fetch_assoc($pricing_rows)): 
                    $prices = json_decode($row['prices_json'], true);
                ?>
                <div class="bg-[#0B1221] border border-gray-800 rounded-3xl p-8 hover:border-[#FFC000]/50 transition text-left group hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-6">
                        <div class="h-12 w-12 bg-[#FFC000]/10 rounded-2xl flex items-center justify-center text-[#FFC000]"><i data-lucide="map-pin" class="w-6 h-6"></i></div>
                        <div class="bg-[#FFC000] text-[#0A192F] px-3 py-1 rounded-full text-xs font-black uppercase">Flat Rate</div>
                    </div>
                    <h3 class="text-2xl font-bold mb-6 group-hover:text-[#FFC000] transition"><?php echo $row['city_name']; ?></h3>
                    <?php mysqli_data_seek($pricing_cols, 0); while($col = mysqli_fetch_assoc($pricing_cols)): ?>
                    <div class="flex justify-between py-3 border-b border-gray-800/50 last:border-0">
                        <span class="text-gray-400 text-sm"><?php echo $col['name']; ?></span>
                        <span class="text-white font-bold text-xl">$<?php echo $prices[$col['name']] ?? '-'; ?></span>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- MISSION & VISION -->
    <section id="about" class="py-20 bg-gray-50 text-[#0A192F]">
        <div class="max-w-[1400px] mx-auto px-6 grid md:grid-cols-2 gap-10">
            <div class="bg-white p-12 rounded-[2rem] shadow-sm hover:shadow-xl transition border border-gray-100">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-8"><i data-lucide="<?php echo $site['mission_icon'] ?: 'heart'; ?>" class="w-8 h-8"></i></div>
                <h3 class="text-3xl font-bold mb-4"><?php echo $site['mission_title']; ?></h3>
                <p class="text-gray-600 text-lg leading-relaxed text-justify"><?php echo $site['mission_description']; ?></p>
            </div>
            <div class="bg-white p-12 rounded-[2rem] shadow-sm hover:shadow-xl transition border border-gray-100">
                <div class="w-16 h-16 bg-yellow-50 rounded-2xl flex items-center justify-center text-yellow-600 mb-8"><i data-lucide="<?php echo $site['vision_icon'] ?: 'star'; ?>" class="w-8 h-8"></i></div>
                <h3 class="text-3xl font-bold mb-4"><?php echo $site['vision_title']; ?></h3>
                <p class="text-gray-600 text-lg leading-relaxed text-justify"><?php echo $site['vision_description']; ?></p>
            </div>
        </div>
    </section>

    <!-- FLEET -->
    <section id="fleet" class="py-24 bg-[#0A192F]">
        <div class="max-w-[1600px] mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-16"><?php echo $site['fleet_heading']; ?></h2>
            <div class="grid md:grid-cols-3 gap-8">
                <?php while($car = mysqli_fetch_assoc($fleet)): 
                    $bags = "3-4 Bags";
                    if($car['vehicle_type'] == "SUV 7 Passengers") $bags = "5-6 Bags";
                    if($car['vehicle_type'] == "VAN 10 Passengers") $bags = "8-10 Bags";
                ?>
                <div class="bg-[#0B1221] border border-gray-800 rounded-2xl overflow-hidden hover:border-[#FFC000] transition-all group shadow-xl hover:-translate-y-2 duration-300">
                    <div class="h-64 bg-gray-900 relative overflow-hidden">
                        <img src="<?php echo $car['image_url']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-[#FFC000] text-[#0A192F] text-xs font-bold px-3 py-1 rounded-full uppercase"><?php echo $car['vehicle_type']; ?></div>
                    </div>
                    <div class="p-8 text-left">
                        <h3 class="text-2xl font-bold group-hover:text-[#FFC000] transition"><?php echo $car['name']; ?></h3>
                        <div class="flex gap-4 text-gray-400 text-sm mt-4">
                            <span class="flex items-center gap-2"><i data-lucide="users" class="w-4 h-4 text-[#FFC000]"></i> <?php echo $car['vehicle_type']; ?></span>
                            <span class="flex items-center gap-2"><i data-lucide="briefcase" class="w-4 h-4 text-[#FFC000]"></i> <?php echo $bags; ?></span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="py-24 bg-[#0B1221]">
        <div class="max-w-[1000px] mx-auto px-6">
            <div class="text-center mb-16">
                <span class="text-[#FFC000] font-bold uppercase tracking-wider text-sm"><?php echo $site['faq_label']; ?></span>
                <h2 class="text-4xl font-bold mt-3"><?php echo $site['faq_title']; ?></h2>
            </div>
            <div class="space-y-4">
                <?php while($f = mysqli_fetch_assoc($faqs)): ?>
                <div class="bg-[#0A192F] border border-gray-800 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex justify-between items-center p-6 text-left hover:bg-white/5 transition">
                        <span class="text-lg font-bold"><?php echo $f['question']; ?></span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 transition-transform duration-300 faq-icon"></i>
                    </button>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <div class="p-6 pt-0 text-gray-400 leading-relaxed border-t border-gray-800/50"><?php echo $f['answer']; ?></div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="py-24 bg-[#0A192F] border-t border-gray-800">
        <div class="max-w-[1600px] mx-auto px-6 grid lg:grid-cols-2 gap-20">
            <div>
                <h2 class="text-4xl md:text-5xl font-bold mb-6">Get in <span class="text-[#FFC000]">Touch</span></h2>
                <p class="text-gray-400 mb-10 text-lg"><?php echo $site['contact_description']; ?></p>
                <div class="space-y-8">
                    <a href="tel:<?php echo $site['phone_number']; ?>" class="flex items-center gap-6 bg-[#FFC000] p-6 rounded-3xl hover:bg-yellow-400 transition-all transform hover:scale-105 shadow-xl shadow-yellow-500/20 active:scale-95 group">
                        <div class="w-14 h-14 bg-white/30 rounded-full flex items-center justify-center text-[#0A192F] group-hover:rotate-12 transition-transform"><i data-lucide="phone" class="w-7 h-7"></i></div>
                        <div>
                            <p class="text-[#0A192F] text-xs uppercase font-black opacity-80 mb-0.5 tracking-tighter"><?php echo $site['call_service_text']; ?></p>
                            <p class="text-[#0A192F] text-2xl font-black"><?php echo $site['phone_number']; ?></p>
                        </div>
                    </a>
                </div>
                <div class="space-y-8 mt-10">
                    <div class="flex items-center gap-6"><i data-lucide="mail" class="text-[#FFC000] w-6 h-6"></i><span class="text-xl"><?php echo $site['email']; ?></span></div>
                    <div class="flex items-center gap-6"><i data-lucide="map-pin" class="text-[#FFC000] w-6 h-6"></i><span class="text-xl"><?php echo $site['contact_address']; ?></span></div>
                    
                    <!-- Working Hours -->
                    <div class="bg-[#0B1221] p-8 rounded-[2rem] border border-gray-800 mt-8">
                        <h4 class="text-white text-xl font-bold mb-6 flex items-center gap-3">
                            <i data-lucide="clock" class="w-5 h-5 text-[#FFC000]"></i> Working Hours
                        </h4>
                        <?php
                        $days_map = [
                            'Monday' => $site['working_hours_mon'],
                            'Tuesday' => $site['working_hours_tue'],
                            'Wednesday' => $site['working_hours_wed'],
                            'Thursday' => $site['working_hours_thu'],
                            'Friday' => $site['working_hours_fri'],
                            'Saturday' => $site['working_hours_sat'],
                            'Sunday' => $site['working_hours_sun']
                        ];
                        foreach($days_map as $day => $time): ?>
                        <div class="flex justify-between py-2 border-b border-gray-800/50 last:border-0">
                            <span class="text-gray-400"><?php echo $day; ?></span>
                            <span class="text-white font-bold"><?php echo $time; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <form action="contact-handler.php" method="POST" class="bg-[#0B1221] p-10 rounded-3xl border border-gray-800 space-y-6 shadow-2xl hover:border-[#FFC000]/20 transition">
                <input type="text" name="name" required placeholder="Your Name" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
                <input type="email" name="email" required placeholder="Email Address" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
                <input type="tel" name="phone" placeholder="Phone Number" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
                <input type="text" name="subject" placeholder="Subject" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]">
                <textarea name="message" rows="4" required placeholder="Your Message" class="w-full bg-[#0A192F] border border-gray-700 p-4 rounded-xl outline-none focus:border-[#FFC000]"></textarea>
                <button type="submit" class="w-full bg-[#FFC000] text-[#0A192F] font-extrabold py-4 rounded-xl hover:bg-yellow-400 text-lg transition shadow-lg">Send Message</button>
            </form>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-[#040D1A] py-10 text-center border-t border-gray-900">
        <span class="text-2xl font-bold text-gray-300">PEARSON<span class="text-[#FFC000]">TRANSIT</span></span>
        <p class="text-gray-600 text-sm mt-4">&copy; <?php echo date('Y'); ?> Pearson Airport Transit. All rights reserved.</p>
    </footer>

    <!-- SUCCESS MODAL -->
    <?php if(isset($_GET['success'])): ?>
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 backdrop-blur-sm bg-black/60">
        <div class="bg-[#0A192F] border border-[#FFC000]/30 p-12 rounded-[2.5rem] max-w-lg w-full text-center shadow-2xl">
            <div class="w-20 h-20 bg-[#FFC000] rounded-full flex items-center justify-center mx-auto mb-8 animate-bounce">
                <i data-lucide="check" class="text-[#0A192F] w-10 h-10"></i>
            </div>
            <h2 class="text-4xl font-extrabold mb-4">Booking Received!</h2>
            <p class="text-gray-300 text-lg mb-10">We will contact you within 15-30 minutes.</p>
            <button onclick="window.location.href='index.php'" class="w-full bg-[#FFC000] text-[#0A192F] font-black py-4 rounded-2xl text-xl">Thank You!</button>
        </div>
    </div>
    <?php endif; ?>

    <?php if(isset($_GET['contact_success'])): ?>
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 backdrop-blur-sm bg-black/60">
        <div class="bg-[#0A192F] border border-green-500/30 p-12 rounded-[2.5rem] max-w-lg w-full text-center shadow-2xl">
            <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-8">
                <i data-lucide="mail" class="text-white w-10 h-10"></i>
            </div>
            <h2 class="text-4xl font-extrabold mb-4">Message Sent!</h2>
            <p class="text-gray-300 text-lg mb-10">Our team will get back to you soon.</p>
            <button onclick="window.location.href='index.php'" class="w-full bg-green-500 text-white font-black py-4 rounded-2xl text-xl">Great!</button>
        </div>
    </div>
    <?php endif; ?>

    <script>
        lucide.createIcons();

        // === 1. NAVBAR SCROLL + LOGO RESIZE ===
        const navbar = document.getElementById('navbar');
        const logo = document.getElementById('site-logo');
        const logoWrap = document.getElementById('logo-wrap');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('bg-[#0A192F]/95', 'backdrop-blur-md', 'border-gray-800', 'py-2', 'shadow-xl');
                navbar.classList.remove('py-4', 'border-transparent');
                logo.classList.remove('h-14', 'md:h-20');
                logo.classList.add('h-8', 'md:h-10');
            } else {
                navbar.classList.remove('bg-[#0A192F]/95', 'backdrop-blur-md', 'border-gray-800', 'py-2', 'shadow-xl');
                navbar.classList.add('py-4', 'border-transparent');
                logo.classList.add('h-14', 'md:h-20');
                logo.classList.remove('h-8', 'md:h-10');
            }
        });

        // === 2. TRIP TYPE TOGGLE ===
        function setTripType(type) {
            document.getElementById('input_trip_type').value = type;
            const tabA = document.getElementById('tab-arrival');
            const tabD = document.getElementById('tab-departure');
            const aptInput = document.getElementById('airport-input');
            const addrInput = document.getElementById('address-input');
            
            if(type === 'arrival') {
                tabA.className = 'flex-1 py-3 rounded-lg text-sm font-bold transition-all bg-[#FFC000] text-[#0A192F] shadow-lg';
                tabD.className = 'flex-1 py-3 rounded-lg text-sm font-bold text-gray-400 hover:text-white transition-all';
                aptInput.placeholder = "Pickup Airport";
                addrInput.placeholder = "Drop-off Address";
            } else {
                tabD.className = 'flex-1 py-3 rounded-lg text-sm font-bold transition-all bg-[#FFC000] text-[#0A192F] shadow-lg';
                tabA.className = 'flex-1 py-3 rounded-lg text-sm font-bold text-gray-400 hover:text-white transition-all';
                aptInput.placeholder = "Drop-off Airport";
                addrInput.placeholder = "Pickup Address";
            }
        }

        // === 3. AIRPORT SEARCH SUGGESTION ===
        const airports = <?php echo json_encode($airports); ?>;
        const aptInput = document.getElementById('airport-input');
        const suggs = document.getElementById('suggestions');

        aptInput.addEventListener('focus', () => {
            showSuggestions(aptInput.value);
        });

        aptInput.addEventListener('input', (e) => {
            showSuggestions(e.target.value);
        });

        aptInput.addEventListener('blur', () => {
            setTimeout(() => suggs.classList.add('hidden'), 200);
        });

        function showSuggestions(value) {
            suggs.innerHTML = '';
            const filtered = value.length > 0 
                ? airports.filter(a => a.toLowerCase().includes(value.toLowerCase()))
                : airports;

            if (filtered.length > 0) {
                suggs.classList.remove('hidden');
                filtered.forEach(apt => {
                    const div = document.createElement('div');
                    div.className = 'px-4 py-3 hover:bg-[#FFC000] hover:text-[#0A192F] cursor-pointer text-sm border-b border-gray-800 last:border-0 flex items-center justify-between';
                    div.innerHTML = `<span>${apt}</span><svg class="w-4 h-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;
                    
                    // Use mousedown instead of click to prevent blur event closing the list first
                    div.onmousedown = (e) => {
                        e.preventDefault();
                        aptInput.value = apt;
                        suggs.classList.add('hidden');
                    };
                    suggs.appendChild(div);
                });
            } else {
                suggs.classList.add('hidden');
            }
        }

        // === 4. FAQ ACCORDION ===
        function toggleFAQ(btn) {
            const answer = btn.nextElementSibling;
            const icon = btn.querySelector('.faq-icon');
            const isOpen = answer.style.maxHeight && answer.style.maxHeight !== '0px';
            
            // Close all
            document.querySelectorAll('.faq-answer').forEach(a => { a.style.maxHeight = '0px'; });
            document.querySelectorAll('.faq-icon').forEach(i => { i.style.transform = 'rotate(0deg)'; });
            
            if (!isOpen) {
                answer.style.maxHeight = answer.scrollHeight + 'px';
                icon.style.transform = 'rotate(180deg)';
            }
        }

        // === 5. HERO SLIDESHOW ===
        const slides = document.querySelectorAll('.hero-slide');
        let currentSlide = 0;
        if(slides.length > 1) {
            setInterval(() => {
                slides[currentSlide].classList.remove('opacity-70');
                slides[currentSlide].classList.add('opacity-0');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.remove('opacity-0');
                slides[currentSlide].classList.add('opacity-70');
            }, 5000);
        }
    </script>
</body>
</html>