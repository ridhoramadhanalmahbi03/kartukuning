<?php

$title = "Data Pemohon";

require_once "../layout/header.php";
require_once "../config/function.php";
require_once "../config/koneksi.php";

cekRole("admin");

require_once "../layout/sidebar_admin.php";

?>

<div class="main-content">

    <?php require_once "../layout/navbar.php"; ?>

    <div class="page-content">

        <!-- Header -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    Data Pemohon
                </h2>

                <p class="text-muted mb-0">
                    Kelola seluruh data pemohon kartu pencari kerja (AK-1)
                </p>

            </div>

            <a href="tambah-pemohon.php" class="btn btn-primary">

                <i class="fa-solid fa-plus me-2"></i>

                Tambah Pemohon

            </a>

        </div>

        <!-- Card -->

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body">

                <!-- Search -->

                <div class="row mb-4">

                    <div class="col-md-4">

                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="fa-solid fa-magnifying-glass"></i>

                            </span>

                            <input
                                type="text"
                                class="form-control"
                                id="searchInput"
                                placeholder="Cari nama / NIK">

                        </div>

                    </div>

                </div>

                <!-- Table -->

                <div class="table-responsive">

                    <table
                        class="table table-hover align-middle"
                        id="tablePemohon">

                        <thead class="table-light">

                            <tr>

                                <th width="60">No</th>

                                <th>NIK</th>

                                <th>Nama Lengkap</th>

                                <th>No HP</th>

                                <th>Pendidikan</th>

                                <th>Status</th>

                                <th width="170">Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        $no = 1;

                        $query = mysqli_query($conn, "
                            SELECT *
                            FROM pemohon
                            ORDER BY id_pemohon DESC
                        ");

                        while($row=mysqli_fetch_assoc($query)):

                        ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td><?= $row['nik']; ?></td>

                            <td><?= $row['nama_lengkap']; ?></td>

                            <td><?= $row['no_hp']; ?></td>

                            <td><?= $row['pendidikan_terakhir']; ?></td>

                            <td>

                                <span class="badge bg-success">

                                    Aktif

                                </span>

                            </td>

                            <td>

                                <a
                                href="detail-pemohon.php?id=<?= $row['id_pemohon']; ?>"
                                class="btn btn-info btn-sm">

                                    <i class="fa-solid fa-eye"></i>

                                </a>

                                <a
                                href="edit-pemohon.php?id=<?= $row['id_pemohon']; ?>"
                                class="btn btn-warning btn-sm">

                                    <i class="fa-solid fa-pen"></i>

                                </a>

                                <a
                                href="hapus-pemohon.php?id=<?= $row['id_pemohon']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    <i class="fa-solid fa-trash"></i>

                                </a>

                            </td>

                        </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?php

require_once "../layout/footer.php";

?>