<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Absensi Mahasiswa UKRI</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Data Absensi Praktikum Mahasiswa</h1>
    <a href="tambah.php">+ Tambah Data Absensi</a>
    <br><br>

    <form action="" method="get">
        <label>Cari:</label>
        <input type="text" name="cari" placeholder="Nama Mahasiswa atau NPM" value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
        <input type="submit" value="Cari">
        <?php if (isset($_GET['cari'])): ?>
            <a href="index.php">Reset</a>
        <?php endif; ?>
    </form>
    <br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NPM</th>
                <th>Nama Mahasiswa</th>
                <th>Kelas</th>
                <th>Status Kehadiran</th>
                <th>Bukti Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        
        <?php
        
        $sql_query = "SELECT * FROM absensi_ukri ORDER BY id DESC";

        if (isset($_GET['cari'])) {
            $cari = $_GET['cari'];
            $sql_query = "SELECT * FROM absensi_ukri WHERE nama_mahasiswa LIKE '%$cari%' OR npm LIKE '%$cari%' ORDER BY id DESC";
        }
        
        $result = mysqli_query($koneksi, $sql_query);
        
        $no = 1;
        
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
        ?>
        
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo htmlspecialchars($row['npm']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
                <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                <td><?php echo htmlspecialchars($row['status_kehadiran']); ?></td>
                
                <td style="text-align: center;">
                    <img src="gambar/<?php echo $row['bukti_foto']; ?>" style="width: 80px;">
                </td>
                
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                    <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus data absensi ini?')">Hapus</a>
                </td>
                
            </tr>
        
        <?php
                $no++;
            }
        } else {
            echo "<tr><td colspan='7' style='text-align: center;'>Data absensi tidak ditemukan.</td></tr>";
        }
        
        ?>
        </tbody>
    </table>
</body>
</html>