<?php
require_once 'config/database.php';

$email = 'admin@acesis.local';
$password = 'password';

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

echo "<pre>";
print_r($user);

if ($user) {
    echo "Password Verify Result: ";
    var_dump(password_verify($password, $user['password']));
}
echo "</pre>";