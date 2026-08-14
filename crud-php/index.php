<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM siswa");
$jumlah = mysqli_num_rows($data);

$level = $_SESSION['level'];
$user  = $_SESSION['username'];
$inisial = strtoupper(substr($user, 0, 1));

$pesan = isset($_SESSION['pesan']) ? $_SESSION['pesan'] : "";
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html>

<head>
    <title>CRUD Sederhana</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<?php if ($pesan != "") { ?>
        <div class="toast" id="toast"><?= $pesan; ?><span class="toast-bar"></span></div>
    <?php } ?>
    <div class="container">
        <div class="header">
            <h2>Data Siswa</h2>
            <div class="profile">
                <div class="avatar"><?= $inisial; ?></div>
                <div class="profile-info">
                    <span class="profile-nama"><?= $user; ?></span>
                    <span class="role-badge <?= $level == 'admin' ? 'admin' : 'user'; ?>">
                        <?= $level == 'admin' ? 'Admin' : 'User'; ?>
                    </span>
                </div>
                <span class="divider"></span>
                <a href="logout.php" class="btn logout">
                    <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Logout
                </a>
            </div>
        </div>
        <?php if ($level == 'admin') { ?>
            <a href="tambah.php" class="btn tambah">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Data
            </a>
        <?php } else { ?>
            <p class="note">Anda login sebagai User. Hanya admin yang dapat menambahkan, mengubah, atau menghapus data.</p>
        <?php } ?>

        <?php if ($jumlah > 0) { ?>
            <table>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <?php if ($level == 'admin') { ?>
                        <th>Aksi</th>
                    <?php } ?>
                </tr>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_array($data)) {
                    $delay = $no * 0.06;
                ?>
                    <tr class="anim-row" style="animation-delay: <?= $delay; ?>s">
                        <td><?= $no++; ?></td>
                        <td><?= $row['nis']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['kelas']; ?></td>
                        <?php if ($level == 'admin') { ?>
                            <td>
                                <a class="btn edit" href="edit.php?id=<?= $row['id']; ?>">
                                    <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 3a2.83 2.83 0 0 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                    </svg>
                                    Edit
                                </a>
                                <a class="btn hapus hapus-link" href="#"
                                    data-href="hapus.php?id=<?= $row['id']; ?>">
                                    <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18"></path>
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                    </svg>
                                    Hapus
                                </a>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
                <p class="kosong-judul">Belum ada data siswa</p>
                <p><?= $level == 'admin' ? 'Klik "Tambah Data" untuk menambahkan siswa pertama.' : 'Silakan hubungi admin untuk menambahkan data.'; ?></p>
            </div>
        <?php } ?>
    </div>

    <!-- Modal konfirmasi hapus -->
    <div class="modal-overlay" id="modalHapus">
        <div class="modal-card">
            <h3>Hapus Data</h3>
            <p>Yakin ingin menghapus data siswa ini?</p>
            <div class="modal-actions">
                <a href="#" class="btn batal tutup-modal">Batal</a>
                <a href="#" class="btn hapus" id="konfirmasiHapus">
                    <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18"></path>
                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                        <line x1="10" y1="11" x2="10" y2="17"></line>
                        <line x1="14" y1="11" x2="14" y2="17"></line>
                    </svg>
                    Hapus
                </a>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>

</html>