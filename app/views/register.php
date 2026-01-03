<section class="bg-register min-h-[90vh] flex items-center justify-center px-6 py-20">
    <div class="bg-white/95 backdrop-blur-md p-12 rounded-[4rem] shadow-2xl w-full max-w-md">
        <h2 class="text-3xl font-black text-red-600 uppercase italic text-center mb-10">Daftar</h2>
        
        <form action="index.php?action=do_register" method="POST" class="space-y-4 font-bold italic">
            <input type="text" name="nama" placeholder="Nama Lengkap (Sesuai KTP)" required 
                   class="w-full p-5 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-red-600 outline-none transition">
            
            <input type="number" name="nik" placeholder="NIK (16 Digit Wajib)" required 
                   class="w-full p-5 bg-slate-50 rounded-2xl border-none shadow-inner focus:ring-2 focus:ring-red-600 outline-none transition">
            
            <input type="email" name="email" placeholder="Email Aktif" required 
                   class="w-full p-5 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-red-600 outline-none transition">
            
            <input type="password" name="pass" placeholder="Buat Password" required 
                   class="w-full p-5 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-red-600 outline-none transition">
            
            <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black uppercase tracking-widest shadow-2xl hover:bg-red-600 transition mt-4">
                Proses Pendaftaran
            </button>
        </form>
        
        <p class="text-center text-[10px] text-slate-400 mt-8 font-bold uppercase tracking-widest italic leading-relaxed">
            Dengan mendaftar, Anda menyetujui <br> <span class="text-red-600 italic">Syarat & Ketentuan</span> Satu Tanah Air.
        </p>
    </div>
    
</section>