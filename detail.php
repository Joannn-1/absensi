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
        echo "<script>alert('Data absensi tidak ditemukan!');window.location='index.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Silakan pilih data absensi terlebih dahulu.');window.location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Absensi - <?php echo htmlspecialchars($data['nama_mahasiswa']); ?></title>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .dark { background-color: #0f172a; color: #e2e8f0; }
        .dark .card { background-color: #1e293b; border-color: #334155; }
        .dark a { color: #60a5fa; }
        .dark a:hover { color: #93c5fd; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 transition-colors duration-300 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-slate-800 dark:to-slate-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <h1 class="text-3xl font-bold">Detail Absensi</h1>
        </div>
    </nav>

    <!-- Detail Container -->
    <div class="max-w-5xl mx-auto px-6 py-8">
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg overflow-hidden border border-slate-200 dark:border-slate-700">
            <div class="grid md:grid-cols-2 gap-8 p-8">
                
                <!-- Gambar Section -->
                <div class="flex flex-col justify-center items-center">
                    <div class="w-full">
                        <img src="gambar/<?php echo htmlspecialchars($data['bukti_foto']); ?>" 
                             alt="Bukti Kehadiran <?php echo htmlspecialchars($data['nama_mahasiswa']); ?>" 
                             class="w-full h-80 object-cover rounded-xl shadow-lg border-4 border-blue-200 dark:border-blue-900">
                        <p class="text-center text-sm text-slate-600 dark:text-slate-400 mt-4 italic">Bukti Foto Kehadiran/Surat</p>
                    </div>
                </div>

                <!-- Info Section -->
                <div class="flex flex-col justify-center space-y-6">
                    <div>
                        <h2 class="text-4xl font-bold text-slate-900 dark:text-white mb-2"><?php echo htmlspecialchars($data['nama_mahasiswa']); ?></h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400">ID Data: <?php echo $data['id']; ?></p>
                    </div>

                    <!-- Status Badge -->
                    <div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Status Kehadiran</p>
                        <?php 
                        $status = htmlspecialchars($data['status_kehadiran']);
                        $badge_colors = [
                            'Hadir' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                            'Sakit' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                            'Izin' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200'
                        ];
                        $badge = $badge_colors[$status] ?? 'bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200';
                        ?>
                        <span class="inline-block px-4 py-2 rounded-full text-lg font-bold <?php echo $badge; ?>">
                            <?php echo $status; ?>
                        </span>
                    </div>

                    <!-- Info Details -->
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wide">NPM</p>
                            <p class="text-xl text-slate-900 dark:text-white font-semibold"><?php echo htmlspecialchars($data['npm']); ?></p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wide">Kelas</p>
                            <p class="text-xl text-slate-900 dark:text-white font-semibold"><?php echo htmlspecialchars($data['kelas']); ?></p>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <a href="index.php" class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 dark:from-blue-500 dark:to-indigo-500 dark:hover:from-blue-600 dark:hover:to-indigo-600 text-white font-bold py-3 px-6 rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl text-center">
                        ← Kembali ke Daftar Absensi
                    </a>
                </div>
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

        const btn = document.createElement('button');
        btn.setAttribute('aria-label','Toggle theme');
        btn.innerText = '🌓';
        Object.assign(btn.style, { position: 'fixed', right: '16px', bottom: '16px', padding: '10px', borderRadius: '8px', border: 'none', cursor: 'pointer', zIndex: 9999 });
        function updateBtn(){
            if(document.documentElement.classList.contains('dark')){ btn.style.background = '#e5e7eb'; btn.style.color = '#0f172a'; }
            else { btn.style.background = '#0f172a'; btn.style.color = '#e5e7eb'; }
        }
        btn.addEventListener('click', function(){ const isDark = document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', isDark ? 'dark' : 'light'); updateBtn(); });
        updateBtn();
        document.body.appendChild(btn);
    })();
    </script>
</body>
</html>
