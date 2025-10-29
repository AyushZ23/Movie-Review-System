<?php
// Script to generate password hash for admin123
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: admin123\n";
echo "Hash: $hash\n";
echo "\nCopy this hash and use it in the database.\n";
?>
