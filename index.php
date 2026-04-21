<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PPDB SD Inpres Kasimburang</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <div class="text-center p-6 bg-white shadow border-b-4 border-blue-600">
    <h1 class="text-xl font-bold uppercase">Pemerintah Kabupaten Gowa</h1>
    <h2 class="font-semibold uppercase">DINAS PENDIDIKAN</h2>
    <h2 class="font-bold text-blue-600 uppercase italic">SD INPRES KASIMBURANG</h2>
    <p class="text-sm text-gray-500 mt-2 font-medium">Tahun Pelajaran 2025/2026</p>
  </div>

  <div class="max-w-5xl mx-auto mt-8 mb-10 px-4">
    
    <div class="bg-blue-800 p-6 rounded-2xl shadow-xl mb-10 text-white border-b-4 border-yellow-400">
        <div class="flex items-center gap-3 mb-4">
            <div class="p-2 bg-yellow-400 rounded-lg text-blue-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <h3 class="font-bold text-lg text-yellow-400">CEK STATUS PENDAFTARAN ANANDA</h3>
        </div>
        
        <p class="text-sm mb-4 opacity-90">Gunakan nama lengkap sesuai yang didaftarkan untuk mengecek hasil seleksi.</p>
        
        <form action="" method="GET" class="flex flex-col md:flex-row gap-2">
            <input name="cari_nama" placeholder="Masukkan Nama Lengkap Siswa..." class="p-3 rounded-xl text-gray-800 flex-grow outline-none focus:ring-4 focus:ring-yellow-400 transition" required>
            <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold px-8 py-3 rounded-xl transition shadow-lg">
                Cek Hasil
            </button>
        </form>

        <?php
        if (isset($_GET['cari_nama'])) {
            $koneksi = mysqli_connect("localhost", "root", "", "db_sekolah");
            $nama_cari = mysqli_real_escape_string($koneksi, $_GET['cari_nama']);
            
            $query = mysqli_query($koneksi, "SELECT nama_lengkap, status FROM calon_siswa WHERE nama_lengkap LIKE '%$nama_cari%' LIMIT 1");
            
            echo "<div class='mt-6 p-5 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-sm'>";
            if (mysqli_num_rows($query) > 0) {
                $data = mysqli_fetch_array($query);
                $status = $data['status'];
                
                if ($status == "Diterima") {
                    $warna = "bg-green-500";
                    $ikon = "✅";
                    $pesan = "Selamat! Berkas pendaftaran telah disetujui. Segera datang ke sekolah untuk daftar ulang.";
                } elseif ($status == "Ditolak") {
                    $warna = "bg-red-500";
                    $ikon = "❌";
                    $pesan = "Mohon maaf, Ananda belum bisa diterima di tahun ajaran ini.";
                } else {
                    $warna = "bg-yellow-500";
                    $ikon = "⏳";
                    $pesan = "Berkas sedang diperiksa oleh Panitia PPDB. Mohon cek kembali secara berkala.";
                }

                echo "<div class='flex flex-col items-center text-center'>";
                echo "<p class='text-xs uppercase tracking-widest mb-2 opacity-80'>Hasil Pencarian: " . $data['nama_lengkap'] . "</p>";
                echo "<div class='$warna text-white px-8 py-3 rounded-full font-black text-xl shadow-lg'>$ikon STATUS: $status</div>";
                echo "<p class='mt-4 text-sm leading-relaxed'>$pesan</p>";
                echo "</div>";
            } else {
                echo "<div class='text-center py-2'>";
                echo "<p class='text-red-300 font-bold'>⚠️ Nama tidak ditemukan!</p>";
                echo "<p class='text-xs opacity-70 mt-1'>Pastikan ejaan nama sama persis dengan saat mendaftar.</p>";
                echo "</div>";
            }
            echo "</div>";
            mysqli_close($koneksi);
        }
        ?>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-200">
      <form action="simpan.php" method="POST">
        <h3 class="font-bold text-lg text-gray-700 mb-6 border-l-4 border-blue-600 pl-3 uppercase italic">Formulir Pendaftaran Siswa Baru</h3>
        
        <h4 class="font-bold text-blue-600 mb-4 text-sm uppercase">A. Identitas Calon Siswa</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <input name="nama_lengkap" placeholder="Nama Lengkap" class="p-2 border rounded" required>
            <select name="jenis_kelamin" class="p-2 border rounded" required>
              <option value="">Jenis Kelamin</option>
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
            <input name="tempat_lahir" placeholder="Tempat Lahir" class="p-2 border rounded" required>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="p-2 border rounded" required>
            <input type="number" name="umur" id="umur" placeholder="Umur" class="p-2 border rounded bg-gray-100" readonly>
            <input name="asal_sekolah" placeholder="Asal Sekolah" class="p-2 border rounded">
            <input name="agama" placeholder="Agama" class="p-2 border rounded" required>
            <input name="alamat" placeholder="Alamat Lengkap" class="p-2 border rounded col-span-2" required>
            <input name="rt" placeholder="RT" class="p-2 border rounded" required>
            <input name="rw" placeholder="RW" class="p-2 border rounded" required>
            <input name="desa" placeholder="Desa" class="p-2 border rounded" required>
            <input name="kecamatan" placeholder="Kecamatan" class="p-2 border rounded" required>
            <input name="kab_kota" placeholder="Kab/Kota" class="p-2 border rounded" required>
            <input name="no_hp" placeholder="No HP Orang Tua" class="p-2 border rounded" required>
            <input type="number" name="jumlah_saudara" placeholder="Jumlah Saudara" class="p-2 border rounded">
            <input type="number" name="berat_badan" placeholder="Berat Badan (kg)" class="p-2 border rounded">
            <input type="number" name="tinggi_badan" placeholder="Tinggi Badan (cm)" class="p-2 border rounded">
        </div>

        <h4 class="font-bold text-blue-600 mb-4 text-sm uppercase">B. Identitas Orang Tua</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
          <div class="space-y-4 p-4 border rounded-xl bg-blue-50/30">
            <p class="font-semibold text-blue-600 border-b pb-2 text-xs uppercase">Data Ayah Kandung:</p>
            <input name="nama_ayah" placeholder="Nama Ayah" class="p-2 border rounded w-full" required>
            <input name="tempat_lahir_ayah" placeholder="Tempat Lahir Ayah" class="p-2 border rounded w-full">
            <input type="date" name="tgl_lahir_ayah" class="p-2 border rounded w-full">
            <input name="pendidikan_ayah" placeholder="Pendidikan Terakhir" class="p-2 border rounded w-full">
            <input name="pekerjaan_ayah" placeholder="Pekerjaan" class="p-2 border rounded w-full">
            <input name="penghasilan_ayah" placeholder="Penghasilan" class="p-2 border rounded w-full">
          </div>
          <div class="space-y-4 p-4 border rounded-xl bg-pink-50/30">
            <p class="font-semibold text-pink-600 border-b pb-2 text-xs uppercase">Data Ibu Kandung:</p>
            <input name="nama_ibu" placeholder="Nama Ibu" class="p-2 border rounded w-full" required>
            <input name="tempat_lahir_ibu" placeholder="Tempat Lahir Ibu" class="p-2 border rounded w-full">
            <input type="date" name="tgl_lahir_ibu" class="p-2 border rounded w-full">
            <input name="pendidikan_ibu" placeholder="Pendidikan Terakhir" class="p-2 border rounded w-full">
            <input name="pekerjaan_ibu" placeholder="Pekerjaan" class="p-2 border rounded w-full">
            <input name="penghasilan_ibu" placeholder="Penghasilan" class="p-2 border rounded w-full">
          </div>
        </div>

        <h4 class="font-bold text-blue-600 mb-4 text-sm uppercase">C. Identitas Wali (Opsional)</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
          <input name="nama_wali" placeholder="Nama Wali" class="p-2 border rounded">
          <input name="tempat_lahir_wali" placeholder="Tempat Lahir Wali" class="p-2 border rounded">
          <input type="date" name="tgl_lahir_wali" class="p-2 border rounded">
          <input name="pendidikan_wali" placeholder="Pendidikan Wali" class="p-2 border rounded">
          <input name="pekerjaan_wali" placeholder="Pekerjaan Wali" class="p-2 border rounded">
          <textarea name="alamat_wali" placeholder="Alamat Lengkap Wali" class="p-2 border rounded col-span-1 md:col-span-2"></textarea>
        </div>

        <h4 class="font-bold text-blue-600 mb-4 text-sm uppercase">D. Persyaratan</h4>
        <div class="bg-yellow-50 p-6 rounded-xl border border-yellow-200 space-y-3 mb-8">
          <label class="flex items-center space-x-3 cursor-pointer">
            <input type="checkbox" required class="w-5 h-5 text-blue-600 border-gray-300 rounded">
            <span class="text-gray-700 italic text-sm">Saya telah menyiapkan Fotokopi <b>Akta Kelahiran</b></span>
          </label>
          <label class="flex items-center space-x-3 cursor-pointer">
            <input type="checkbox" required class="w-5 h-5 text-blue-600 border-gray-300 rounded">
            <span class="text-gray-700 italic text-sm">Saya telah menyiapkan Fotokopi <b>Kartu Keluarga (KK)</b></span>
          </label>
          <label class="flex items-center space-x-3 cursor-pointer">
            <input type="checkbox" required class="w-5 h-5 text-blue-600 border-gray-300 rounded">
            <span class="text-gray-700 italic text-sm">Saya telah menyiapkan Fotokopi <b>KTP Orang Tua</b></span>
          </label>
        </div>

        <div class="text-center mt-10">
          <button type="submit" onclick="return validasiUmur()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-12 py-4 rounded-full shadow-lg transition transform hover:scale-105 active:scale-95">
            Kirim Pendaftaran Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>

  <footer class="text-center p-6 text-sm text-gray-400">
    © 2026 SD Inpres Kasimburang. Semua Hak Dilindungi.
  </footer>

  <script>
    const tgl = document.getElementById('tanggal_lahir');
    const umur = document.getElementById('umur');
    
    tgl.addEventListener('change', function() {
      const lahir = new Date(this.value);
      const today = new Date();
      let usia = today.getFullYear() - lahir.getFullYear();
      const m = today.getMonth() - lahir.getMonth();

      if (m < 0 || (m === 0 && today.getDate() < lahir.getDate())) {
        usia--;
      }
      umur.value = usia;
      
      if(usia < 6) {
        umur.classList.add('text-red-500', 'font-bold');
      } else {
        umur.classList.remove('text-red-500', 'font-bold');
      }
    });

    function validasiUmur() {
      if (umur.value === "" || umur.value < 6) {
        alert('Mohon maaf, umur calon siswa minimal 6 tahun untuk dapat mendaftar.');
        return false;
      }
      return true;
    }
  </script>
</body>
</html>