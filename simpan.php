<?php
// 1. KONEKSI DATABASE
$host   = "localhost";
$user   = "root";
$pass   = "";
$db     = "db_sekolah";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2. TANGKAP DATA IDENTITAS SISWA (Bagian A)
$nama_lengkap   = $_POST['nama_lengkap'];
$jenis_kelamin  = $_POST['jenis_kelamin'];
$tempat_lahir   = $_POST['tempat_lahir'];
$tanggal_lahir  = $_POST['tanggal_lahir'];
$umur           = $_POST['umur'];
$asal_sekolah   = $_POST['asal_sekolah'];
$agama          = $_POST['agama'];
$alamat         = $_POST['alamat'];
$rt             = $_POST['rt'];
$rw             = $_POST['rw'];
$desa           = $_POST['desa'];
$kecamatan      = $_POST['kecamatan'];
$kab_kota       = $_POST['kab_kota'];
$no_hp          = $_POST['no_hp'];
$jumlah_saudara = $_POST['jumlah_saudara'];
$berat_badan    = $_POST['berat_badan'];
$tinggi_badan   = $_POST['tinggi_badan'];

// 3. TANGKAP DATA ORANG TUA (Bagian B)
$nama_ayah          = $_POST['nama_ayah'];
$tempat_lahir_ayah  = $_POST['tempat_lahir_ayah'];
$tgl_lahir_ayah     = $_POST['tgl_lahir_ayah'];
$pendidikan_ayah    = $_POST['pendidikan_ayah'];
$pekerjaan_ayah     = $_POST['pekerjaan_ayah'];
$penghasilan_ayah   = $_POST['penghasilan_ayah'];

$nama_ibu           = $_POST['nama_ibu'];
$tempat_lahir_ibu   = $_POST['tempat_lahir_ibu'];
$tgl_lahir_ibu      = $_POST['tgl_lahir_ibu'];
$pendidikan_ibu     = $_POST['pendidikan_ibu'];
$pekerjaan_ibu      = $_POST['pekerjaan_ibu'];
$penghasilan_ibu    = $_POST['penghasilan_ibu'];

// 4. TANGKAP DATA WALI (Bagian C)
$nama_wali          = $_POST['nama_wali'];
$tempat_lahir_wali  = $_POST['tempat_lahir_wali'];
$tgl_lahir_wali     = $_POST['tgl_lahir_wali'];
$pendidikan_wali    = $_POST['pendidikan_wali'];
$pekerjaan_wali     = $_POST['pekerjaan_wali'];
$alamat_wali        = $_POST['alamat_wali'];

// 5. QUERY INSERT (Pastikan nama kolom di database sama dengan urutan di bawah)
$query = "INSERT INTO calon_siswa (
    nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, umur, 
    asal_sekolah, agama, alamat, rt, rw, desa, kecamatan, kab_kota, 
    no_hp, jumlah_saudara, berat_badan, tinggi_badan, 
    nama_ayah, tempat_lahir_ayah, tgl_lahir_ayah, pendidikan_ayah, pekerjaan_ayah, penghasilan_ayah,
    nama_ibu, tempat_lahir_ibu, tgl_lahir_ibu, pendidikan_ibu, pekerjaan_ibu, penghasilan_ibu,
    nama_wali, tempat_lahir_wali, tgl_lahir_wali, pendidikan_wali, pekerjaan_wali, alamat_wali
) VALUES (
    '$nama_lengkap', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$umur', 
    '$asal_sekolah', '$agama', '$alamat', '$rt', '$rw', '$desa', '$kecamatan', '$kab_kota', 
    '$no_hp', '$jumlah_saudara', '$berat_badan', '$tinggi_badan', 
    '$nama_ayah', '$tempat_lahir_ayah', '$tgl_lahir_ayah', '$pendidikan_ayah', '$pekerjaan_ayah', '$penghasilan_ayah',
    '$nama_ibu', '$tempat_lahir_ibu', '$tgl_lahir_ibu', '$pendidikan_ibu', '$pekerjaan_ibu', '$penghasilan_ibu',
    '$nama_wali', '$tempat_lahir_wali', '$tgl_lahir_wali', '$pendidikan_wali', '$pekerjaan_wali', '$alamat_wali'
)";

// 6. EKSEKUSI
if (mysqli_query($koneksi, $query)) {
    echo "<script>
            alert('Berhasil! Data pendaftaran $nama_lengkap telah tersimpan.');
            window.location.href='index.php';
          </script>";
} else {
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>