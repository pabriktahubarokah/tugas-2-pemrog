<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$msg = '';
// Handle product add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = $_POST['name'] ?? '';
    $price = intval($_POST['price'] ?? 0);
    $desc = $_POST['description'] ?? '';
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $up = $_FILES['image'];
        $ext = pathinfo($up['name'], PATHINFO_EXTENSION);
        $fname = 'assets/' . time() . '_' . preg_replace('/[^a-z0-9_\-\.]/i','_',basename($up['name']));
        $target = __DIR__ . '/' . $fname;
        if (move_uploaded_file($up['tmp_name'], $target)) {
            $image = $fname;
        }
    }
    $stmt = $mysqli->prepare('INSERT INTO products (name, price, description, image) VALUES (?,?,?,?)');
    $stmt->bind_param('siss', $name, $price, $desc, $image);
    if ($stmt->execute()) {
        $msg = 'Produk berhasil ditambahkan.';
    } else {
        $msg = 'Gagal menambahkan produk: ' . $mysqli->error;
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // ambil nama file
    $r = $mysqli->query('SELECT image FROM products WHERE id=' . $id)->fetch_assoc();
    if ($r && $r['image']) {
        @unlink(__DIR__ . '/' . $r['image']);
    }
    $mysqli->query('DELETE FROM products WHERE id=' . $id);
    header('Location: dashboard.php');
    exit;
}

// Fetch products
$res = $mysqli->query('SELECT * FROM products ORDER BY created_at DESC');
$products = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard Admin - WhiteGlow</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#fff;padding:20px;color:#222}
    header{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
    .card{background:#f7f3e8;padding:12px;border-radius:8px;margin-bottom:12px}
    table{width:100%;border-collapse:collapse}
    table th, table td{padding:8px;border:1px solid #eee;text-align:left}
    form.inline{display:flex;gap:8px;align-items:center}
    input, textarea{padding:8px;border:1px solid #ddd;border-radius:6px}
    button{background:#d4af37;color:#fff;padding:8px;border:none;border-radius:6px}
    img.thumb{height:60px;border-radius:6px;object-fit:cover}
  </style>
</head>
<body>
  <header>
    <h2>Admin Dashboard - WhiteGlow</h2>
    <div>
      <strong><?php echo htmlspecialchars($_SESSION['admin']) ?></strong> |
      <a href="logout.php">Logout</a>
    </div>
  </header>

  <?php if($msg): ?><div class="card"><?php echo htmlspecialchars($msg) ?></div><?php endif; ?>

  <section class="card">
    <h3>Tambah Produk Baru</h3>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="action" value="add"/>
      <label>Nama Produk</label><br/>
      <input name="name" required style="width:60%"/><br/>
      <label>Harga (angka)</label><br/>
      <input name="price" type="number" required style="width:30%"/><br/>
      <label>Deskripsi</label><br/>
      <textarea name="description" rows="3" style="width:80%"></textarea><br/>
      <label>Gambar (jpg/png)</label><br/>
      <input type="file" name="image" accept="image/*"/><br/><br/>
      <button type="submit">Tambah Produk</button>
    </form>
  </section>

  <section>
    <h3>Daftar Produk</h3>
    <table>
      <thead><tr><th>Gambar</th><th>Nama</th><th>Harga</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
      <tbody>
<?php foreach($products as $p): ?>
<tr>
  <td><?php if($p['image']): ?><img class="thumb" src="<?php echo htmlspecialchars($p['image']) ?>" alt=""/> <?php endif; ?></td>
  <td><?php echo htmlspecialchars($p['name']) ?></td>
  <td>Rp <?php echo number_format($p['price'],0,',','.') ?></td>
  <td><?php echo htmlspecialchars($p['description']) ?></td>
  <td><a href="dashboard.php?delete=<?php echo $p['id'] ?>" onclick="return confirm('Hapus produk?')">Hapus</a></td>
</tr>
<?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <p style="margin-top:20px;font-size:13px;color:#666">Tips: Jika terjadi error koneksi, buka <code>admin/create_tables.sql</code> dan jalankan SQL di phpMyAdmin (XAMPP).</p>
</body>
</html>
