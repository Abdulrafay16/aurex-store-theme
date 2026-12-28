<?php
/**
 * Demo catalogue data: categories, products, pages and menus.
 *
 * All names are fictional. Prices are demo prices in PKR. The importer
 * (inc/demo-import.php) reads this file; nothing here runs on its own.
 *
 * @package Aurex_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Demo product categories.
 *
 * @return array<string, array{name:string, description:string}>
 */
function aurex_store_demo_categories(): array {
	return array(
		'audio-headphones'     => array( 'name' => 'Audio & Headphones', 'description' => 'Headphones, earbuds and speakers for music, calls and everything in between.' ),
		'mobile-accessories'   => array( 'name' => 'Mobile Accessories', 'description' => 'Cases, stands and lighting that make your phone more useful.' ),
		'chargers-power'       => array( 'name' => 'Chargers & Power', 'description' => 'Fast chargers, power banks and cables to keep every device running.' ),
		'computer-accessories' => array( 'name' => 'Computer Accessories', 'description' => 'Mice, keyboards and hubs for a faster, tidier desk.' ),
		'wearable-technology'  => array( 'name' => 'Wearable Technology', 'description' => 'Smart watches, fitness bands and sports earphones.' ),
		'smart-home-lighting'  => array( 'name' => 'Smart Home & Lighting', 'description' => 'Smart bulbs, plugs and lamps that make the home easier to run.' ),
		'storage-accessories'  => array( 'name' => 'Storage & Accessories', 'description' => 'Portable SSDs, flash drives and memory cards.' ),
		'gaming-accessories'   => array( 'name' => 'Gaming Accessories', 'description' => 'Controllers, headsets and desk gear for long sessions.' ),
	);
}

/**
 * Demo products. "image" is the file stem in demo/images (aurex-STEM-1.jpg ...).
 *
 * @return array<int, array<string, mixed>>
 */
