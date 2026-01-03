<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SATU TANAH AIR | Ekonomi Digital Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; overflow-x: hidden; }
        .nav-fixed { position: sticky; top: 0; z-index: 9999; background: #ffffff !important; border-bottom: 4px solid #ff0000; box-shadow: 0 4px 25px rgba(0,0,0,0.1); }
        
        /* MOBILE MENU LOGIC */
        #mobile-menu {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }
        #mobile-menu.open {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .bg-login { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1534067783941-51c9c23ecefd?q=80&w=2000'); background-size: cover; background-position: center; }
        .bg-register { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1588165171080-c89acfa5ee83?q=80&w=2000'); background-size: cover; background-position: center; }
    </style>
</head>
<body class="bg-white text-slate-900">
    <nav class="nav-fixed py-4 px-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center relative z-[10001] bg-white">
            <a href="index.php?page=home" class="flex items-center gap-4 group">
                <div class="flex flex-col w-12 h-8 shadow-md border border-slate-100 overflow-hidden rounded-sm transition group-hover:scale-110">
                    <div class="bg-[#FF0000] h-1/2 w-full"></div>
                    <div class="bg-[#FFFFFF] h-1/2 w-full"></div>
                </div>
                <div class="flex flex-col leading-none">
                    <span class="font-black text-xl italic tracking-tighter uppercase">SATU <span class="text-red-600">TANAH AIR</span></span>
                    <span class="font-bold text-[8px] tracking-[0.4em] text-slate-400">KOPERASI DIGITAL</span>
                </div>
            </a>

            <div class="hidden lg:flex gap-10 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                <a href="index.php?page=home" class="hover:text-red-600 transition">Beranda</a>
                <a href="index.php?page=about" class="hover:text-red-600 transition">About Us</a>
                <a href="index.php?page=pinjaman" class="hover:text-red-600 transition">Pinjaman</a>
                <a href="index.php?page=simpanan" class="hover:text-red-600 transition">Simpanan</a>
                <a href="index.php?page=hubungi" class="hover:text-red-600 transition">Hubungi Kami</a>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:flex gap-4">
                    <a href="index.php?page=login" class="text-[10px] font-black uppercase py-2 px-4 hover:text-red-600 transition">Masuk</a>
                    <a href="index.php?page=register" class="text-[10px] font-black uppercase bg-red-600 text-white py-3 px-8 rounded-full">Daftar</a>
                </div>
                
                <button onclick="toggleMobileMenu()" class="lg:hidden w-10 h-10 flex items-center justify-center bg-slate-50 rounded-xl text-slate-900 border border-slate-200 shadow-sm">
                    <i id="nav-icon" class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="lg:hidden fixed inset-0 bg-white z-[10000] flex flex-col p-10 pt-24 space-y-6">
            <div class="flex flex-col gap-6 text-sm font-black uppercase tracking-widest text-slate-400">
                <a href="index.php?page=home" onclick="toggleMobileMenu()" class="hover:text-red-600 border-b border-slate-50 pb-4">Beranda</a>
                <a href="index.php?page=about" onclick="toggleMobileMenu()" class="hover:text-red-600 border-b border-slate-50 pb-4">About Us</a>
                <a href="index.php?page=pinjaman" onclick="toggleMobileMenu()" class="hover:text-red-600 border-b border-slate-50 pb-4">Pinjaman</a>
                <a href="index.php?page=simpanan" onclick="toggleMobileMenu()" class="hover:text-red-600 border-b border-slate-50 pb-4">Simpanan</a>
                <a href="index.php?page=hubungi" onclick="toggleMobileMenu()" class="hover:text-red-600 border-b border-slate-50 pb-4">Hubungi Kami</a>
            </div>
            
            <div class="flex flex-col gap-4 pt-6">
                <a href="index.php?page=login" class="w-full text-center py-4 rounded-2xl bg-slate-900 text-white font-black uppercase text-[10px] tracking-widest">Masuk ke Akun</a>
                <a href="index.php?page=register" class="w-full text-center py-4 rounded-2xl bg-red-600 text-white font-black uppercase text-[10px] tracking-widest">Daftar Sekarang</a>
            </div>
        </div>
    </nav>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('nav-icon');
            menu.classList.toggle('open');
            
            if(menu.classList.contains('open')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        }
    </script>
    <main>