<?php
// Script tạo hash mật khẩu cho tài khoản mẫu
$passwords = [
    'admin@bookstore.com' => 'Admin@123',
    'user@bookstore.com' => 'User@123'
];

foreach ($passwords as $email => $password) {
    $hash = password_hash($password, PASSWORD_BCRYPT);
    echo "Email: $email\n";
    echo "Password: $password\n";
    echo "Hash: $hash\n\n";
}