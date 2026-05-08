<?php
// produk.php  —  Halaman CRUD Produk

require_once __DIR__ . '/models/Produk.php';

$produkObj = new Laptop();   // share method dari abstract Produk
$action    = $_GET['action'] ?? 'list';
$error     = '';
$success   = '';

// =========================================================
// PROSES FORM (POST)
// =========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    // --- Tambah Produk ---
    if ($act === 'tambah') {
        $nama  = trim($_POST['nama']  ?? '');
        $jenis = trim($_POST['jenis'] ?? '');
        $harga = (float)($_POST['harga'] ?? 0);
        $stok  = (int)($_POST['stok']  ?? 0);

        if ($nama === '' || $jenis === '' || $harga <= 0) {
            $error = "Semua field wajib diisi dengan benar.";
        } else {
            try {
                $produkObj->simpan($nama, $jenis, $harga, $stok);
                $success = "Produk berhasil ditambahkan.";
                $action  = 'list';
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();  // validasi stok negatif
            }
        }
    }

    // --- Edit Produk ---
    if ($act === 'edit') {
        $id    = (int)($_POST['id']    ?? 0);
        $nama  = trim($_POST['nama']   ?? '');
        $harga = (float)($_POST['harga'] ?? 0);
        $stok  = (int)($_POST['stok']  ?? 0);

        try {
            $produkObj->update($id, $nama, $harga, $stok);
            $success = "Produk berhasil diperbarui.";
            $action  = 'list';
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        }
    }

    // --- Hapus Produk ---
    if ($act === 'hapus') {
        $id = (int)($_POST['id'] ?? 0);
        $produkObj->hapus($id);
        $success = "Produk berhasil dihapus.";
        $action  = 'list';
    }
}

// Data untuk form edit
$editData = null;
if ($action === 'edit') {
    $editData = $produkObj->getById((int)($_GET['id'] ?? 0));
    if (!$editData) { $action = 'list'; }
}

