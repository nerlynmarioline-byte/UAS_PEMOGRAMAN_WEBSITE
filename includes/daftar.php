<?php $isAdmin = $_SESSION['role'] === 'admin'; ?>
<div class="stats">
    <?php $pilih = $_GET['status'] ?? ''; ?>
    <a class="stat <?= $pilih === '' ? 'active' : ''; ?>" href="dashboard.php">
        <span class="stat-icon"><?= ikon('berkas'); ?></span><span><b><?= array_sum($stat); ?></b>Total</span>
    </a>
    <?php $ikonStatus = ['Pending' => 'jam', 'Diproses' => 'putar', 'Selesai' => 'cek']; ?>
    <?php foreach ($stat as $s => $n): ?>
        <a class="stat <?= $pilih === $s ? 'active' : ''; ?>" href="dashboard.php?status=<?= $s; ?>">
            <span class="stat-icon <?= strtolower($s); ?>"><?= ikon($ikonStatus[$s]); ?></span><span><b><?= $n; ?></b><?= $s; ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="card flush">
    <div class="card-head"><h2>Daftar pengaduan</h2><small><?= count($daftar); ?> data ditampilkan</small></div>
    <form method="GET" class="filter">
        <input type="text" name="q" placeholder="Cari judul, isi, nama, NIM" value="<?= e($_GET['q'] ?? ''); ?>">
        <select name="status">
            <option value="">Semua status</option>
            <?php foreach (STATUS_LIST as $s): ?>
                <option <?= ($_GET['status'] ?? '') === $s ? 'selected' : ''; ?>><?= $s; ?></option>
            <?php endforeach; ?>
        </select>
        <select name="kategori">
            <option value="">Semua kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id']; ?>" <?= ($_GET['kategori'] ?? '') == $k['id'] ? 'selected' : ''; ?>><?= e($k['nama_kategori']); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn">Cari</button>
        <a class="btn ghost" href="dashboard.php">Reset</a>
    </form>

    <div class="table-wrap">
    <table class="responsive">
        <thead>
        <tr>
            <th>Tanggal</th>
            <?php if ($isAdmin): ?><th>Mahasiswa</th><?php endif; ?>
            <th>Judul</th><th>Kategori</th><th>Status</th><th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($daftar as $d): ?>
            <tr>
                <td data-label="Tanggal"><?= date('d-m-Y', strtotime($d['created_at'])); ?></td>
                <?php if ($isAdmin): ?><td data-label="Mahasiswa"><span><?= e($d['nama']); ?><br><small><?= e($d['nim']); ?></small></span></td><?php endif; ?>
                <td data-label="Judul"><b><?= e($d['judul']); ?></b></td>
                <td data-label="Kategori"><?= e($d['nama_kategori']); ?></td>
                <td data-label="Status"><?= statusBadge($d['status']); ?></td>
                <td>
                    <div class="row-actions">
                    <?php if ($isAdmin): ?>
                        <form method="POST" action="dashboard.php">
                            <?= csrfField(); ?>
                            <input type="hidden" name="id" value="<?= $d['id']; ?>">
                            <?php if ($d['status'] === 'Pending'): ?>
                                <button class="btn small" name="status" value="Diproses">Proses</button>
                            <?php endif; ?>
                            <?php if ($d['status'] !== 'Selesai'): ?>
                                <button class="btn small success" name="status" value="Selesai">Selesai</button>
                            <?php endif; ?>
                        </form>
                    <?php endif; ?>
                    <a class="btn small ghost" href="detail.php?id=<?= $d['id']; ?>">Detail</a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?>
            <tr><td colspan="6" class="empty">Belum ada data pengaduan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
