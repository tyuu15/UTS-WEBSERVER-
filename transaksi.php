<?php
// transaksi.php  —  Halaman Transaksi (pengurangan stok)

require_once __DIR__ . '/models/Produk.php';
require_once __DIR__ . '/models/Transaksi.php';

$produkObj    = new Laptop();
$transaksiObj = new Transaksi();

$error   = '';
$success = '';

// =========================================================
// PROSES FORM TRANSAKSI
// =========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produkId   = (int)($_POST['produk_id']  ?? 0);
    $jumlah     = (int)($_POST['jumlah']     ?? 0);
    $keterangan = trim($_POST['keterangan']  ?? '');

    // Validasi: jumlah tidak boleh negatif atau nol
    if ($jumlah <= 0) {
        $error = "Jumlah transaksi harus lebih dari 0 dan tidak boleh negatif.";
    } elseif ($produkId <= 0) {
        $error = "Pilih produk terlebih dahulu.";
    } else {
        try {
            $transaksiObj->kurangiStok($produkId, $jumlah, $keterangan);
            $success = "Transaksi berhasil dicatat. Stok telah dikurangi.";
        } catch (InvalidArgumentException | RuntimeException $e) {
            $error = $e->getMessage();
        }
    }
}

$semuaProduk = $produkObj->getAll();
$riwayat     = $transaksiObj->getRiwayat();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transaksi — Inventaris Toko</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
<style>
  :root{--bg:#0e0f11;--surface:#16181c;--border:#2a2d35;--accent:#f0c040;--red:#e05252;--green:#4cbb8a;--text:#e8eaf0;--muted:#6b7280;--radius:10px;}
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
  .alert-error{background:#2b1212;border:1px solid var(--red);color:#f0a0a0;}
  .alert-success{background:#0f2b1f;border:1px solid var(--green);color:#a0e8c0;}

  .form-box{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;max-width:480px;margin-bottom:2rem;}
  .form-row{margin-bottom:1rem;}
  label{display:block;font-size:.8rem;color:var(--muted);margin-bottom:.35rem;text-transform:uppercase;letter-spacing:.5px;}
  input,select,textarea{width:100%;padding:.6rem .9rem;background:#0e0f11;border:1px solid var(--border);border-radius:6px;color:var(--text);font-size:.9rem;font-family:'DM Sans',sans-serif;}
  input:focus,select:focus,textarea:focus{outline:none;border-color:var(--accent);}
  .btn{display:inline-flex;align-items:center;padding:.5rem 1rem;border-radius:6px;font-size:.85rem;font-weight:600;cursor:pointer;border:none;transition:opacity .15s;}
  .btn:hover{opacity:.8;}
  .btn-primary{background:var(--accent);color:#0e0f11;}

  .card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;}
  .card-header{padding:.9rem 1.25rem;border-bottom:1px solid var(--border);}
  table{width:100%;border-collapse:collapse;font-size:.88rem;}
  th{padding:.7rem 1rem;text-align:left;font-size:.72rem;text-transform:uppercase;letter-spacing:1px;color:var(--muted);border-bottom:1px solid var(--border);}
  td{padding:.75rem 1rem;border-bottom:1px solid #1e2026;}
  tr:last-child td{border-bottom:none;}
  tr:hover td{background:#1a1d22;}
  .badge{display:inline-block;padding:.2rem .6rem;border-radius:20px;font-size:.72rem;font-weight:600;text-transform:uppercase;}
  .badge-laptop{background:#1a2a4a;color:#6ab4f5;}
  .badge-phone{background:#1a3a2a;color:#4cbb8a;}
  .stok-info{background:#1a1d22;border-radius:6px;padding:.6rem .9rem;margin-top:.5rem;font-size:.82rem;color:var(--muted);}
  .stok-info span{color:var(--accent);font-weight:700;}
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
  <h1>Transaksi Penjualan</h1>

  <?php if ($error):   ?><div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>

  <!-- Form Transaksi -->
  <h2>Catat Transaksi Baru</h2>
  <div class="form-box">
    <form method="POST" action="transaksi.php">
      <div class="form-row">
        <label>Pilih Produk</label>
        <select name="produk_id" id="produkSelect" onchange="updateStokInfo()" required>
          <option value="">-- Pilih Produk --</option>
          <?php foreach ($semuaProduk as $p): ?>
          <option value="<?= $p['id'] ?>" data-stok="<?= $p['stok'] ?>">
            <?= htmlspecialchars($p['nama']) ?> (<?= $p['jenis'] ?>) — Stok: <?= $p['stok'] ?>
          </option>
          <?php endforeach; ?>
        </select>
        <div class="stok-info" id="stokInfo" style="display:none">
          Stok tersedia: <span id="stokJumlah">0</span> unit
        </div>
      </div>
      <div class="form-row">
        <label>Jumlah Dikurangi</label>
        <input type="number" name="jumlah" id="jumlahInput" min="1" placeholder="cth. 2" required>
        <small style="color:var(--muted);font-size:.75rem;margin-top:.25rem;display:block">
          Jumlah tidak boleh 0 atau negatif.
        </small>
      </div>
      <div class="form-row">
        <label>Keterangan (opsional)</label>
        <input type="text" name="keterangan" placeholder="cth. Penjualan ke pelanggan A">
      </div>
      <button type="submit" class="btn btn-primary" style="margin-top:.5rem">Proses Transaksi</button>
    </form>
  </div>

  <!-- Riwayat Transaksi -->
  <div class="card">
    <div class="card-header">
      <h2>Riwayat Transaksi</h2>
    </div>
    <?php if (empty($riwayat)): ?>
      <p style="padding:1.5rem;color:var(--muted);font-size:.88rem;">Belum ada transaksi.</p>
    <?php else: ?>
    <table>
      <thead>
        <tr><th>#</th><th>Produk</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th><th>Tanggal</th></tr>
      </thead>
      <tbody>
        <?php foreach ($riwayat as $i => $t): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= htmlspecialchars($t['nama_produk']) ?></td>
          <td><span class="badge <?= $t['jenis'] === 'Laptop' ? 'badge-laptop' : 'badge-phone' ?>"><?= $t['jenis'] ?></span></td>
          <td><?= $t['jumlah'] ?> unit</td>
          <td><?= htmlspecialchars($t['keterangan'] ?: '-') ?></td>
          <td><?= date('d M Y, H:i', strtotime($t['tanggal'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</main>

<script>
function updateStokInfo() {
  const sel = document.getElementById('produkSelect');
  const opt = sel.options[sel.selectedIndex];
  const info = document.getElementById('stokInfo');
  const stokEl = document.getElementById('stokJumlah');
  if (opt && opt.dataset.stok !== undefined) {
    stokEl.textContent = opt.dataset.stok;
    info.style.display = 'block';
    document.getElementById('jumlahInput').max = opt.dataset.stok;
  } else {
    info.style.display = 'none';
  }
}
</script>
</body>
</html>
