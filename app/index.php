<?php
require __DIR__ . '/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name !== '') {
        $stmt = $pdo->prepare('INSERT INTO user(name) VALUES (?)');
        $stmt->execute([$name]);
        $message = 'Đã thêm người dùng!';
    }
}
$users = $pdo->query('SELECT id, name FROM user ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="vi"><meta charset="utf-8">
<title>OSS Đề 04</title>
<h1>Lê Nhật Huy - DH52300670</h1>
<h2>Quản lý user</h2>
<p><?= htmlspecialchars($message) ?></p>
<form method="post">
  <input name="name" placeholder="Nhập họ tên" required>
  <button>Thêm</button>
</form>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th></tr>
<?php foreach ($users as $u): ?>
<tr><td><?= (int)$u['id'] ?></td>
<td><?= htmlspecialchars($u['name']) ?></td></tr>
<?php endforeach; ?>
</table></html>