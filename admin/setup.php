<?php
/**
 * Admin & Catalog Setup Script
 * Run this ONCE to create the default admin account and seed ETHS.LK categories & subcategories.
 * URL: http://localhost/eths.lk/admin/setup.php
 *
 * DELETE THIS FILE after running it in production!
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Database connection failed. Make sure MySQL is running.");
}

// Create admins table if not exists
$conn->exec("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Ensure categories & subcategories tables exist
$conn->exec("CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->exec("CREATE TABLE IF NOT EXISTS subcategories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Check if admin already exists
$adminEmail = STORE_EMAIL;
$stmt = $conn->prepare("SELECT * FROM admins WHERE email = :email");
$stmt->execute([':email' => $adminEmail]);
$existing = $stmt->fetch();

if ($existing) {
    echo "<h2>Admin account already exists!</h2>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($adminEmail) . "</p>";
    echo "<p><strong>Password:</strong> Admin@123</p>";
} else {
    $hashedPassword = password_hash('Admin@123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admins (name, email, password, role) VALUES (:name, :email, :password, :role)");
    $result = $stmt->execute([
        ':name' => 'ETHS.LK Admin',
        ':email' => $adminEmail,
        ':password' => $hashedPassword,
        ':role' => 'super_admin'
    ]);

    if ($result) {
        echo "<h2 style='color: #119655;'>Admin account created successfully!</h2>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($adminEmail) . "</p>";
        echo "<p><strong>Password:</strong> Admin@123</p>";
    } else {
        echo "<h2 style='color: red;'>Failed to create admin account.</h2>";
    }
}

// Seed main categories and subcategories for ETHS.LK
$catalog = [
    [
        'name' => 'Poultry Farming',
        'slug' => 'poultry-farming',
        'description' => 'Egg incubators, poultry feeders, drinkers, brooders, cages, ventilation fans, and poultry farm supplies.',
        'subs' => [
            ['Egg Incubators & Hatchers', 'egg-incubators-hatchers'],
            ['Poultry Feeders', 'poultry-feeders'],
            ['Poultry Drinkers', 'poultry-drinkers'],
            ['Brooder Equipment', 'brooder-equipment'],
            ['Egg Trays & Accessories', 'egg-trays-accessories'],
            ['Poultry Cages', 'poultry-cages'],
            ['Ventilation Fans', 'ventilation-fans'],
            ['Poultry Farm Equipment', 'poultry-farm-equipment'],
            ['Poultry Farm Supplies', 'poultry-farm-supplies'],
        ],
    ],
    [
        'name' => 'Animal Farming',
        'slug' => 'animal-farming',
        'description' => 'Cattle, goat, sheep, pig, and dairy farming equipment, milking machines, feeders, drinkers, and livestock handling tools.',
        'subs' => [
            ['Cattle Farming Equipment', 'cattle-farming-equipment'],
            ['Goat & Sheep Farming', 'goat-sheep-farming'],
            ['Pig Farming Equipment', 'pig-farming-equipment'],
            ['Dairy Farming Equipment', 'dairy-farming-equipment'],
            ['Animal Feeders & Drinkers', 'animal-feeders-drinkers'],
            ['Milking Equipment', 'milking-equipment'],
            ['Livestock Handling Equipment', 'livestock-handling-equipment'],
            ['Animal Farm Accessories', 'animal-farm-accessories'],
        ],
    ],
    [
        'name' => 'Agriculture & Gardening',
        'slug' => 'agriculture-gardening',
        'description' => 'Agricultural machinery, grass chaff cutters, water pumps, irrigation systems, sprayers, gardening tools, and greenhouse supplies.',
        'subs' => [
            ['Agricultural Machinery', 'agricultural-machinery'],
            ['Grass Chaff Cutters', 'grass-chaff-cutters'],
            ['Water Pumps', 'water-pumps'],
            ['Irrigation Systems', 'irrigation-systems'],
            ['Agricultural Sprayers', 'agricultural-sprayers'],
            ['Gardening Tools', 'gardening-tools'],
            ['Greenhouse Equipment', 'greenhouse-equipment'],
            ['Seeds & Planting Accessories', 'seeds-planting-accessories'],
            ['Fertilizer & Farm Supplies', 'fertilizer-farm-supplies'],
        ],
    ],
    [
        'name' => 'Electronics & Electrical Accessories',
        'slug' => 'electronics-electrical-accessories',
        'description' => 'Temperature & humidity controllers, sensors, probes, timers, relays, motors, fans, pumps, power supplies, and electronic components.',
        'subs' => [
            ['Temperature Controllers', 'temperature-controllers'],
            ['Humidity Controllers', 'humidity-controllers'],
            ['Sensors & Probes', 'sensors-probes'],
            ['Timers & Relays', 'timers-relays'],
            ['Motors & Actuators', 'motors-actuators'],
            ['Fans & Blowers', 'fans-blowers'],
            ['Pumps', 'pumps'],
            ['Power Supplies', 'power-supplies'],
            ['Cables & Connectors', 'cables-connectors'],
            ['Electronic Components', 'electronic-components'],
        ],
    ],
    [
        'name' => 'Animal Fencing & Security',
        'slug' => 'animal-fencing-security',
        'description' => 'Galvanized wire, electric fence systems, insulators, fence accessories, and gate springs.',
        'subs' => [
            ['Galvanized Wire', 'galvanized-wire'],
            ['Electric Fence Systems', 'electric-fence-systems'],
            ['Insulator', 'insulator'],
            ['Fence Accessories', 'fence-accessories'],
            ['Gate spring', 'gate-spring'],
        ],
    ],
    [
        'name' => 'Food Processing & Equipment',
        'slug' => 'food-processing-equipment',
        'description' => 'Food dehydrators, yogurt incubators, food processing machines, drying equipment, packaging machines, and stainless steel equipment.',
        'subs' => [
            ['Food Dehydrators', 'food-dehydrators'],
            ['Yogurt Incubators', 'yogurt-incubators'],
            ['Food Processing Machines', 'food-processing-machines'],
            ['Drying Equipment', 'drying-equipment'],
            ['Packaging Machines', 'packaging-machines'],
            ['Stainless Steel Equipment', 'stainless-steel-equipment'],
        ],
    ],
];

$catInsert = $conn->prepare("INSERT INTO categories (name, slug, description, sort_order, status)
    VALUES (:name, :slug, :description, :sort_order, 'active')
    ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description), sort_order = VALUES(sort_order), status = 'active'");
$catLookup = $conn->prepare("SELECT id FROM categories WHERE slug = :slug");
$subInsert = $conn->prepare("INSERT INTO subcategories (category_id, name, slug, sort_order, status)
    VALUES (:category_id, :name, :slug, :sort_order, 'active')
    ON DUPLICATE KEY UPDATE category_id = VALUES(category_id), name = VALUES(name), sort_order = VALUES(sort_order), status = 'active'");

$catCount = 0;
$subCount = 0;
foreach ($catalog as $idx => $cat) {
    $catInsert->execute([
        ':name' => $cat['name'],
        ':slug' => $cat['slug'],
        ':description' => $cat['description'],
        ':sort_order' => $idx + 1,
    ]);
    $catLookup->execute([':slug' => $cat['slug']]);
    $catId = (int)$catLookup->fetchColumn();
    if ($catId > 0) {
        $catCount++;
        foreach ($cat['subs'] as $sIdx => $sub) {
            $subInsert->execute([
                ':category_id' => $catId,
                ':name' => $sub[0],
                ':slug' => $sub[1],
                ':sort_order' => $sIdx + 1,
            ]);
            $subCount++;
        }
    }
}

echo "<p>Seeded <strong>{$catCount}</strong> main categories and <strong>{$subCount}</strong> subcategories.</p>";
echo "<p style='color: red; margin-top: 20px;'><strong>IMPORTANT:</strong> Delete or protect this file (admin/setup.php) after production setup!</p>";
echo "<p><a href='" . htmlspecialchars(BASE_URL) . "login.php'>Go to Login</a></p>";
