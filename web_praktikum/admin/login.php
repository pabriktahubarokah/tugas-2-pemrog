<?php
session_start();
require_once 'db.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u === '' || $p === '') {
        $err = 'Isi username dan password.';
    } else {
        // Coba cari di database
        $stmt = $mysqli->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $u);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            // Dalam SQL kita menyimpan plain password untuk kemudahan tugas praktikum.
            if ($p === $row['password']) {
                $_SESSION['admin'] = $row['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $err = 'Password salah.';
            }
        } else {
            $err = 'User tidak ditemukan.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login - WhiteGlow</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f7f3e8;color:#222;padding:40px}
    .box{max-width:360px;margin:40px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,.06)}
    input{width:100%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:6px}
    button{background:#d4af37;color:#fff;padding:10px;border:none;border-radius:6px;width:100%}
    .err{color:#b00020;margin-bottom:8px}
  </style>
</head>
<body>
  <div class="box">
    <h2>Login Admin</h2>
    <?php if($err): ?><div class="err"><?php echo htmlspecialchars($err) ?></div><?php endif; ?>
    <form method="post">
      <label>Username</label>
      <input name="username" required />
      <label>Password</label>
      <input name="password" type="password" required />
      <button type="submit">Masuk</button>
    </form>
    <p style="font-size:13px;color:#666;margin-top:8px">Default admin: <strong>whiteglow</strong> / <strong>2025</strong></p>
    <p style="font-size:12px;color:#666">Pastikan kamu sudah membuat database <code>whiteglow_db</code> dan menjalankan <code>create_tables.sql</code> di phpMyAdmin (XAMPP).</p>
  </div>
</body>
</html>
