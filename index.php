<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Absensi Mahasiswa UKRI</title>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Dark theme overrides */
        .dark { background-color: #0f172a; color: #e2e8f0; }
        .dark .card { background-color: #1e293b; border-color: #334155; }
        .dark .table { background-color: #1e293b; }
        .dark th { background-color: #0f172a; color: #cbd5e1; border-color: #334155; }
        .dark td { border-color: #334155; color: #e2e8f0; }
        .dark a { color: #60a5fa; }
        .dark a:hover { color: #93c5fd; }
        .dark input, .dark select { background-color: #1e293b; border-color: #475569; color: #e2e8f0; }
        .dark input:focus, .dark select:focus { border-color: #3b82f6; }
        .dark img { filter: brightness(0.95); }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 transition-colors duration-300">
    <!-- Navigation Header -->
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-slate-800 dark:to-slate-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-3xl font-bold">Absensi Praktikum UKRI</h1>
            <a href="tambah.php" class="bg-white text-blue-600 hover:bg-slate-100 px-5 py-2 rounded-lg font-semibold transition-colors duration-200 shadow-md">
                + Tambah Data
            </a>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Search Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-md p-6 mb-8 border border-slate-200 dark:border-slate-700">
            <form action="" method="get" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Cari Data Absensi</label>
                    <input type="text" name="cari" placeholder="Masukkan nama atau NPM..." 
                           class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" 
                           value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
                </div>
                <div class="flex gap-2 items-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:hover:bg-blue-500 text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200 shadow-md">
                        Cari
                    </button>
                    <?php if (isset($_GET['cari'])): ?>
                        <a href="index.php" class="bg-slate-300 dark:bg-slate-600 hover:bg-slate-400 dark:hover:bg-slate-700 text-slate-900 dark:text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-md overflow-hidden border border-slate-200 dark:border-slate-700">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-100 dark:bg-slate-700 border-b-2 border-slate-300 dark:border-slate-600">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-800 dark:text-slate-200">No</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-800 dark:text-slate-200">NPM</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-800 dark:text-slate-200">Nama Mahasiswa</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-800 dark:text-slate-200">Kelas</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-slate-800 dark:text-slate-200">Status</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-slate-800 dark:text-slate-200">Bukti Foto</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-slate-800 dark:text-slate-200">Aksi</th>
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
                $status_colors = [
                    'Hadir' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                    'Sakit' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                    'Izin' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200'
                ];
                $status = htmlspecialchars($row['status_kehadiran']);
                $badge_class = $status_colors[$status] ?? 'bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200';
        ?>
            <tr class="border-b border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                <td class="px-6 py-4 text-sm text-slate-900 dark:text-slate-100"><?php echo $no; ?></td>
                <td class="px-6 py-4 text-sm font-medium text-slate-900 dark:text-slate-100"><?php echo htmlspecialchars($row['npm']); ?></td>
                <td class="px-6 py-4 text-sm text-slate-900 dark:text-slate-100"><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
                <td class="px-6 py-4 text-sm text-slate-900 dark:text-slate-100"><?php echo htmlspecialchars($row['kelas']); ?></td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $badge_class; ?>">
                        <?php echo $status; ?>
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <img src="gambar/<?php echo $row['bukti_foto']; ?>" alt="Bukti Foto" class="w-16 h-16 object-cover rounded-lg shadow-md hover:shadow-lg transition-shadow">
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition-colors duration-200">
                            Edit
                        </a>
                        <a href="detail.php?id=<?php echo $row['id']; ?>" class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition-colors duration-200">
                            Detail
                        </a>
                        <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus data absensi ini?')" class="bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition-colors duration-200">
                            Hapus
                        </a>
                    </div>
                </td>
            </tr>
        
        <?php
                $no++;
            }
        } else {
            echo "<tr><td colspan='7' class='text-center py-8 text-slate-600 dark:text-slate-400'>Data absensi tidak ditemukan.</td></tr>";
        }
        
        ?>
                    </tbody>
                </table>
            </div>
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

        // floating toggle button
        const btn = document.createElement('button');
        btn.setAttribute('aria-label','Toggle theme');
        btn.innerText = '🌓';
        Object.assign(btn.style, {
            position: 'fixed', right: '16px', bottom: '16px', padding: '10px',
            borderRadius: '8px', border: 'none', cursor: 'pointer', zIndex: 9999
        });
        function updateBtn(){
            if(document.documentElement.classList.contains('dark')){
                btn.style.background = '#e5e7eb'; btn.style.color = '#0b1220';
            } else { btn.style.background = '#0b1220'; btn.style.color = '#e5e7eb'; }
        }
        btn.addEventListener('click', function(){
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateBtn();
        });
        updateBtn();
        document.body.appendChild(btn);
    })();
    </script>
</body>
</html>