function aurex_store_demo_products(): array {
	return array(
		array( 'sku' => 'AUR-AH-101', 'name' => 'AUREX Studio ANC Headphones', 'image' => 'studio-anc-headphones', 'cat' => 'audio-headphones', 'regular' => 18999, 'sale' => 15999, 'stock' => 24, 'sales' => 96, 'featured' => true, 'tags' => array( 'Wireless', 'Noise cancelling', 'Bluetooth 5.3' ),
			'short' => 'Over-ear Bluetooth headphones with active noise cancelling and up to 40 hours of playback.',
			'features' => array( 'Hybrid active noise cancelling with transparency mode', '40-hour battery life, fast charge gives 5 hours in 10 minutes', 'Bluetooth 5.3 with multipoint connection to two devices', 'Soft memory-foam ear cushions and a foldable frame' ),
			'specs' => array( 'Driver' => '40 mm dynamic', 'Connectivity' => 'Bluetooth 5.3, 3.5 mm cable', 'Battery' => 'Up to 40 hours', 'Charging' => 'USB-C', 'Weight' => '260 g' ), 'weight' => '0.26' ),
		array( 'sku' => 'AUR-AH-102', 'name' => 'AUREX Air Buds Pro', 'image' => 'air-buds-pro', 'cat' => 'audio-headphones', 'regular' => 9499, 'sale' => 0, 'stock' => 40, 'sales' => 120, 'featured' => true, 'tags' => array( 'Wireless', 'Earbuds', 'Bluetooth 5.3' ),
			'short' => 'True wireless earbuds with a compact charging case and clear call quality.',
			'features' => array( 'Six hours of playback, 24 hours with the case', 'Dual microphones with noise reduction for calls', 'IPX4 sweat and splash resistance', 'Touch controls and low-latency game mode' ),
			'specs' => array( 'Driver' => '10 mm dynamic', 'Connectivity' => 'Bluetooth 5.3', 'Battery' => '6 h earbuds, 24 h with case', 'Water resistance' => 'IPX4', 'Charging' => 'USB-C' ), 'weight' => '0.05' ),
		array( 'sku' => 'AUR-AH-103', 'name' => 'AUREX Pulse Bluetooth Speaker', 'image' => 'pulse-bluetooth-speaker', 'cat' => 'audio-headphones', 'regular' => 12499, 'sale' => 10499, 'stock' => 18, 'sales' => 64, 'featured' => false, 'tags' => array( 'Wireless', 'Speaker', 'Portable' ),
			'short' => 'A portable 360-degree speaker with deep bass and 12 hours of playback.',
			'features' => array( '360-degree sound from a compact cylinder design', '12-hour battery with USB-C charging', 'IPX5 water resistance for the patio or the beach', 'Pair two speakers for stereo sound' ),
			'specs' => array( 'Output' => '20 W', 'Connectivity' => 'Bluetooth 5.2, AUX', 'Battery' => 'Up to 12 hours', 'Water resistance' => 'IPX5', 'Weight' => '640 g' ), 'weight' => '0.64' ),

		array( 'sku' => 'AUR-MA-201', 'name' => 'AUREX Shield Magnetic Phone Case', 'image' => 'shield-magnetic-phone-case', 'cat' => 'mobile-accessories', 'regular' => 2499, 'sale' => 1999, 'stock' => 60, 'sales' => 140, 'featured' => false, 'tags' => array( 'Case', 'Magnetic', 'Protection' ),
			'short' => 'A slim, shock-absorbing case with a built-in magnet ring for wireless chargers and mounts.',
			'features' => array( 'Raised edges protect the screen and camera', 'Built-in magnet ring for magnetic chargers and mounts', 'Soft-touch finish that resists fingerprints', 'Available in two colours' ),
			'specs' => array( 'Material' => 'TPU and polycarbonate', 'Drop protection' => '2 m tested', 'Wireless charging' => 'Compatible' ), 'weight' => '0.04', 'variable' => array( 'attribute' => 'Colour', 'options' => array( 'Midnight Navy', 'Silver Blue' ) ) ),
		array( 'sku' => 'AUR-MA-202', 'name' => 'AUREX Flex Desk Phone Stand', 'image' => 'flex-desk-phone-stand', 'cat' => 'mobile-accessories', 'regular' => 2999, 'sale' => 0, 'stock' => 35, 'sales' => 38, 'featured' => false, 'tags' => array( 'Stand', 'Desk', 'Aluminium' ),
			'short' => 'An adjustable aluminium stand for phones and small tablets.',
			'features' => array( 'Adjustable viewing angle', 'Non-slip silicone pads protect your device', 'Cable pass-through for charging', 'Folds flat for travel' ),
			'specs' => array( 'Material' => 'Aluminium alloy', 'Fits' => 'Phones and tablets up to 10 inches', 'Weight' => '210 g' ), 'weight' => '0.21' ),
		array( 'sku' => 'AUR-MA-203', 'name' => 'AUREX Halo Ring Light with Tripod', 'image' => 'halo-ring-light-tripod', 'cat' => 'mobile-accessories', 'regular' => 4999, 'sale' => 3999, 'stock' => 22, 'sales' => 52, 'featured' => false, 'tags' => array( 'Lighting', 'Tripod', 'Content creation' ),
			'short' => 'A dimmable LED ring light with a tripod stand and phone holder for video calls and content.',
			'features' => array( 'Three colour temperatures with ten brightness levels', 'Extendable tripod stand', 'Rotating phone holder', 'USB powered' ),
			'specs' => array( 'Ring size' => '10 inch', 'Stand height' => 'Up to 160 cm', 'Power' => 'USB 5 V' ), 'weight' => '0.9' ),

		array( 'sku' => 'AUR-CP-301', 'name' => 'AUREX Volt 20000mAh Power Bank', 'image' => 'volt-20000-power-bank', 'cat' => 'chargers-power', 'regular' => 6499, 'sale' => 5499, 'stock' => 30, 'sales' => 110, 'featured' => true, 'tags' => array( 'Power bank', 'Fast charging', 'USB-C' ),
			'short' => 'A 20000 mAh power bank with 22.5 W fast charging and a digital battery display.',
			'features' => array( '20000 mAh capacity charges most phones four times', '22.5 W fast charging through USB-C and USB-A', 'Digital display shows the exact charge level', 'Charges up to three devices at once' ),
			'specs' => array( 'Capacity' => '20000 mAh', 'Output' => '22.5 W max', 'Input' => 'USB-C 18 W', 'Ports' => '1x USB-C, 2x USB-A', 'Weight' => '420 g' ), 'weight' => '0.42' ),
		array( 'sku' => 'AUR-CP-302', 'name' => 'AUREX GaN 65W Fast Charger', 'image' => 'gan-65w-fast-charger', 'cat' => 'chargers-power', 'regular' => 5499, 'sale' => 0, 'stock' => 45, 'sales' => 88, 'featured' => false, 'tags' => array( 'Charger', 'GaN', 'Fast charging' ),
			'short' => 'A compact GaN wall charger that powers a laptop and a phone at the same time.',
			'features' => array( '65 W total output from one small adapter', 'Two USB-C ports, intelligent power sharing', 'Overheat, overcurrent and short-circuit protection', 'Folding plug for travel' ),
			'specs' => array( 'Output' => '65 W max', 'Ports' => '2x USB-C', 'Technology' => 'GaN', 'Weight' => '120 g' ), 'weight' => '0.12' ),
		array( 'sku' => 'AUR-CP-303', 'name' => 'AUREX Braid USB-C Cable 2m', 'image' => 'braid-usb-c-cable', 'cat' => 'chargers-power', 'regular' => 1499, 'sale' => 1199, 'stock' => 120, 'sales' => 175, 'featured' => false, 'tags' => array( 'Cable', 'USB-C', 'Braided' ),
			'short' => 'A durable braided USB-C cable rated for 100 W charging and fast data transfer.',
			'features' => array( '100 W charging for laptops, tablets and phones', 'Nylon braid tested for 20,000 bends', 'Reinforced connectors', 'Hook-and-loop strap included' ),
			'specs' => array( 'Length' => '2 m', 'Power' => 'Up to 100 W', 'Data speed' => 'USB 2.0 (480 Mbps)' ), 'weight' => '0.06' ),

		array( 'sku' => 'AUR-CA-401', 'name' => 'AUREX Glide Wireless Mouse', 'image' => 'glide-wireless-mouse', 'cat' => 'computer-accessories', 'regular' => 2999, 'sale' => 2499, 'stock' => 55, 'sales' => 77, 'featured' => false, 'tags' => array( 'Mouse', 'Wireless', 'Silent' ),
			'short' => 'A quiet, comfortable wireless mouse with adjustable DPI and a year of battery life.',
			'features' => array( 'Silent-click buttons, ideal for shared spaces', 'Adjustable 800 / 1200 / 1600 DPI', 'Up to 12 months on a single AA battery', '2.4 GHz receiver and Bluetooth in one mouse' ),
			'specs' => array( 'Sensor' => 'Optical, 1600 DPI max', 'Connectivity' => '2.4 GHz and Bluetooth 5.0', 'Battery' => '1x AA, up to 12 months', 'Weight' => '85 g' ), 'weight' => '0.09' ),
		array( 'sku' => 'AUR-CA-402', 'name' => 'AUREX Tactile 75% Mechanical Keyboard', 'image' => 'tactile-75-keyboard', 'cat' => 'computer-accessories', 'regular' => 11999, 'sale' => 9999, 'stock' => 16, 'sales' => 59, 'featured' => true, 'tags' => array( 'Keyboard', 'Mechanical', 'Wireless' ),
			'short' => 'A compact wireless mechanical keyboard with hot-swappable switches.',
			'features' => array( 'Hot-swappable tactile switches', 'Bluetooth, 2.4 GHz and wired USB-C modes', 'Backlighting with eight effects', 'Compact 75% layout keeps the arrow keys' ),
			'specs' => array( 'Layout' => '75%, 84 keys', 'Switches' => 'Tactile, hot-swappable', 'Battery' => '4000 mAh', 'Connectivity' => 'Bluetooth, 2.4 GHz, USB-C' ), 'weight' => '0.82' ),
		array( 'sku' => 'AUR-CA-403', 'name' => 'AUREX Nexus 7-in-1 USB-C Hub', 'image' => 'nexus-7in1-usb-c-hub', 'cat' => 'computer-accessories', 'regular' => 6999, 'sale' => 0, 'stock' => 28, 'sales' => 41, 'featured' => false, 'tags' => array( 'Hub', 'USB-C', 'HDMI' ),
			'short' => 'Seven ports in one slim aluminium hub for laptops with USB-C.',
			'features' => array( '4K HDMI output at 30 Hz', '100 W USB-C power pass-through', 'Two USB 3.0 ports, SD and microSD readers', 'Slim aluminium body' ),
			'specs' => array( 'Ports' => 'HDMI, 2x USB 3.0, USB-C PD, SD, microSD, USB-C data', 'Video' => '4K at 30 Hz', 'Material' => 'Aluminium alloy' ), 'weight' => '0.09' ),

		array( 'sku' => 'AUR-WT-501', 'name' => 'AUREX Chrono Smartwatch', 'image' => 'chrono-smartwatch', 'cat' => 'wearable-technology', 'regular' => 15999, 'sale' => 12999, 'stock' => 20, 'sales' => 83, 'featured' => true, 'tags' => array( 'Smartwatch', 'Health', 'Bluetooth calling' ),
			'short' => 'A round AMOLED smartwatch with Bluetooth calling, health tracking and a week of battery life.',
			'features' => array( '1.4 inch AMOLED display', 'Heart rate, SpO2 and sleep tracking', 'Bluetooth calling from your wrist', 'Up to 7 days of battery life' ),
			'specs' => array( 'Display' => '1.4 inch AMOLED', 'Battery' => 'Up to 7 days', 'Water resistance' => '5 ATM', 'Compatibility' => 'Android and iOS' ), 'weight' => '0.05', 'variable' => array( 'attribute' => 'Strap colour', 'options' => array( 'Charcoal', 'Silver' ) ) ),
		array( 'sku' => 'AUR-WT-502', 'name' => 'AUREX Fit Band 2', 'image' => 'fit-band-2', 'cat' => 'wearable-technology', 'regular' => 5999, 'sale' => 4999, 'stock' => 50, 'sales' => 105, 'featured' => false, 'tags' => array( 'Fitness', 'Tracker', 'Health' ),
			'short' => 'A slim fitness band with a bright colour screen and 14 days of battery.',
			'features' => array( 'Step, heart rate and sleep tracking', '20 sport modes', 'Up to 14 days on one charge', 'Swim-proof at 5 ATM' ),
			'specs' => array( 'Display' => '1.47 inch colour', 'Battery' => 'Up to 14 days', 'Water resistance' => '5 ATM' ), 'weight' => '0.03' ),
		array( 'sku' => 'AUR-WT-503', 'name' => 'AUREX Sprint Neckband Earphones', 'image' => 'sprint-neckband-earphones', 'cat' => 'wearable-technology', 'regular' => 3499, 'sale' => 0, 'stock' => 42, 'sales' => 72, 'featured' => false, 'tags' => array( 'Neckband', 'Sports', 'Wireless' ),
			'short' => 'Sweat-resistant neckband earphones with magnetic buds and 20 hours of playback.',
			'features' => array( 'Magnetic earbuds snap together when not in use', '20 hours of playback', 'IPX5 sweat resistance', 'Vibration alert for calls' ),
			'specs' => array( 'Connectivity' => 'Bluetooth 5.2', 'Battery' => 'Up to 20 hours', 'Water resistance' => 'IPX5' ), 'weight' => '0.03' ),

		array( 'sku' => 'AUR-SH-601', 'name' => 'AUREX Lumen Smart LED Bulb', 'image' => 'lumen-smart-led-bulb', 'cat' => 'smart-home-lighting', 'regular' => 1799, 'sale' => 1499, 'stock' => 80, 'sales' => 93, 'featured' => false, 'tags' => array( 'Smart bulb', 'Wi-Fi', 'RGB' ),
			'short' => 'A Wi-Fi smart bulb with 16 million colours and scheduling from the app.',
			'features' => array( '16 million colours and tunable whites', 'Schedules and scenes from the app', 'Works with popular voice assistants', 'E27 fitting, 9 W' ),
			'specs' => array( 'Power' => '9 W', 'Brightness' => '806 lumens', 'Fitting' => 'E27', 'Connectivity' => 'Wi-Fi 2.4 GHz' ), 'weight' => '0.08' ),
		array( 'sku' => 'AUR-SH-602', 'name' => 'AUREX Link Smart Wi-Fi Plug', 'image' => 'link-smart-wifi-plug', 'cat' => 'smart-home-lighting', 'regular' => 1999, 'sale' => 0, 'stock' => 70, 'sales' => 67, 'featured' => false, 'tags' => array( 'Smart plug', 'Wi-Fi', 'Energy' ),
			'short' => 'Turn any appliance into a smart one with timers, schedules and remote control.',
			'features' => array( 'Control from anywhere with the app', 'Timers and schedules', 'Overload protection', '10 A rating' ),
			'specs' => array( 'Rating' => '10 A', 'Connectivity' => 'Wi-Fi 2.4 GHz', 'Protection' => 'Overload and surge' ), 'weight' => '0.07' ),
		array( 'sku' => 'AUR-SH-603', 'name' => 'AUREX Arc LED Desk Lamp', 'image' => 'arc-led-desk-lamp', 'cat' => 'smart-home-lighting', 'regular' => 5499, 'sale' => 4499, 'stock' => 26, 'sales' => 34, 'featured' => false, 'tags' => array( 'Lamp', 'Desk', 'Dimmable' ),
			'short' => 'A flexible LED desk lamp with touch dimming and three colour modes.',
			'features' => array( 'Five brightness levels with touch control', 'Warm, neutral and cool light', 'Flexible arm and weighted base', 'Eye-care flicker-free LED' ),
			'specs' => array( 'Power' => '10 W', 'Colour modes' => '3000 K / 4500 K / 6000 K', 'Input' => 'USB-C' ), 'weight' => '0.75' ),

		array( 'sku' => 'AUR-ST-701', 'name' => 'AUREX Vault Portable SSD 1TB', 'image' => 'vault-portable-ssd-1tb', 'cat' => 'storage-accessories', 'regular' => 18999, 'sale' => 16999, 'stock' => 15, 'sales' => 48, 'featured' => true, 'tags' => array( 'SSD', 'Storage', 'USB-C' ),
			'short' => 'A pocket-sized 1 TB portable SSD with read speeds up to 1000 MB/s.',
			'features' => array( 'Up to 1000 MB/s read speed', 'Shock-resistant aluminium body', 'USB-C with USB-A adapter included', 'Works with laptops, tablets and consoles' ),
			'specs' => array( 'Capacity' => '1 TB', 'Interface' => 'USB 3.2 Gen 2', 'Read speed' => 'Up to 1000 MB/s', 'Weight' => '55 g' ), 'weight' => '0.06' ),
		array( 'sku' => 'AUR-ST-702', 'name' => 'AUREX Swift USB 3.2 Flash Drive 128GB', 'image' => 'swift-usb-flash-128gb', 'cat' => 'storage-accessories', 'regular' => 2499, 'sale' => 0, 'stock' => 90, 'sales' => 58, 'featured' => false, 'tags' => array( 'Flash drive', 'USB 3.2', 'Storage' ),
			'short' => 'A compact 128 GB USB 3.2 flash drive with a retractable connector.',
			'features' => array( 'Read speeds up to 150 MB/s', 'Retractable connector, no cap to lose', 'Plug and play on Windows, macOS and Linux' ),
			'specs' => array( 'Capacity' => '128 GB', 'Interface' => 'USB 3.2 Gen 1', 'Read speed' => 'Up to 150 MB/s' ), 'weight' => '0.02' ),
		array( 'sku' => 'AUR-ST-703', 'name' => 'AUREX microSD Card 256GB', 'image' => 'micro-sd-256gb-card', 'cat' => 'storage-accessories', 'regular' => 3999, 'sale' => 3299, 'stock' => 65, 'sales' => 81, 'featured' => false, 'tags' => array( 'microSD', 'Memory card', 'A2' ),
			'short' => 'A 256 GB A2 microSD card for phones, action cameras and handheld consoles.',
			'features' => array( 'A2 / U3 / V30 for apps and 4K video', 'Read speeds up to 160 MB/s', 'Water, shock and temperature resistant', 'SD adapter included' ),
			'specs' => array( 'Capacity' => '256 GB', 'Speed class' => 'A2, U3, V30', 'Read speed' => 'Up to 160 MB/s' ), 'weight' => '0.01' ),

		array( 'sku' => 'AUR-GA-801', 'name' => 'AUREX Strike Wireless Gamepad', 'image' => 'strike-wireless-gamepad', 'cat' => 'gaming-accessories', 'regular' => 6499, 'sale' => 5499, 'stock' => 32, 'sales' => 70, 'featured' => false, 'tags' => array( 'Gamepad', 'Wireless', 'PC' ),
			'short' => 'A wireless controller for PC, Android and handheld consoles with dual vibration.',
			'features' => array( 'Bluetooth and 2.4 GHz connection', 'Dual vibration motors', 'Up to 20 hours of battery', 'Textured grips for long sessions' ),
			'specs' => array( 'Connectivity' => 'Bluetooth 5.0, 2.4 GHz, USB-C', 'Battery' => '800 mAh, up to 20 hours', 'Compatibility' => 'PC, Android, iOS' ), 'weight' => '0.24' ),
		array( 'sku' => 'AUR-GA-802', 'name' => 'AUREX Tempo XL Gaming Mouse Pad', 'image' => 'tempo-xl-gaming-mouse-pad', 'cat' => 'gaming-accessories', 'regular' => 2499, 'sale' => 1999, 'stock' => 48, 'sales' => 44, 'featured' => false, 'tags' => array( 'Mouse pad', 'Desk mat', 'XL' ),
			'short' => 'An extra-large desk mat with a smooth control surface and stitched edges.',
			'features' => array( '900 x 400 mm covers keyboard and mouse', 'Smooth cloth surface for precise tracking', 'Stitched edges will not fray', 'Non-slip rubber base' ),
			'specs' => array( 'Size' => '900 x 400 x 3 mm', 'Surface' => 'Micro-woven cloth', 'Base' => 'Natural rubber' ), 'weight' => '0.4' ),
		array( 'sku' => 'AUR-GA-803', 'name' => 'AUREX Phantom Gaming Headset', 'image' => 'phantom-gaming-headset', 'cat' => 'gaming-accessories', 'regular' => 8999, 'sale' => 7499, 'stock' => 21, 'sales' => 61, 'featured' => false, 'tags' => array( 'Headset', 'Gaming', 'Microphone' ),
			'short' => 'A comfortable gaming headset with a detachable noise-cancelling microphone.',
			'features' => array( '50 mm drivers with strong bass', 'Detachable noise-cancelling microphone', 'Memory-foam ear cushions', '3.5 mm and USB connections' ),
			'specs' => array( 'Driver' => '50 mm', 'Connectivity' => '3.5 mm, USB', 'Microphone' => 'Detachable, noise cancelling' ), 'weight' => '0.32' ),
	);
}

/**
 * Pages created by the importer.
 *
 * @return array<string, array<string, mixed>>
 */
function aurex_store_demo_pages(): array {
	return array(
		'about-us'     => array( 'title' => 'About Us', 'template' => 'page-templates/about.php', 'content' => "AUREX is a demonstration electronics brand built to show what a complete WordPress and WooCommerce store can look like.\n\nThe products, prices and policies on this site are sample content created for a portfolio project. Nothing here is a real offer, and no real payments are taken." ),
		'contact-us'   => array( 'title' => 'Contact Us', 'template' => 'page-templates/contact.php', 'content' => '' ),
		'help-center'  => array( 'title' => 'Help Center', 'template' => 'page-templates/help-center.php', 'content' => '' ),
		'track-order'  => array( 'title' => 'Track Order', 'template' => 'page-templates/track-order.php', 'content' => '' ),
		'wishlist'     => array( 'title' => 'Wishlist', 'template' => 'page-templates/wishlist.php', 'content' => '' ),
	);
}
