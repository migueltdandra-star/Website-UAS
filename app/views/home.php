<section class="relative h-[90vh] flex items-center justify-center overflow-hidden">
    <img src="https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?q=80&w=2000" class="absolute inset-0 w-full h-full object-cover" alt="Hero">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative z-10 text-center px-4">
        <h1 class="text-white text-7xl lg:text-[120px] font-black uppercase italic leading-[0.8] mb-8">Indonesia <br><span class="text-red-600">Berdaya.</span></h1>
        <p class="text-white/80 text-lg lg:text-xl font-medium italic max-w-3xl mx-auto mb-10">Membangun ekonomi kerakyatan melalui sistem koperasi digital yang transparan dan aman.</p>
    </div>
</section>

<section class="py-32 bg-white px-6">
    <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-20 items-center">
        <div class="relative">
            <img src="https://images.unsplash.com/photo-1555448248-2571daf6344b?q=80&w=1200" class="rounded-[4rem] shadow-2xl" alt="Culture">
            <div class="absolute -bottom-10 -right-10 bg-red-600 text-white p-10 rounded-full shadow-2xl hidden lg:block">
                <span class="text-4xl font-black italic">2026</span>
            </div>
        </div>
        <div>
            <h2 class="text-5xl font-black uppercase italic text-slate-900 mb-8 leading-tight">Mewarisi Semangat <span class="text-red-600">Gotong Royong.</span></h2>
            <p class="text-slate-500 text-lg leading-relaxed italic mb-8">Koperasi bukan hanya soal uang, tapi soal kebersamaan. Satu Tanah Air hadir mengonversi nilai luhur bangsa ke dalam genggaman digital Anda.</p>
        </div>
    </div>
</section>

<section id="produk" class="py-32 bg-slate-50 px-6">
    <div class="max-w-7xl mx-auto text-center mb-20">
        <h2 class="text-5xl font-black uppercase italic mb-4">Layanan <span class="text-red-600">Terbaik.</span></h2>
        <p class="text-slate-400 font-bold uppercase tracking-widest text-xs italic italic">Didesain khusus untuk kebutuhan finansial Anda</p>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php 
        $services = [
            ['icon' => 'fa-seedling', 'title' => 'Modal UMKM', 'desc' => 'Pinjaman bunga rendah untuk pedagang kecil.'],
            ['icon' => 'fa-piggy-bank', 'title' => 'Simpanan Pokok', 'desc' => 'Awal keanggotaan dengan bagi hasil adil.'],
            ['icon' => 'fa-graduation-cap', 'title' => 'Dana Pendidikan', 'desc' => 'Bantuan biaya sekolah masa depan anak.'],
            ['icon' => 'fa-shield-heart', 'title' => 'Asuransi Jiwa', 'desc' => 'Perlindungan bagi seluruh anggota keluarga.'],
        ];
        foreach($services as $s): ?>
        <div class="bg-white p-10 rounded-[3rem] shadow-xl border border-slate-100 group">
            <div class="w-16 h-16 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center text-2xl mb-8 group-hover:bg-red-600 group-hover:text-white transition">
                <i class="fas <?php echo $s['icon']; ?>"></i>
            </div>
            <h4 class="font-black text-xl italic mb-4"><?php echo $s['title']; ?></h4>
            <p class="text-slate-500 text-sm italic"><?php echo $s['desc']; ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="py-32 bg-red-600 relative overflow-hidden text-center">
    <div class="max-w-5xl mx-auto px-6 relative z-10">
        <i class="fas fa-quote-left text-white/30 text-6xl mb-10"></i>
        <h2 class="text-white text-3xl lg:text-5xl font-black italic mb-10">"Kedaulatan ekonomi Indonesia tidak akan tercapai tanpa kemandirian finansial rakyatnya sendiri."</h2>
        <p class="text-white/70 font-bold uppercase tracking-[0.4em] text-xs">- Dewan Pembina Satu Tanah Air</p>
    </div>
</section>