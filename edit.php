<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id); 
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    if (!$data) {
        echo "<script>alert('Data absensi tidak ditemukan');window.location='index.php';</script>";
    }
} else {
     echo "<script>alert('ID tidak ditemukan');window.location='index.php';</script>";
     exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Absensi</title>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .dark { background-color: #0f172a; color: #e2e8f0; }
        .dark input, .dark select, .dark textarea { background-color: #1e293b; border-color: #475569; color: #e2e8f0; }
        .dark input:focus, .dark select:focus, .dark textarea:focus { border-color: #3b82f6; }
        .dark a { color: #60a5fa; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 transition-colors duration-300 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-slate-800 dark:to-slate-900 text-white shadow-lg">
        <div class="max-w-4xl mx-auto px-6 py-4">
            <h1 class="text-3xl font-bold">Edit Data Absensi</h1>
        </div>
    </nav>

    <!-- Form Container -->
    <div class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-8 border border-slate-200 dark:border-slate-700">
            <form method="POST" action="proses_edit.php" enctype="multipart/form-data" class="space-y-6">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                
                <!-- Nama Mahasiswa -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Nama Mahasiswa *</label>
                    <input type="text" name="nama_mahasiswa" value="<?php echo htmlspecialchars($data['nama_mahasiswa']); ?>" required 
                           class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                </div>
                
                <!-- NPM -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">NPM *</label>
                    <input type="text" name="npm" value="<?php echo htmlspecialchars($data['npm']); ?>" required 
                           class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                </div>
                
                <!-- Kelas -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Kelas *</label>
                    <input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas']); ?>" required 
                           class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                </div>

                <!-- Status Kehadiran -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Status Kehadiran *</label>
                    <select name="status_kehadiran" required 
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
                        <option value="Hadir" <?php if ($data['status_kehadiran'] == 'Hadir') echo 'selected'; ?>>Hadir</option>
                        <option value="Sakit" <?php if ($data['status_kehadiran'] == 'Sakit') echo 'selected'; ?>>Sakit</option>
                        <option value="Izin" <?php if ($data['status_kehadiran'] == 'Izin') echo 'selected'; ?>>Izin</option>
                    </select>
                </div>
                
                <!-- Bukti Foto Saat Ini -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Bukti Foto Saat Ini</label>
                    <div class="bg-slate-100 dark:bg-slate-700 p-4 rounded-lg">
                        <img src="gambar/<?php echo htmlspecialchars($data['bukti_foto']); ?>" alt="Bukti Foto" class="w-32 h-32 object-cover rounded-lg shadow-md">
                    </div>
                </div>
                
                <!-- Ganti Bukti Foto -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Ganti Bukti Foto</label>
                    <input type="file" name="bukti_foto" accept="image/*"
                           class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                </div>
                
                <!-- Buttons -->
                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-200 shadow-lg hover:shadow-xl">
                        Update Data
                    </button>
                    <a href="index.php" class="flex-1 text-center bg-slate-300 dark:bg-slate-600 hover:bg-slate-400 dark:hover:bg-slate-700 text-slate-900 dark:text-white font-bold py-3 px-6 rounded-lg transition-colors duration-200 shadow-lg hover:shadow-xl">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
    <script>
    (function(){
        const root = document.documentElement;
        const saved = localStorage.getItem('theme');
        if(saved) {
            if(saved === 'dark') root.classList.add('dark');
            else root.classList.remove('dark');
        } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            root.classList.add('dark');
        }

        const btn = document.createElement('button');
        btn.setAttribute('aria-label','Toggle theme');
        btn.innerText = '🌓';
        Object.assign(btn.style, { position: 'fixed', right: '16px', bottom: '16px', padding: '10px', borderRadius: '8px', border: 'none', cursor: 'pointer', zIndex: 9999 });
        function updateBtn(){
            if(document.documentElement.classList.contains('dark')){ btn.style.background = '#e5e7eb'; btn.style.color = '#0b1220'; }
            else { btn.style.background = '#0b1220'; btn.style.color = '#e5e7eb'; }
        }
        btn.addEventListener('click', function(){ const isDark = document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', isDark ? 'dark' : 'light'); updateBtn(); });
        updateBtn();
        document.body.appendChild(btn);
    })();
    </script>
</body>
</html>
