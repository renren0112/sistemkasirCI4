<?php
// test_connection.php - Test koneksi ke sistem_penjualan
echo "<h2>🔍 Testing Connection to sistem_penjualan</h2>";

$config = [
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'sistem_penjualan',
    'port' => 3306
];

echo "<h3>Configuration:</h3>";
foreach ($config as $key => $value) {
    echo "$key: <strong>" . ($key === 'password' ? '[empty]' : $value) . "</strong><br>";
}

// Test connection
$mysqli = new mysqli(
    $config['hostname'], 
    $config['username'], 
    $config['password'], 
    $config['database'],
    $config['port']
);

if ($mysqli->connect_error) {
    die("❌ <span style='color:red'>Connection FAILED:</span> " . $mysqli->connect_error);
}

echo "<br>✅ <span style='color:green'>Connected to MySQL successfully!</span><br>";
echo "MySQL Server: " . $mysqli->server_info . "<br>";
echo "Database: " . $config['database'] . "<br>";

// Check tables
$result = $mysqli->query("SHOW TABLES");
echo "<h3>Tables in database:</h3>";
while ($row = $result->fetch_array()) {
    echo "- " . $row[0] . "<br>";
}

// Check users table
echo "<h3>Checking users table:</h3>";
$result = $mysqli->query("DESCRIBE users");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check data
echo "<h3>User Data:</h3>";
$result = $mysqli->query("SELECT * FROM users");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Username</th><th>Password Hash</th><th>Level</th></tr>";
while ($user = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $user['id_user'] . "</td>";
    echo "<td>" . $user['username'] . "</td>";
    echo "<td>" . substr($user['password'], 0, 30) . "...</td>";
    echo "<td>" . $user['level'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test password verification
echo "<h3>Password Test:</h3>";
$result = $mysqli->query("SELECT * FROM users WHERE username = 'admin'");
if ($row = $result->fetch_assoc()) {
    $hash = $row['password'];
    echo "Admin password hash: " . $hash . "<br>";
    
    // Test with '123'
    if (password_verify('123', $hash)) {
        echo "✅ Password '123' is CORRECT for admin<br>";
    } else {
        echo "❌ Password '123' is WRONG for admin<br>";
        echo "Hash should start with: \$2y\$10\$<br>";
        echo "Current hash starts with: " . substr($hash, 0, 10) . "<br>";
        
        // Fix suggestion
        echo "<h4>Fix it with:</h4>";
        echo "<pre style='background:#f5f5f5; padding:10px;'>";
        echo "UPDATE users SET password = '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'admin';";
        echo "</pre>";
    }
}

$mysqli->close();

echo "<hr>";
echo "<h3>🎯 Next Steps:</h3>";
echo "1. Edit <strong>app/.env</strong> - Set database to 'sistem_penjualan'<br>";
echo "2. Fix passwords in database if wrong<br>";
echo "3. Access: <a href='http://localhost/sistem_kasir/public/'>http://localhost/sistem_kasir/public/</a><br>";
echo "4. Login with: admin / 123";
?>