<?php
// Test file to verify backend setup

echo "<h1>ShopEasy Backend Test</h1>";

// Test PHP version
echo "<h2>PHP Version</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Required: 7.4+<br>";

// Test required extensions
echo "<h2>Required Extensions</h2>";
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'curl'];

foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext: Loaded<br>";
    } else {
        echo "❌ $ext: Not loaded<br>";
    }
}

// Test database connection
echo "<h2>Database Connection</h2>";
try {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "✅ Database connection: Successful<br>";
        
        // Test products table
        $stmt = $db->query("SELECT COUNT(*) as count FROM products");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Products table: " . $result['count'] . " products found<br>";
        
        // Test orders table
        $stmt = $db->query("SELECT COUNT(*) as count FROM orders");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Orders table: " . $result['count'] . " orders found<br>";
        
    } else {
        echo "❌ Database connection: Failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Database connection: " . $e->getMessage() . "<br>";
}

// Test API endpoints
echo "<h2>API Endpoints Test</h2>";
$base_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']);

$endpoints = [
    'products' => $base_url . '/api/products.php',
    'orders' => $base_url . '/api/orders.php',
    'admin' => $base_url . '/api/admin.php',
    'payment' => $base_url . '/api/payment.php'
];

foreach ($endpoints as $name => $url) {
    $headers = get_headers($url);
    if ($headers && strpos($headers[0], '200') !== false) {
        echo "✅ $name endpoint: Accessible<br>";
    } else {
        echo "❌ $name endpoint: Not accessible<br>";
    }
}

// Test JWT helper
echo "<h2>JWT Helper Test</h2>";
try {
    require_once 'utils/jwt_helper.php';
    $payload = ['test' => 'data', 'exp' => time() + 3600];
    $token = JWTHelper::generateToken($payload);
    $decoded = JWTHelper::verifyToken($token);
    
    if ($decoded && $decoded['test'] === 'data') {
        echo "✅ JWT Helper: Working correctly<br>";
    } else {
        echo "❌ JWT Helper: Failed<br>";
    }
} catch (Exception $e) {
    echo "❌ JWT Helper: " . $e->getMessage() . "<br>";
}

echo "<h2>Setup Complete!</h2>";
echo "<p>If all tests pass, your ShopEasy backend is ready to use.</p>";
echo "<p>Check the README.md file for API documentation and usage instructions.</p>";
?> 