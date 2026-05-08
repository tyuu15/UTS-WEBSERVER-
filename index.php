<?php
// index.php  —  Dashboard Inventaris

require_once __DIR__ . '/models/Produk.php';
require_once __DIR__ . '/models/Transaksi.php';

$produkObj    = new Laptop();   // bisa Laptop atau Smartphone, keduanya share metode dari Produk
$transaksiObj = new Transaksi();

$semuaProduk  = $produkObj->getAll();
$rekapTrans   = $transaksiObj->getRekapPerProduk();

// Hitung produk stok menipis
$stokMenipis = array_filter($semuaProduk, fn($p) => $p['stok'] < 5);
$totalProduk  = count($semuaProduk);
$totalUnit    = array_sum(array_column($semuaProduk, 'stok'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Inventaris Toko</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:       #0e0f11;
    --surface:  #16181c;
    --border:   #2a2d35;
    --accent:   #f0c040;
    --red:      #e05252;
    --green:    #4cbb8a;
    --text:     #e8eaf0;
    --muted:    #6b7280;
    --radius:   10px;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
  a { color: inherit; text-decoration: none; }

  /* ---- Navbar ---- */
  nav {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 2rem; height: 56px;
    background: var(--surface); border-bottom: 1px solid var(--border);
    position: sticky; top: 0; z-index: 10;
  }
  nav .brand { font-family: 'Space Mono', monospace; font-size: .9rem; letter-spacing: 2px; color: var(--accent); }
  nav .nav-links { display: flex; gap: 1.5rem; font-size: .9rem; }
  nav .nav-links a:hover { color: var(--accent); }

  /* ---- Layout ---- */
  main { max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem; }
  h1 { font-family: 'Space Mono', monospace; font-size: 1.4rem; margin-bottom: 1.5rem; color: var(--accent); }
  h2 { font-family: 'Space Mono', monospace; font-size: 1rem; margin-bottom: 1rem; letter-spacing: 1px; }

  /* ---- Stat cards ---- */
  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
  .stat-card {
    background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
  }
  .stat-card .label { font-size: .75rem; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: .4rem; }
  .stat-card .value { font-family: 'Space Mono', monospace; font-size: 2rem; font-weight: 700; }
  .stat-card.warn .value { color: var(--red); }
  .stat-card.ok   .value { color: var(--green); }

  /* ---- Alert stok menipis ---- */
  .alert-box {
    background: #2b1212; border: 1px solid var(--red); border-radius: var(--radius);
    padding: 1rem 1.25rem; margin-bottom: 2rem; display: flex; gap: .75rem; align-items: flex-start;
  }
  .alert-box .icon { font-size: 1.3rem; margin-top: .05rem; }
  .alert-box .content h3 { font-size: .9rem; color: var(--red); margin-bottom: .4rem; }
  .alert-box .content ul { list-style: none; font-size: .85rem; color: #f0a0a0; }
  .alert-box .content ul li::before { content: '▸ '; }

  /* ---- Table ---- */
  .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; margin-bottom: 2rem; }
  .card-header { padding: .9rem 1.25rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
  table { width: 100%; border-collapse: collapse; font-size: .9rem; }
  th { padding: .75rem 1rem; text-align: left; font-size: .75rem; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); border-bottom: 1px solid var(--border); }
  td { padding: .8rem 1rem; border-bottom: 1px solid #1e2026; }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #1a1d22; }

  .badge {
    display: inline-block; padding: .2rem .6rem; border-radius: 20px;
    font-size: .72rem; font-weight: 600; text-transform: uppercase;
  }
  .badge-laptop  { background: #1a2a4a; color: #6ab4f5; }
  .badge-phone   { background: #1a3a2a; color: #4cbb8a; }
  .badge-warn    { background: #2b1212; color: var(--red); }
  .badge-ok      { background: #122b1f; color: var(--green); }

  .btn {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .4rem .85rem; border-radius: 6px; font-size: .8rem; font-weight: 600;
    cursor: pointer; border: none; transition: opacity .15s;
  }
  .btn:hover { opacity: .8; }
  .btn-primary  { background: var(--accent); color: #0e0f11; }
  .btn-danger   { background: var(--red);    color: #fff; }
  .btn-ghost    { background: transparent;   color: var(--text); border: 1px solid var(--border); }

  /* Rekap */
  .rekap-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
  .rekap-item { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1rem 1.25rem; }
  .rekap-item .rname { font-weight: 600; margin-bottom: .25rem; }
  .rekap-item .rjenis { font-size: .75rem; color: var(--muted); margin-bottom: .5rem; }
  .rekap-item .rqty { font-family: 'Space Mono', monospace; font-size: 1.5rem; color: var(--accent); }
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
  <h1>Dashboard</h1>

  <!-- Stat Cards -->
  <div class="stats">
    <div class="stat-card ok">
      <div class="label">Total Produk</div>
      <div class="value"><?= $totalProduk ?></div>
    </div>
    <div class="stat-card ok">
      <div class="label">Total Unit di Gudang</div>
      <div class="value"><?= $totalUnit ?></div>
    </div>
    <div class="stat-card <?= count($stokMenipis) > 0 ? 'warn' : 'ok' ?>">
      <div class="label">Stok Menipis (&lt; 5)</div>
      <div class="value"><?= count($stokMenipis) ?></div>
    </div>
  </div>

  <!-- Alert Stok Menipis -->
  <?php if (!empty($stokMenipis)): ?>
  <div class="alert-box">
    <div class="icon">⚠️</div>
    <div class="content">
      <h3>PERINGATAN: Stok Menipis!</h3>
      <ul>
        <?php foreach ($stokMenipis as $p): ?>
          <li><?= htmlspecialchars($p['nama']) ?> — sisa <?= $p['stok'] ?> unit</li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <?php endif; ?>

  <!-- Tabel Stok Produk -->
  <div class="card">
    <div class="card-header">
      <h2>Data Stok Produk</h2>
      <a href="produk.php?action=tambah" class="btn btn-primary">+ Tambah Produk</a>
    </div>
    <table>
      <thead>
        <tr>
          <th>#</th><th>Nama Produk</th><th>Jenis</th><th>Harga</th><th>Stok</th><th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($semuaProduk as $i => $p): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= htmlspecialchars($p['nama']) ?></td>
          <td>
            <span class="badge <?= $p['jenis'] === 'Laptop' ? 'badge-laptop' : 'badge-phone' ?>">
              <?= $p['jenis'] ?>
            </span>
          </td>
          <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
          <td><?= $p['stok'] ?></td>
          <td>
            <?php if ($p['stok'] < 5): ?>
              <span class="badge badge-warn">⚠ Stok Menipis</span>
            <?php else: ?>
              <span class="badge badge-ok">✓ Tersedia</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Rekap Transaksi -->
  <?php if (!empty($rekapTrans)): ?>
  <h2>Rekap Transaksi (Total Terjual per Produk)</h2>
  <div class="rekap-grid" style="margin-top: .75rem">
    <?php foreach ($rekapTrans as $r): ?>
    <div class="rekap-item">
      <div class="rname"><?= htmlspecialchars($r['nama']) ?></div>
      <div class="rjenis"><?= $r['jenis'] ?></div>
      <div class="rqty"><?= $r['total_terjual'] ?> <span style="font-size:.85rem;color:var(--muted)">unit terjual</span></div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</main>

</body>
</html>
