<?php $urutan = array_search($c['status'], STATUS_LIST); ?>
<a class="back" href="dashboard.php">Kembali ke daftar</a>
<div class="page-head">
    <h1><?= e($c['judul']); ?></h1>
    <?= statusBadge($c['status']); ?>
</div>
<div class="card">
    <ol class="tracker">
        <?php foreach (STATUS_LIST as $n => $s): ?>
            <li class="<?= $n <= $urutan ? 'done' : ''; ?> <?= $n === $urutan ? 'current' : ''; ?>"><i><?= $n + 1; ?></i><?= $s; ?></li>
        <?php endforeach; ?>
    </ol>
</div>

<div class="detail-grid">
<div>
    <div class="card">
        <h2>Isi pengaduan</h2>
        <p class="isi"><?= nl2br(e($c['deskripsi'])); ?></p>
        <?php if ($c['foto_bukti']): ?>
            <img class="bukti" src="../assets/uploads/<?= e($c['foto_bukti']); ?>" alt="Foto bukti">
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Tanggapan</h2>
        <?php foreach ($tanggapan as $t): ?>
            <div class="response">
                <span class="avatar"><?= e(mb_strtoupper(mb_substr($t['nama'], 0, 1))); ?></span>
                <div>
                    <strong><?= e($t['nama']); ?></strong> <small><?= date('d-m-Y H:i', strtotime($t['created_at'])); ?></small>
                    <p><?= nl2br(e($t['tanggapan'])); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$tanggapan): ?><p class="muted">Belum ada tanggapan.</p><?php endif; ?>
    </div>
</div>
<aside>
    <div class="card">
        <h2>Informasi</h2>
        <dl class="info">
            <dt>Pelapor</dt><dd><?= e($c['nama']); ?></dd>
            <dt>NIM</dt><dd><?= e($c['nim']); ?></dd>
            <dt>Kategori</dt><dd><?= e($c['nama_kategori']); ?></dd>
            <dt>Dikirim</dt><dd><?= date('d-m-Y H:i', strtotime($c['created_at'])); ?></dd>
        </dl>
    </div>
