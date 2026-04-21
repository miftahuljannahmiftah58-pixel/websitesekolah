<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_sekolah");

// Logika untuk mengubah status
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = ($_GET['aksi'] == 'terima') ? 'Diterima' : 'Ditolak';
    mysqli_query($koneksi, "UPDATE calon_siswa SET status='$status' WHERE id=$id");
    header("Location: admin.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Panel Admin PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-6 border-b pb-2">Panel Admin - Daftar Pendaftar</h2>
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200 text-left text-sm">
                    <th class="p-3 border">Nama Lengkap</th>
                    <th class="p-3 border">Umur</th>
                    <th class="p-3 border">Asal Sekolah</th>
                    <th class="p-3 border">Status Sekarang</th>
                    <th class="p-3 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $data = mysqli_query($koneksi, "SELECT * FROM calon_siswa ORDER BY id DESC");
                while($row = mysqli_fetch_array($data)){
                    $warna_status = ($row['status'] == 'Diterima') ? 'text-green-600' : (($row['status'] == 'Ditolak') ? 'text-red-600' : 'text-yellow-600');
                ?>
                <tr class="text-sm border-b hover:bg-gray-50">
                    <td class="p-3 border"><?php echo $row['nama_lengkap']; ?></td>
                    <td class="p-3 border"><?php echo $row['umur']; ?> Thn</td>
                    <td class="p-3 border"><?php echo $row['asal_sekolah']; ?></td>
                    <td class="p-3 border font-bold <?php echo $warna_status; ?>"><?php echo $row['status']; ?></td>
                    <td class="p-3 border space-x-2">
                        <a href="admin.php?aksi=terima&id=<?php echo $row['id']; ?>" class="bg-green-500 text-white px-3 py-1 rounded text-xs">Terima</a>
                        <a href="admin.php?aksi=tolak&id=<?php echo $row['id']; ?>" class="bg-red-500 text-white px-3 py-1 rounded text-xs">Tolak</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>