<?php
/**
 * mithraads.com - Full Marketplace All-Category Classifieds Seeder
 * Seeds realistic classified listings across Cars, Bikes, Mobiles, Electronics, Furniture,
 * Commercial Vehicles, Jobs, Fashion, Books/Sports, Pets, and Services.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/config.php';

$pdo = getDbConnection();

$marketplaceAds = [
    [
        'id' => 'olx_car_swift_01',
        'title' => 'Maruti Suzuki Swift VXi 2021 - Well Maintained Single Owner',
        'description' => '2021 Maruti Suzuki Swift VXi Petrol, 38,000 km driven with full showroom service record. Dual airbags, ABS, alloy wheels, chilled AC, clean interior, TN76 registration.',
        'price' => 545000,
        'location' => 'Tenkasi New Bus Stand',
        'city' => 'Tenkasi',
        'propertyType' => 'Cars',
        'rentalSubType' => 'Maruti Suzuki',
        'landmark' => '2021 - 38,000 km • Petrol',
        'furnishingStatus' => 'Excellent Condition',
        'approvalType' => '1st Owner • TN76',
        'landFeatures' => ['Brand: Maruti Suzuki', 'Model Year: 2021', 'KM Driven: 38,000 km', 'Fuel: Petrol', 'Transmission: Manual', 'Owners: 1st Owner'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Karthik Raja',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_car'],
        'imageUrls' => ['/assets/images/cat_car.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => true,
        'isPremium' => false,
        'views' => 284,
        'enquiries' => 19,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-2 hours'))
    ],
    [
        'id' => 'olx_car_creta_02',
        'title' => 'Hyundai Creta SX Diesel 2020 - Sunroof Top Variant',
        'description' => '2020 Hyundai Creta SX 1.5 CRDi Diesel with panoramic sunroof, touchscreen navigation, cruise control, 52,000 km genuine odometer, comprehensive insurance active.',
        'price' => 1085000,
        'location' => 'Palayamkottai, Tirunelveli',
        'city' => 'Tirunelveli',
        'propertyType' => 'Cars',
        'rentalSubType' => 'Hyundai',
        'landmark' => '2020 - 52,000 km • Diesel',
        'furnishingStatus' => 'Mint Condition',
        'approvalType' => '1st Owner • Sunroof',
        'landFeatures' => ['Brand: Hyundai', 'Model Year: 2020', 'KM Driven: 52,000 km', 'Fuel: Diesel', 'Transmission: Manual', 'Owners: 1st Owner'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Arun Prasad',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_car'],
        'imageUrls' => ['/assets/images/cat_car.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => false,
        'isPremium' => false,
        'views' => 196,
        'enquiries' => 14,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-1 day'))
    ],
    [
        'id' => 'olx_mobile_iphone14_01',
        'title' => 'Apple iPhone 14 Pro 256GB Space Black - 92% Battery Health',
        'description' => 'Apple iPhone 14 Pro 256GB Space Black with original box, USB-C cable, and GST bill. 92% battery health, zero scratches, Face ID and True Tone working 100%.',
        'price' => 64500,
        'location' => 'Courtallam Junction, Tenkasi',
        'city' => 'Tenkasi',
        'propertyType' => 'Mobiles',
        'rentalSubType' => 'Mobile Phones',
        'landmark' => 'Apple • 256 GB • With Box & Bill',
        'furnishingStatus' => 'Like New',
        'approvalType' => 'Bill & Box Available',
        'landFeatures' => ['Brand: Apple iPhone', 'Storage: 256 GB', 'Battery Health: 92%', 'Condition: Like New', 'Accessories: Original Box & Bill'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Dinesh Kumar',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_mobile'],
        'imageUrls' => ['/assets/images/cat_mobile.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => true,
        'isPremium' => false,
        'views' => 318,
        'enquiries' => 27,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-3 hours'))
    ],
    [
        'id' => 'olx_mobile_s23_02',
        'title' => 'Samsung Galaxy S23 Ultra 5G (12GB / 256GB) - Under Warranty',
        'description' => 'Samsung Galaxy S23 Ultra 5G Green, 12GB RAM 256GB Storage, S-Pen working flawlessly, tempered glass + Spigen cover included free.',
        'price' => 58000,
        'location' => 'Surandai Main Road',
        'city' => 'Surandai',
        'propertyType' => 'Mobiles',
        'rentalSubType' => 'Mobile Phones',
        'landmark' => 'Samsung • 12GB RAM • 256GB',
        'furnishingStatus' => 'Like New',
        'approvalType' => '5G Unlocked',
        'landFeatures' => ['Brand: Samsung', 'RAM: 12 GB', 'Storage: 256 GB', 'Condition: Like New', 'Condition Note: With S-Pen & Cover'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Praveen',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_mobile'],
        'imageUrls' => ['/assets/images/cat_mobile.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => false,
        'isPremium' => false,
        'views' => 145,
        'enquiries' => 11,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-1 day'))
    ],
    [
        'id' => 'olx_bike_re350_01',
        'title' => 'Royal Enfield Classic 350 Stealth Black 2022 - Dual ABS',
        'description' => '2022 Royal Enfield Classic 350 BS6 Dual Channel ABS, 14,500 km driven, alloy wheels, leg guard, touring seat installed. Zero accidents, smooth engine.',
        'price' => 168000,
        'location' => 'Shenkottai Border Road',
        'city' => 'Shenkottai',
        'propertyType' => 'Bikes',
        'rentalSubType' => 'Motorcycles',
        'landmark' => '2022 - 14,500 km • Royal Enfield',
        'furnishingStatus' => 'Excellent Condition',
        'approvalType' => '1st Owner • Dual ABS',
        'landFeatures' => ['Brand: Royal Enfield', 'Model Year: 2022', 'KM Driven: 14,500 km', 'Type: Motorcycles', 'ABS: Dual Channel ABS'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Senthil Kumar',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_bike'],
        'imageUrls' => ['/assets/images/cat_bike.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => true,
        'isPremium' => false,
        'views' => 235,
        'enquiries' => 22,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-4 hours'))
    ],
    [
        'id' => 'olx_elec_mac_tv_01',
        'title' => 'Apple MacBook Air M2 (16GB/256GB) + 43" 4K Smart TV Combo / Single',
        'description' => 'Mint condition Apple MacBook Air M2 Silver (16GB RAM, 256GB SSD, 96% battery) available for ₹62,000 and Sony/LG 43" 4K Smart LED TV available separately. Call for combo price.',
        'price' => 62000,
        'location' => 'Sankarankovil Bazaar',
        'city' => 'Sankarankovil',
        'propertyType' => 'Electronics',
        'rentalSubType' => 'Computers & Laptops',
        'landmark' => 'M2 Chip • 16GB RAM • Apple Care',
        'furnishingStatus' => 'Like New',
        'approvalType' => 'Original Charger & Bill',
        'landFeatures' => ['Category: Laptops & TV', 'Processor: Apple M2', 'Memory: 16GB / 256GB SSD', 'Condition: Barely Used'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Vignesh',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_electronics'],
        'imageUrls' => ['/assets/images/cat_electronics.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => true,
        'isPremium' => false,
        'views' => 178,
        'enquiries' => 15,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-5 hours'))
    ],
    [
        'id' => 'olx_furn_sofa_01',
        'title' => 'Pure Teak Wood 5-Seater L-Shape Sofa Set with Center Table',
        'description' => 'Brand-new look solid Burma teak wood 5-seater L-shape sofa with washable beige linen cushions and matching solid teak coffee table. Moving out sale.',
        'price' => 28500,
        'location' => 'Pavoorchatram, Tenkasi',
        'city' => 'Tenkasi',
        'propertyType' => 'Furniture',
        'rentalSubType' => 'Sofa & Dining',
        'landmark' => 'Solid Teak • 5-Seater + Table',
        'furnishingStatus' => 'Like New',
        'approvalType' => 'Home Pickup Ready',
        'landFeatures' => ['Material: Pure Teak Wood', 'Seating: 5 Seater L-Shape', 'Includes: Center Teak Table', 'Condition: 8 Months Old'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Lakshmi Narayanan',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_furniture'],
        'imageUrls' => ['/assets/images/cat_furniture.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => false,
        'isPremium' => false,
        'views' => 132,
        'enquiries' => 9,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
    [
        'id' => 'olx_comm_pickup_01',
        'title' => 'Tata Ace Gold Diesel 2021 Goods Carrier - Ready for Business',
        'description' => '2021 Tata Ace Gold BS6 mini truck with clean cargo deck, FC & insurance current, new tyres, zero mechanical work required. Immediate name transfer.',
        'price' => 385000,
        'location' => 'Kadayanallur Highway',
        'city' => 'Kadayanallur',
        'propertyType' => 'Commercial Vehicles',
        'rentalSubType' => 'Commercial & Other Vehicles',
        'landmark' => '2021 - 44,000 km • Diesel',
        'furnishingStatus' => 'Running Condition',
        'approvalType' => 'FC & Insurance Valid',
        'landFeatures' => ['Vehicle: Tata Ace Gold', 'Year: 2021', 'Fuel: Diesel', 'Permits: All TN Permit + Active FC'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Mani Transport',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_commercial'],
        'imageUrls' => ['/assets/images/cat_commercial.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => false,
        'isPremium' => false,
        'views' => 112,
        'enquiries' => 8,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
    [
        'id' => 'olx_job_office_01',
        'title' => 'Wanted: Office Executive / Telecaller & Sales Coordinator (Tenkasi)',
        'description' => 'Immediate opening for male/female candidates with basic computer/Excel knowledge & Tamil + English communication in Tenkasi town office. Day shift 9:30 AM – 6:00 PM + incentives.',
        'price' => 18000,
        'location' => 'Tenkasi Town Center',
        'city' => 'Tenkasi',
        'propertyType' => 'Jobs',
        'rentalSubType' => 'Data Entry & Back Office',
        'landmark' => 'Full Time • ₹15,000 - ₹18,000/mo',
        'furnishingStatus' => 'Full-Time Day Shift',
        'approvalType' => 'Direct Company Hiring',
        'landFeatures' => ['Salary: ₹15,000 - ₹18,000 / Monthly', 'Job Type: Full-Time', 'Shift: Day Shift', 'Experience: 0-2 Years'],
        'posterType' => 'Employer',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Mithra Business Solutions',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_jobs'],
        'imageUrls' => ['/assets/images/cat_jobs.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => false,
        'isPremium' => false,
        'views' => 264,
        'enquiries' => 31,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-1 day'))
    ],
    [
        'id' => 'olx_fashion_combo_01',
        'title' => 'Seiko/Timex Chronograph Watch + White Leather Sneakers (UK 9)',
        'description' => 'Brand new stainless steel navy dial wristwatch with box and barely worn UK 9 minimalist white leather sneakers. Selling as pair or individual.',
        'price' => 4500,
        'location' => 'Tirunelveli Junction',
        'city' => 'Tirunelveli',
        'propertyType' => 'Fashion',
        'rentalSubType' => 'Watches & Footwear',
        'landmark' => 'Men • UK 9 + Stainless Steel Watch',
        'furnishingStatus' => 'Brand New',
        'approvalType' => 'Original Box Pack',
        'landFeatures' => ['Category: Men Fashion', 'Watch: Stainless Steel Navy Dial', 'Shoes: Size UK 9 White Leather', 'Condition: Unused'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Ajay',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_fashion'],
        'imageUrls' => ['/assets/images/cat_fashion.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => false,
        'isPremium' => false,
        'views' => 88,
        'enquiries' => 6,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-3 days'))
    ],
    [
        'id' => 'olx_hobby_guitar_01',
        'title' => 'Yamaha Acoustic Guitar + 20kg Chrome Dumbbell Gym Set + Books',
        'description' => 'Warm-toned dreadnought acoustic guitar in perfect tuning along with adjustable 20kg chrome dumbbell rods and competitive exam prep books.',
        'price' => 6800,
        'location' => 'Courtallam Road, Tenkasi',
        'city' => 'Tenkasi',
        'propertyType' => 'Books & Sports',
        'rentalSubType' => 'Musical Instruments',
        'landmark' => 'Guitar + 20kg Dumbbells • Like New',
        'furnishingStatus' => 'Like New',
        'approvalType' => 'Free Padded Bag Included',
        'landFeatures' => ['Type: Musical & Fitness', 'Guitar: Acoustic 6-String', 'Weights: 20kg Adjustable Dumbbells', 'Condition: Excellent'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Harish',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_hobbies'],
        'imageUrls' => ['/assets/images/cat_hobbies.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => false,
        'isPremium' => false,
        'views' => 94,
        'enquiries' => 7,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-3 days'))
    ],
    [
        'id' => 'olx_pet_golden_01',
        'title' => 'Healthy Golden Retriever Puppy (60 Days, Dewormed & Vaccinated)',
        'description' => 'Active, friendly heavy-bone Golden Retriever puppy (60 days old) with first vaccination card and deworming done. Home raised, loving temperament.',
        'price' => 14500,
        'location' => 'Alangulam, Tenkasi',
        'city' => 'Tenkasi',
        'propertyType' => 'Pets',
        'rentalSubType' => 'Dogs',
        'landmark' => '60 Days Old • Vaccinated',
        'furnishingStatus' => 'Healthy & Active',
        'approvalType' => 'Vet Card Available',
        'landFeatures' => ['Breed: Golden Retriever', 'Age: 60 Days', 'Health: 1st Vaccine + Dewormed', 'Nature: Friendly Home Raised'],
        'posterType' => 'Direct Owner',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'Rajesh',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_pets'],
        'imageUrls' => ['/assets/images/cat_pets.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => false,
        'isPremium' => false,
        'views' => 210,
        'enquiries' => 18,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
    [
        'id' => 'olx_service_ac_01',
        'title' => 'Split AC Installation, Gas Refill, Electrician & Home Appliance Service',
        'description' => 'Fast doorstep AC foam-wash service, R32/R410 gas refill, fridge/washing machine repair & home wiring by experienced certified technicians across Tenkasi & Tirunelveli.',
        'price' => 499,
        'location' => 'Tenkasi & Tirunelveli',
        'city' => 'Tenkasi',
        'propertyType' => 'Services',
        'rentalSubType' => 'Electronics & Appliance Repair',
        'landmark' => 'Doorstep Service • Same Day Visit',
        'furnishingStatus' => '90-Day Service Warranty',
        'approvalType' => 'Verified Technician',
        'landFeatures' => ['Service: AC, Fridge, Electrical', 'Visit Fee: ₹499 Inspection/Clean', 'Coverage: Tenkasi, Surandai, Courtallam', 'Availability: 7 Days (8AM–8PM)'],
        'posterType' => 'Service Provider',
        'contactPhone' => '+91 99421 01990',
        'sellerName' => 'CoolTech Services',
        'sellerPhone' => '+91 99421 01990',
        'imageKeys' => ['olx_services'],
        'imageUrls' => ['/assets/images/cat_services.jpg'],
        'status' => 'active',
        'isVerified' => true,
        'isFeatured' => false,
        'isPremium' => false,
        'views' => 162,
        'enquiries' => 24,
        'postedDate' => date('Y-m-d H:i:s', strtotime('-1 day'))
    ]
];

$savedToDb = 0;
$dbErrors = [];

function upsertMarketplaceListingToDb($p, $pdo) {
    $agent = $p['agent'] ?? [];
    $sql = "INSERT INTO `properties` 
        (`id`, `title`, `description`, `price`, `location`, `city`, `propertyType`, `areaSqFt`, `superBuiltUpSqFt`, `carpetAreaSqFt`, `bedrooms`, `bathrooms`, `furnishingStatus`, `facing`, `floor`, `maintenanceMonthly`, `landmark`, `posterType`, `landUnit`, `landUnitValue`, `landFeatures`, `approvalType`, `isBankLoanAvailable`, `isPriceNegotiable`, `waterSource`, `hasLift`, `hasTrees`, `treesDetails`, `hasIncome`, `incomeDetails`, `isLease`, `rentalSubType`, `advanceAmount`, `commercialAreaType`, `hasTable`, `hasFan`, `hasWaterSupply`, `hasShutter`, `powerPhase`, `contactPhone`, `sellerName`, `sellerPhone`, `imageKeys`, `imageUrls`, `amenities`, `agent_id`, `agent_name`, `agent_agencyName`, `agent_phone`, `agent_email`, `postedDate`, `status`, `isFavorite`, `isVerified`, `isFeatured`, `isUserPosted`, `isPremium`, `views`, `enquiries`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            `title`=VALUES(`title`), `description`=VALUES(`description`), `price`=VALUES(`price`),
            `location`=VALUES(`location`), `city`=VALUES(`city`), `propertyType`=VALUES(`propertyType`),
            `landmark`=VALUES(`landmark`), `rentalSubType`=VALUES(`rentalSubType`),
            `furnishingStatus`=VALUES(`furnishingStatus`), `approvalType`=VALUES(`approvalType`),
            `landFeatures`=VALUES(`landFeatures`), `imageUrls`=VALUES(`imageUrls`),
            `sellerName`=VALUES(`sellerName`), `agent_name`=VALUES(`agent_name`),
            `agent_agencyName`=VALUES(`agent_agencyName`),
            `contactPhone`=VALUES(`contactPhone`), `sellerPhone`=VALUES(`sellerPhone`),
            `agent_phone`=VALUES(`agent_phone`), `agent_email`=VALUES(`agent_email`),
            `status`=VALUES(`status`), `isVerified`=VALUES(`isVerified`),
            `isFeatured`=VALUES(`isFeatured`), `isPremium`=VALUES(`isPremium`), `postedDate`=VALUES(`postedDate`)";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $p['id'],
        $p['title'],
        $p['description'],
        $p['price'],
        $p['location'],
        $p['city'],
        $p['propertyType'],
        0,
        null,
        null,
        null,
        null,
        $p['furnishingStatus'] ?? '',
        '',
        '',
        null,
        $p['landmark'] ?? '',
        $p['posterType'] ?? 'Direct Owner',
        null,
        null,
        json_encode($p['landFeatures'] ?? [], JSON_UNESCAPED_UNICODE),
        $p['approvalType'] ?? '',
        0,
        1,
        '',
        0,
        0,
        '',
        0,
        '',
        0,
        $p['rentalSubType'] ?? '',
        null,
        '',
        0,
        0,
        0,
        0,
        '',
        $p['contactPhone'] ?? '+91 99421 01990',
        $p['sellerName'] ?? 'Direct Owner',
        $p['sellerPhone'] ?? '+91 99421 01990',
        json_encode($p['imageKeys'] ?? [], JSON_UNESCAPED_UNICODE),
        json_encode($p['imageUrls'] ?? [], JSON_UNESCAPED_UNICODE),
        json_encode($p['landFeatures'] ?? [], JSON_UNESCAPED_UNICODE),
        $agent['id'] ?? 'admin_agent',
        $p['sellerName'] ?? 'Direct Owner',
        'mithraads.com Verified Seller',
        $p['sellerPhone'] ?? '+91 99421 01990',
        'info@mithraads.com',
        $p['postedDate'] ?? date('Y-m-d H:i:s'),
        $p['status'] ?? 'active',
        0,
        1,
        !empty($p['isFeatured']) ? 1 : 0,
        0,
        0,
        $p['views'] ?? 0,
        $p['enquiries'] ?? 0
    ]);
}

if ($pdo) {
    foreach ($marketplaceAds as $ad) {
        try {
            if (upsertMarketplaceListingToDb($ad, $pdo)) {
                $savedToDb++;
            }
        } catch (Exception $e) {
            $dbErrors[] = $ad['id'] . ': ' . $e->getMessage();
        }
    }
    try {
        $pdo->prepare("UPDATE `properties` SET `imageUrls` = REPLACE(`imageUrls`, '/assets/images/olx_', '/assets/images/cat_') WHERE `imageUrls` LIKE '%/assets/images/olx_%'")->execute();
        $pdo->prepare("UPDATE `properties` SET `contactPhone` = ? WHERE `contactPhone` LIKE '%98941%74944%'")->execute(['+91 99421 01990']);
        $pdo->prepare("UPDATE `properties` SET `sellerPhone` = ? WHERE `sellerPhone` LIKE '%98941%74944%'")->execute(['+91 99421 01990']);
        $pdo->prepare("UPDATE `properties` SET `agent_phone` = ? WHERE `agent_phone` LIKE '%98941%74944%'")->execute(['+91 99421 01990']);
        $pdo->prepare("UPDATE `properties` SET `agent_email` = ? WHERE LOWER(`agent_email`) = 'tenkasidreams@gmail.com'")->execute(['info@mithraads.com']);
    } catch (Exception $e) {
        $dbErrors[] = 'contact_sync: ' . $e->getMessage();
    }
} else {
    $dbErrors[] = 'Database connection is null';
}

$existingJson = readJsonStorage('properties.json');
if (!is_array($existingJson)) $existingJson = [];
$merged = [];
foreach ($existingJson as $item) {
    if (!empty($item['id'])) {
        foreach (['contactPhone', 'sellerPhone'] as $phoneField) {
            if (!empty($item[$phoneField]) && preg_match('/98941\s*74944/', (string)$item[$phoneField])) {
                $item[$phoneField] = '+91 99421 01990';
            }
        }
        if (!empty($item['agent']) && is_array($item['agent'])) {
            if (!empty($item['agent']['phone']) && preg_match('/98941\s*74944/', (string)$item['agent']['phone'])) {
                $item['agent']['phone'] = '+91 99421 01990';
            }
            if (!empty($item['agent']['email']) && strtolower((string)$item['agent']['email']) === 'tenkasidreams@gmail.com') {
                $item['agent']['email'] = 'info@mithraads.com';
            }
        }
        if (!empty($item['imageUrls']) && is_array($item['imageUrls'])) {
            $item['imageUrls'] = array_map(function ($u) {
                return preg_replace('/\/assets\/images\/olx_([a-z]+)\./i', '/assets/images/cat_$1.', (string)$u);
            }, $item['imageUrls']);
        }
        $merged[$item['id']] = $item;
    }
}
foreach ($marketplaceAds as $ad) {
    $merged[$ad['id']] = $ad;
}
$finalList = array_values($merged);
writeJsonStorage('properties.json', $finalList);

echo json_encode([
    'success' => true,
    'message' => 'Seeded full multi-category classifieds into MySQL & JSON!',
    'seeded_count' => count($marketplaceAds),
    'saved_to_db' => $savedToDb,
    'total_json' => count($finalList),
    'db_errors' => $dbErrors
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