$semuaProduk = $produkObj->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk — Inventaris Toko</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:#0e0f11;--surface:#16181c;--border:#2a2d35;--accent:#f0c040;
    --red:#e05252;--green:#4cbb8a;--text:#e8eaf0;--muted:#6b7280;--radius:10px;
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}
  a{color:inherit;text-decoration:none;}
  nav{display:flex;align-items:center;justify-content:space-between;padding:0 2rem;height:56px;background:var(--surface);border-bottom:1px solid var(--border);position:sticky;top:0;z-index:10;}
  nav .brand{font-family:'Space Mono',monospace;font-size:.9rem;letter-spacing:2px;color:var(--accent);}
  nav .nav-links{display:flex;gap:1.5rem;font-size:.9rem;}
  nav .nav-links a:hover{color:var(--accent);}
  main{max-width:1000px;margin:0 auto;padding:2rem 1.5rem;}
  h1{font-family:'Space Mono',monospace;font-size:1.3rem;color:var(--accent);margin-bottom:1.5rem;}
  h2{font-family:'Space Mono',monospace;font-size:1rem;margin-bottom:1rem;letter-spacing:1px;}

  .alert{padding:.85rem 1.1rem;border-radius:var(--radius);margin-bottom:1.25rem;font-size:.88rem;}
  .alert-error  {background:#2b1212;border:1px solid var(--red);color:#f0a0a0;}
  .alert-success{background:#0f2b1f;border:1px solid var(--green);color:#a0e8c0;}

  .card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;margin-bottom:2rem;}
  .card-header{padding:.9rem 1.25rem;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
  table{width:100%;border-collapse:collapse;font-size:.9rem;}
  th{padding:.7rem 1rem;text-align:left;font-size:.73rem;text-transform:uppercase;letter-spacing:1px;color:var(--muted);border-bottom:1px solid var(--border);}
  td{padding:.75rem 1rem;border-bottom:1px solid #1e2026;}
  tr:last-child td{border-bottom:none;}
  tr:hover td{background:#1a1d22;}
  .badge{display:inline-block;padding:.2rem .6rem;border-radius:20px;font-size:.72rem;font-weight:600;text-transform:uppercase;}
  .badge-laptop{background:#1a2a4a;color:#6ab4f5;}
  .badge-phone{background:#1a3a2a;color:#4cbb8a;}
  .badge-warn{background:#2b1212;color:var(--red);}
  .badge-ok{background:#122b1f;color:var(--green);}

  .btn{display:inline-flex;align-items:center;gap:.4rem;padding:.45rem .9rem;border-radius:6px;font-size:.82rem;font-weight:600;cursor:pointer;border:none;transition:opacity .15s;}
  .btn:hover{opacity:.8;}
  .btn-primary{background:var(--accent);color:#0e0f11;}
  .btn-danger{background:var(--red);color:#fff;}
  .btn-ghost{background:transparent;color:var(--text);border:1px solid var(--border);}
  .btn-sm{padding:.3rem .65rem;font-size:.78rem;}

  /* Form */
  .form-box{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;max-width:500px;margin-bottom:2rem;}
  .form-row{margin-bottom:1rem;}
  label{display:block;font-size:.8rem;color:var(--muted);margin-bottom:.35rem;text-transform:uppercase;letter-spacing:.5px;}
  input,select{width:100%;padding:.6rem .9rem;background:#0e0f11;border:1px solid var(--border);border-radius:6px;color:var(--text);font-size:.9rem;font-family:'DM Sans',sans-serif;}
  input:focus,select:focus{outline:none;border-color:var(--accent);}
  .form-actions{display:flex;gap:.75rem;margin-top:1.25rem;}
</style>
</head>
<body>

<nav>
  <span class="brand">// INVENTARIS TOKO</span>
  <div class="nav-links">
    <a href="index.php">Dashboard</a>
    <a href="produk.php">Produk</a>
    <a href="transaksi.php">Transaksi</a>
  </div>
</nav>

<main>
  <h1>Manajemen Produk</h1>

  <?php if ($error):   ?><div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>

  <!-- ===== FORM TAMBAH ===== -->
  <?php if ($action === 'tambah'): ?>
  <h2>Tambah Produk Baru</h2>
  <div class="form-box">
    <form method="POST" action="produk.php">
      <input type="hidden" name="act" value="tambah">
      <div class="form-row">
        <label>Nama Produk</label>
        <input type="text" name="nama" placeholder="cth. ASUS VivoBook 15" required>
      </div>
      <div class="form-row">
        <label>Jenis</label>
        <select name="jenis" required>
          <option value="">-- Pilih Jenis --</option>
          <option value="Laptop">Laptop</option>
          <option value="Smartphone">Smartphone</option>
        </select>
      </div>
      <div class="form-row">
        <label>Harga (Rp)</label>
        <input type="number" name="harga" min="1" step="1000" placeholder="cth. 8500000" required>
      </div>
      <div class="form-row">
        <label>Stok Awal</label>
        <input type="number" name="stok" min="0" placeholder="cth. 10" required>
        <small style="color:var(--muted);font-size:.75rem;margin-top:.25rem;display:block">Stok tidak boleh bernilai negatif.</small>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="produk.php" class="btn btn-ghost">Batal</a>
      </div>
    </form>
  </div>

  <!-- ===== FORM EDIT ===== -->
  <?php elseif ($action === 'edit' && $editData): ?>
  <h2>Edit Produk</h2>
  <div class="form-box">
    <form method="POST" action="produk.php">
      <input type="hidden" name="act" value="edit">
      <input type="hidden" name="id" value="<?= $editData['id'] ?>">
      <div class="form-row">
        <label>Nama Produk</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($editData['nama']) ?>" required>
      </div>
      <div class="form-row">
        <label>Jenis</label>
        <input type="text" value="<?= $editData['jenis'] ?>" disabled style="opacity:.5;">
      </div>
      <div class="form-row">
        <label>Harga (Rp)</label>
        <input type="number" name="harga" value="<?= $editData['harga'] ?>" min="1" step="1000" required>
      </div>
      <div class="form-row">
        <label>Stok</label>
        <input type="number" name="stok" value="<?= $editData['stok'] ?>" min="0" required>
        <small style="color:var(--muted);font-size:.75rem;margin-top:.25rem;display:block">Stok tidak boleh bernilai negatif.</small>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="produk.php" class="btn btn-ghost">Batal</a>
      </div>
    </form>
  </div>
  <?php endif; ?>

  <!-- ===== TABEL PRODUK ===== -->
  <div class="card">
    <div class="card-header">
      <h2>Daftar Produk</h2>
      <a href="produk.php?action=tambah" class="btn btn-primary">+ Tambah</a>
    </div>
    <table>
      <thead>
        <tr><th>#</th><th>Nama</th><th>Jenis</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php foreach ($semuaProduk as $i => $p): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= htmlspecialchars($p['nama']) ?></td>
          <td><span class="badge <?= $p['jenis'] === 'Laptop' ? 'badge-laptop' : 'badge-phone' ?>"><?= $p['jenis'] ?></span></td>
          <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
          <td><?= $p['stok'] ?></td>
          <td><?php if ($p['stok'] < 5): ?>
            <span class="badge badge-warn">⚠ Menipis</span>
          <?php else: ?>
            <span class="badge badge-ok">✓ OK</span>
          <?php endif; ?></td>
          <td style="display:flex;gap:.5rem;">
            <a href="produk.php?action=edit&id=<?= $p['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <form method="POST" action="produk.php" onsubmit="return confirm('Hapus produk ini?')">
              <input type="hidden" name="act" value="hapus">
              <input type="hidden" name="id"  value="<?= $p['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
