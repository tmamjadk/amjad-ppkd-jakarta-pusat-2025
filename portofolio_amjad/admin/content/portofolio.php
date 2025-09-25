<?php
$query = mysqli_query($koneksi, "SELECT * FROM portofolio ORDER BY id DESC");
$rows = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>                
                
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Tables portofolio</h1>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                            <a href="?page=tambah-portofolio" class="btn btn-sm btn-success mt-2">Tambah</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>title</th>
                                            <th>big title</th>
                                            <th>description</th>
                                            <th>image</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php foreach ($rows as $key => $row): ?>
                                        <tr>
                                            <td><?php echo $key += 1 ?></td>
                                            <td><?php echo $row['judul']; ?></td>
                                            <td><?php echo $row['title']; ?></td>
                                            <td><?php echo $row['description']; ?></td>
                                            <td><img class="img-fluid w-25" src="uploads/<?php echo $row['image']; ?>" alt=""></td>
                                            <td>
                                                <a href="?page=tambah-portofolio&edit=<?php echo $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                                <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=tambah-portofolio&delete=<?php echo $row['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->