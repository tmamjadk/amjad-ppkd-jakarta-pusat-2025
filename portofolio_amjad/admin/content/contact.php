<?php
$query = mysqli_query($koneksi, "SELECT * FROM contact ORDER BY id DESC");
$rows = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>                
                
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Tables contact</h1>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                            <a href="?page=tambah-contact" class="btn btn-sm btn-success mt-2">Tambah</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>title</th>
                                            <th>email</th>
                                            <th>phone</th>
                                            <th>fax</th>
                                            <th>address</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php foreach ($rows as $key => $row): ?>
                                        <tr>
                                            <td><?php echo $key += 1 ?></td>
                                            <td><?php echo $row['title']; ?></td>
                                            <td><?php echo $row['email']; ?></td>
                                            <td><?php echo $row['phone']; ?></td>
                                            <td><?php echo $row['fax']; ?></td>
                                            <td><?php echo $row['address']; ?></td>
                                            <td>
                                                <a href="?page=tambah-contact&edit=<?php echo $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                                <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=tambah-contact&delete=<?php echo $row['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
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