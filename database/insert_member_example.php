<?php
// 會員資料請用 password_hash() 儲存，不可直接存入明碼密碼。
require_once __DIR__ . '/../php/database.php';

$name = '示範會員';
$email = 'demo@example.com';
$password = '請改成至少 6 碼的密碼';

if ($password === '請改成至少 6 碼的密碼') {
    exit('請先修改範例密碼，再執行程式。');
}

$stmt = $pdo->prepare(
    'INSERT INTO members (name, email, password_hash) VALUES (?, ?, ?)'
);
$stmt->execute([
    $name,
    strtolower(trim($email)),
    password_hash($password, PASSWORD_DEFAULT)
]);

echo '會員新增成功，會員編號：' . (int)$pdo->lastInsertId();
