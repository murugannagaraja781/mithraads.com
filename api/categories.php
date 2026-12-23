<?php
/**
 * Tenkasi Dreams Land - Dynamic Categories & Images API
 * Enables Super Admin to customize category titles, icons, and display images.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/rbac.php';

$categoriesFile = DATA_DIR . '/categories.json';

// Default 12 Marketplace Categories with localized Tamil + English labels and assets
$defaultCategories = [
    [
        'id' => 'cars',
        'nameTa' => 'கார்கள்',
        'nameEn' => 'Cars',
        'image' => 'assets/images/cat_car.jpg',
        'icon' => '🚗',
        'badge' => 'Hatchback, Sedan, SUV',
        'subcategories' => ['Maruti Suzuki', 'Hyundai', 'Tata', 'Mahindra', 'Toyota', 'Honda']
    ],
    [
        'id' => 'properties',
        'nameTa' => 'சொத்துக்கள்',
        'nameEn' => 'Properties',
        'image' => 'assets/images/cat_house.png',
        'icon' => '🏠',
        'badge' => 'Houses, Plots, Shops, Rentals',
        'badgeTa' => 'வீடு, நிலம், கடை, வாடகை',
        'subcategories' => ['House & Villa', 'Land & Plots', 'For Rent: Houses & Flats', 'Shops & Commercial', 'Farmland']
    ],
    [
        'id' => 'mobiles',
        'nameTa' => 'மொபைல்கள்',
        'nameEn' => 'Mobiles',
        'image' => 'assets/images/cat_mobile.jpg',
        'icon' => '📱',
        'badge' => 'Smartphones & Tablets',
        'subcategories' => ['Mobile Phones', 'Tablets', 'Mobile Accessories']
    ],
    [
        'id' => 'jobs',
        'nameTa' => 'வேலைவாய்ப்பு',
        'nameEn' => 'Jobs',
        'image' => 'assets/images/cat_jobs.jpg',
        'icon' => '💼',
        'badge' => 'Full Time, Part Time, Driver',
        'subcategories' => ['Sales & Marketing', 'Driver / Delivery', 'Data Entry & Back Office', 'IT & Software', 'Technician']
    ],
    [
        'id' => 'bikes',
        'nameTa' => 'பைக் & ஸ்கூட்டர்',
        'nameEn' => 'Bikes',
        'image' => 'assets/images/cat_bike.jpg',
        'icon' => '🏍️',
        'badge' => 'Motorcycles, Scooters, Cycles',
        'subcategories' => ['Motorcycles', 'Scooters', 'Electric Scooters', 'Bicycles', 'Spare Parts']
    ],
    [
        'id' => 'electronics',
        'nameTa' => 'எலக்ட்ரானிக்ஸ்',
        'nameEn' => 'Electronics & Appliances',
        'image' => 'assets/images/cat_electronics.jpg',
        'icon' => '💻',
        'badge' => 'TV, Laptop, AC, Fridge',
        'subcategories' => ['Computers & Laptops', 'TVs, Video & Audio', 'AC & Coolers', 'Kitchen & Home Appliances', 'Cameras & Lenses']
    ],
    [
        'id' => 'commercial',
        'nameTa' => 'வணிக வாகனங்கள்',
        'nameEn' => 'Commercial Vehicles',
        'image' => 'assets/images/cat_commercial.jpg',
        'icon' => '🚚',
        'badge' => 'Pickup, Auto, Tractor, Spares',
        'subcategories' => ['Commercial & Other Vehicles', 'Spare Parts']
    ],
    [
        'id' => 'furniture',
        'nameTa' => 'பர்னிச்சர்',
        'nameEn' => 'Furniture',
        'image' => 'assets/images/cat_furniture.jpg',
        'icon' => '🛋️',
        'badge' => 'Sofa, Beds, Dining, Office',
        'subcategories' => ['Sofa & Dining', 'Beds & Wardrobes', 'Home Decor & Garden', 'Office Furniture']
    ],
    [
        'id' => 'fashion',
        'nameTa' => 'ஃபேஷன்',
        'nameEn' => 'Fashion',
        'image' => 'assets/images/cat_fashion.jpg',
        'icon' => '⌚',
        'badge' => 'Men, Women, Watches, Shoes',
        'subcategories' => ['Men', 'Women', 'Kids', 'Watches & Footwear']
    ],
    [
        'id' => 'hobbies',
        'nameTa' => 'புத்தகம் & விளையாட்டு',
        'nameEn' => 'Books, Sports & Hobbies',
        'image' => 'assets/images/cat_hobbies.jpg',
        'icon' => '🎸',
        'badge' => 'Books, Gym, Music, Sports',
        'subcategories' => ['Books & Study', 'Gym & Fitness', 'Musical Instruments', 'Sports Equipment']
    ],
    [
        'id' => 'pets',
        'nameTa' => 'செல்லப்பிராணிகள்',
        'nameEn' => 'Pets',
        'image' => 'assets/images/cat_pets.jpg',
        'icon' => '🐾',
        'badge' => 'Dogs, Birds, Aquarium',
        'subcategories' => ['Dogs', 'Fishes & Aquarium', 'Birds', 'Pet Food & Accessories']
    ],
    [
        'id' => 'services',
        'nameTa' => 'சேவைகள்',
        'nameEn' => 'Services',
        'image' => 'assets/images/cat_services.jpg',
        'icon' => '🛠️',
        'badge' => 'AC Repair, Movers, Legal',
        'subcategories' => ['Electronics & Appliance Repair', 'Home Renovation & Painting', 'Packers & Movers', 'Legal & Document Services']
    ]
];

function getCategories($file, $defaults) {
    if (!file_exists($file)) {
        file_put_contents($file, json_encode($defaults, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $defaults;
    }
    $data = json_decode(file_get_contents($file), true);
    if (!is_array($data) || count($data) < 10) {
        file_put_contents($file, json_encode($defaults, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $defaults;
    }
    $dirty = false;
    foreach ($data as &$catItem) {
        if (!empty($catItem['image'])) {
            $normalizedImg = preg_replace('/assets\/images\/olx_([a-z]+)\./i', 'assets/images/cat_$1.', $catItem['image']);
            if ($normalizedImg !== $catItem['image']) {
                $catItem['image'] = $normalizedImg;
                $dirty = true;
            }
        }
        if (($catItem['id'] ?? '') === 'properties' && ($catItem['badge'] ?? '') === 'வீடு, நிலம், கடை, வாடகை') {
            $catItem['badge'] = 'Houses, Plots, Shops, Rentals';
            if (empty($catItem['badgeTa'])) {
                $catItem['badgeTa'] = 'வீடு, நிலம், கடை, வாடகை';
            }
            $dirty = true;
        }
    }
    unset($catItem);
    if ($dirty) {
        @file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    return $data;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $categories = getCategories($categoriesFile, $defaultCategories);
    $loginMethod = defined('LOGIN_METHOD') ? LOGIN_METHOD : ($_ENV['LOGIN_METHOD'] ?? 'both');
    $customFieldsByCategory = [];
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $cfRows = $pdo->query("SELECT * FROM `category_custom_fields` WHERE `is_active` = 1 ORDER BY `display_order` ASC, `id` ASC")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($cfRows as $row) {
                $catKey = $row['category_id'];
                $row['options'] = $row['options_json'] ? json_decode($row['options_json'], true) : [];
                $customFieldsByCategory[$catKey][] = $row;
            }
        } catch (Exception $e) {}
    }
    sendResponse([
        'success' => true,
        'categories' => $categories,
        'customFieldsByCategory' => $customFieldsByCategory,
        'loginMethod' => $loginMethod
    ]);
}

if ($method === 'POST') {
    $pdo = getDbConnection();
    $actor = $pdo ? requirePermission($pdo, 'categories', 'edit') : null;
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    
    // Update category by ID
    $catId = $input['id'] ?? ($_POST['id'] ?? '');
    $newImage = $input['image'] ?? ($_POST['image'] ?? '');
    $newNameTa = $input['nameTa'] ?? ($_POST['nameTa'] ?? '');
    $newNameEn = $input['nameEn'] ?? ($_POST['nameEn'] ?? '');
    $newBadge = $input['badge'] ?? ($_POST['badge'] ?? '');
    
    // Handle File Upload if an image file was submitted
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $catUploadDir = UPLOADS_DIR . '/categories';
        if (!file_exists($catUploadDir)) {
            mkdir($catUploadDir, 0777, true);
        }
        $file = $_FILES['image_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'])) {
            $filename = 'cat_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $catId) . '_' . time() . '.' . $ext;
            $dest = $catUploadDir . '/' . $filename;
            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $newImage = 'api/uploads/categories/' . $filename;
            }
        }
    }
    
    if (empty($catId)) {
        sendResponse(['success' => false, 'message' => 'Category ID is required'], 400);
    }
    
    $current = getCategories($categoriesFile, $defaultCategories);
    $updated = false;
    
    foreach ($current as &$cat) {
        if ($cat['id'] === $catId) {
            if (!empty($newImage)) $cat['image'] = $newImage;
            if (!empty($newNameTa)) $cat['nameTa'] = $newNameTa;
            if (!empty($newNameEn)) $cat['nameEn'] = $newNameEn;
            if (!empty($newBadge)) $cat['badge'] = $newBadge;
            $updated = true;
            break;
        }
    }
    
    if ($updated) {
        file_put_contents($categoriesFile, json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        if ($pdo) {
            try {
                $uStmt = $pdo->prepare("UPDATE `categories` SET `name` = COALESCE(NULLIF(?, ''), `name`), `name_ta` = COALESCE(NULLIF(?, ''), `name_ta`), `image` = COALESCE(NULLIF(?, ''), `image`), `description` = COALESCE(NULLIF(?, ''), `description`) WHERE `id` = ?");
                $uStmt->execute([$newNameEn, $newNameTa, $newImage, $newBadge, $catId]);
                logAudit($pdo, $actor, 'update_category_legacy', 'categories', 'category', $catId, null, ['image' => $newImage, 'nameEn' => $newNameEn]);
            } catch (Exception $e) {}
        }
        sendResponse([
            'success' => true,
            'message' => 'Category image & details saved successfully!',
            'categories' => $current
        ]);
    } else {
        sendResponse(['success' => false, 'message' => 'Category not found'], 404);
    }
}
