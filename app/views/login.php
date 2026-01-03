<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>

<?php if(isset($_SESSION['notif_sukses'])): ?>
    <div class="max-w-md mx-auto mt-4 p-4 bg-green-500 text-white rounded-2xl font-black italic uppercase text-center animate-bounce shadow-lg">
        <?= $_SESSION['notif_sukses']; ?>
        <?php unset($_SESSION['notif_sukses']); ?>
    </div>
<?php endif; ?>

<section class="bg-login min-h-[90vh] flex items-center justify-center px-6">
    <div class="bg-white/95 backdrop-blur-md p-12 rounded-[3.5rem] shadow-2xl w-full max-w-md">
        <h2 class="text-3xl font-black text-red-600 uppercase italic text-center mb-8">Masuk</h2>
        
        <form action="index.php?action=do_login" method="POST" class="space-y-4 font-bold italic">
            <div class="space-y-2">
                <label class="text-[10px] ml-4 uppercase opacity-50">Email Terdaftar</label>
                <input type="email" name="email" placeholder="contoh@email.com" required 
                       class="w-full p-5 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-red-600 outline-none transition">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] ml-4 uppercase opacity-50">Password</label>
                <input type="password" name="pass" placeholder="••••••••" required 
                       class="w-full p-5 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-red-600 outline-none transition">
            </div>
            
            <button type="submit" class="w-full bg-red-600 text-white py-5 rounded-2xl font-black uppercase shadow-xl shadow-red-200 hover:bg-slate-900 transition mt-4">
                Konfirmasi Login
            </button>
            
            <div class="text-center mt-6">
                <a href="index.php?page=forgot" class="text-[10px] uppercase tracking-widest text-slate-400 hover:text-red-600">Lupa Password?</a>
            </div>
        </form>
    </div>
</section>