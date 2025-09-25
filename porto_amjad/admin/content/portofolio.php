<?php
// koneksi

// ambil data
$query = mysqli_query($koneksi, "SELECT * FROM portofolio ORDER BY id DESC");
$rows = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<div class="pagetitle">
    <h1>Data Portofolio</h1>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Data Portofolio</h5>
                    <div class="mb-3" align="right">
                        <a href="?page=tambah-porto" class="btn btn-primary">Tambah</a>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Gambar</th>
                                <th>Link Demo</th>
                                <th>Dibuat Pada</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <?php if (!empty($rows)): ?>
                                <?php foreach ($rows as $key => $row): ?>
                                    <tr>
                                        <td><?= $key + 1; ?></td>
                                        <td><?= htmlspecialchars($row['judul']); ?></td>
                                        <td><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></td>
                                        <td>
                                            <?php if (!empty($row['gambar'])): ?>
                                                <img width="100" src="uploads/<?= $row['gambar']; ?>" alt="">
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($row['link_demo'])): ?>
                                                <a href="<?= htmlspecialchars($row['link_demo']); ?>" target="_blank" class="btn btn-sm btn-info">Lihat Demo</a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $row['dibuat_pada']; ?></td>
                                        <td>
                                            <a href="?page=tambah-porto&edit=<?= $row['id']; ?>" class="btn btn-sm btn-success">Edit</a>
                                            <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')"
                                                href="?page=tambah-porto&delete=<?= $row['id']; ?>"
                                                class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">Belum ada data portofolio.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</section>