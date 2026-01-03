<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user'])) { header("Location: index.php?page=login"); exit(); }

require_once '../app/config/database.php';
global $conn;

$user = $_SESSION['user'];
$id_user = $user['id'];
$nama_user = $user['nama_lengkap'];
$p = $_GET['p'] ?? 'statistik'; 

// Data Keuangan Real-time
$res_simp = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM simpanan WHERE id_user = '$id_user' AND status = 'success'");
$total_aset = mysqli_fetch_assoc($res_simp)['total'] ?? 0;

$res_pinj = mysqli_query($conn, "SELECT SUM(jumlah_pinjaman) as total FROM pinjaman WHERE id_user = '$id_user' AND status = 'approved'");
$total_hutang = mysqli_fetch_assoc($res_pinj)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satu Tanah Air | Premium Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #ffffff; color: #1e293b; overflow-x: hidden; scroll-behavior: smooth; }
        
        /* SIDEBAR TOGGLE */
        #sidebar { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); z-index: 50; }
        @media (max-width: 1024px) {
            #sidebar { transform: translateX(-100%); width: 280px; }
            #sidebar.open { transform: translateX(0); }
            #overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 40; backdrop-filter: blur(4px); }
            #overlay.active { display: block; }
            .main-content { margin-left: 0 !important; }
        }

        .nav-active { background: #ef4444; color: white !important; border-radius: 12px; box-shadow: 0 8px 15px -3px rgba(239, 68, 68, 0.3); }
        
        /* MEMBER CARD PAKSA BG */
        .member-card { 
            background: linear-gradient(135deg, #1e293b 0%, #000000 100%); 
            border-radius: 2.5rem; 
            position: relative; 
            overflow: hidden; 
            aspect-ratio: 16/9; 
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); 
        }
        .card-pattern { position: absolute; inset: 0; opacity: 0.1; background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png'); }
    </style>
</head>
<body class="flex min-h-screen">

    <div id="overlay" onclick="toggleSidebar()"></div>

    <aside id="sidebar" class="w-72 bg-white border-r border-slate-100 flex flex-col fixed h-full shadow-sm">
        <div class="p-8 border-b border-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-6 flex flex-col overflow-hidden rounded border border-slate-100">
                    <div class="bg-red-600 h-1/2"></div><div class="bg-white h-1/2"></div>
                </div>
                <h1 class="font-black text-xl italic tracking-tighter uppercase leading-none">SATU<span class="text-red-600">TANAH AIR</span></h1>
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 p-2"><i class="fas fa-times"></i></button>
        </div>

        <nav class="flex-1 px-4 py-8 space-y-1">
            <a href="index.php?page=dashboard&p=statistik" class="flex items-center gap-4 p-4 text-[10px] font-black uppercase italic tracking-widest <?= $p == 'statistik' ? 'nav-active' : 'text-slate-400 hover:text-red-600' ?>">
                <i class="fas fa-th-large text-base"></i> Dashboard
            </a>
            <a href="index.php?page=dashboard&p=simpanan" class="flex items-center gap-4 p-4 text-[10px] font-black uppercase italic tracking-widest <?= $p == 'simpanan' ? 'nav-active' : 'text-slate-400 hover:text-red-600' ?>">
                <i class="fas fa-wallet text-base"></i> Simpanan
            </a>
            <a href="index.php?page=dashboard&p=pinjaman" class="flex items-center gap-4 p-4 text-[10px] font-black uppercase italic tracking-widest <?= $p == 'pinjaman' ? 'nav-active' : 'text-slate-400 hover:text-red-600' ?>">
                <i class="fas fa-hand-holding-dollar text-base"></i> Pinjaman
            </a>
            <a href="index.php?page=dashboard&p=laporan" class="flex items-center gap-4 p-4 text-[10px] font-black uppercase italic tracking-widest <?= $p == 'laporan' ? 'nav-active' : 'text-slate-400 hover:text-red-600' ?>">
                <i class="fas fa-file-invoice text-base"></i> Laporan
            </a>
        </nav>

        <div class="p-6 border-t border-slate-50">
            <a href="index.php?action=logout" class="flex items-center gap-4 p-4 text-[10px] font-black uppercase text-red-600 bg-red-50 rounded-xl hover:bg-red-600 hover:text-white transition-all">
                <i class="fas fa-power-off"></i> Logout
            </a>
        </div>
    </aside>

    <main class="main-content flex-1 lg:ml-72 transition-all duration-300">
        <header class="bg-white/80 backdrop-blur-md p-4 lg:p-6 flex justify-between items-center border-b border-slate-100 sticky top-0 z-40">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden w-10 h-10 flex items-center justify-center bg-slate-50 rounded-xl text-slate-900 border border-slate-200"><i class="fas fa-bars"></i></button>
                <h2 class="text-[10px] font-black text-slate-400 uppercase italic tracking-widest hidden sm:block">Dashboard / <span class="text-red-600"><?= $p ?></span></h2>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-[10px] font-black text-slate-800 uppercase italic leading-none"><?= $nama_user ?></p>
                    <p class="text-[8px] font-bold text-red-600 uppercase tracking-widest mt-1">ID: STA-<?= str_pad($id_user, 4, '0', STR_PAD_LEFT) ?></p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-white text-xs font-black shadow-lg">
                    <?= substr($nama_user, 0, 1) ?>
                </div>
            </div>
        </header>

        <div class="p-4 lg:p-10">
            <?php if ($p == 'statistik'): ?>
                <div class="max-w-6xl mx-auto space-y-20 pb-20">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                        <div class="member-card p-6 lg:p-10 text-white flex flex-col justify-between group">
                            <div class="card-pattern"></div>
                            <div class="flex justify-between items-start relative z-10">
                                <div>
                                    <h4 class="text-lg lg:text-xl font-black italic uppercase tracking-tighter leading-none">SATU <span class="text-red-600">TANAH AIR</span></h4>
                                    <p class="text-[7px] font-bold uppercase tracking-[0.4em] text-slate-400 mt-1">Elite Digital Card</p>
                                </div>
                                <div class="w-12 h-10 bg-gradient-to-br from-yellow-400 to-amber-600 rounded-lg shadow-xl"></div>
                            </div>
                            <div class="relative z-10">
                                <h3 class="text-xl lg:text-3xl font-black uppercase tracking-widest mb-4 truncate"><?= $nama_user ?></h3>
                                <div class="flex justify-between items-end">
                                    <p class="text-xs lg:text-sm font-mono tracking-[0.3em] text-slate-400">**** **** **** <?= str_pad($id_user, 4, '0', STR_PAD_LEFT) ?></p>
                                    <p class="text-[8px] lg:text-[9px] font-black uppercase italic text-yellow-500">Gold Status</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6">
                            <div class="bg-white p-8 rounded-[2.5rem] border-2 border-slate-50 shadow-sm hover:border-red-600/20 transition duration-500">
                                <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-2 italic">Aset Anda</p>
                                <h3 class="text-3xl font-black italic text-slate-900 leading-none">Rp <?= number_format($total_aset, 0, ',', '.') ?></h3>
                            </div>
                            <div class="bg-red-600 p-8 rounded-[2.5rem] shadow-2xl shadow-red-200 text-white transform hover:-translate-y-1 transition duration-500">
                                <p class="text-[10px] font-black text-red-100 uppercase tracking-widest mb-2 italic">Hutang Aktif</p>
                                <h3 class="text-3xl font-black italic leading-none">Rp <?= number_format($total_hutang, 0, ',', '.') ?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="pt-10 space-y-10">
                        <h2 class="text-3xl font-black italic uppercase text-slate-900 tracking-tighter border-l-8 border-red-600 pl-6">Galeri <span class="text-red-600">Nusantara</span></h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="group overflow-hidden rounded-[3rem] shadow-xl aspect-video bg-slate-100">
                                <img src="https://images.unsplash.com/photo-1555448248-2571daf6344b?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Activity 1">
                            </div>
                            <div class="group overflow-hidden rounded-[3rem] shadow-xl aspect-video bg-slate-100">
                                <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Activity 2">
                            </div>
                            <div class="group overflow-hidden rounded-[3rem] shadow-xl aspect-video bg-slate-100">
                                <img src="https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Activity 3">
                            </div>
                        </div>
                    </div>

                    <div class="py-10 text-center border-t border-slate-100">
                        <p class="text-[9px] font-black text-slate-300 uppercase tracking-[1em]">SATU TANAH AIR © 2026</p>
                    </div>
                </div>
            <?php 
            else:
                $file = "../app/views/dashboard/" . $p . ".php";
                if (file_exists($file)) { include $file; } 
            endif; 
            ?>
        </div>
    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('active');
        }
    </script>
</body>
</html>