<?php
// Direktang koneksyon para walang conflict sa ibang config files habang nagse-setup
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'barangay_db');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // MGA DETALYE NG BAGONG ACCOUNT NA IYONG GAGAMITIN
    $username = 'admin2';
    $password = 'admin12345'; // Ang password mo ay: admin12345
    $first_name = 'Developer';
    $last_name = 'Admin';
    $email = 'dev@barangay.gov.ph';
    $role_id = 1; // 1 = Admin base sa ating roles table

    // I-check muna kung may admin2 na para hindi mag-duplicate error
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$username]);
    
    if ($check->fetch()) {
        echo "<h3 style='color:orange; font-family:sans-serif;'>Ang username na '{$username}' ay nagawa na rito! Subukan mo na itong i-login.</h3>";
    } else {
        // Secure BCRYPT Hashing
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO users (role_id, username, password, first_name, last_name, email, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'active')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$role_id, $username, $hashed_password, $first_name, $last_name, $email]);

        echo "<div style='font-family:sans-serif; padding:20px; background:#e1f5fe; border-radius:10px; max-width:500px; margin:20px auto; border:1px solid #b3e5fc;'>";
        echo "<h2 style='color:#0288d1; margin-top:0;'>🎉 Success! Bagong Account Nalikha.</h2>";
        echo "<p>Gamitin ang mga detalyeng ito para mag-login:</p>";
        echo "<b>Username:</b> <span style='background:#fff; padding:2px 6px; border:1px solid #ccc;'>admin2</span><br><br>";
        echo "<b>Password:</b> <span style='background:#fff; padding:2px 6px; border:1px solid #ccc;'>admin12345</span><br><br>";
        echo "<p style='color:red; font-size:12px;'>⚠️ Paalala: Burahin ang file na ito (`add-admin.php`) pagkatapos makapag-login.</p>";
        echo "</div>";
    }

} catch (PDOException $e) {
    echo "<h3 style='color:red; font-family:sans-serif;'>Error sa paggawa ng account: " . $e->getMessage() . "</h3>";
}
?>