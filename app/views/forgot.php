<?php
// 1. Koneksi ke Database phpMyAdmin
$host = "localhost";
$user = "root";
$pass = "";
$db   = "koperasi_db";
$conn = mysqli_connect($host, $user, $pass, $db);

$script_alert = "";

// 2. Logika Pengecekan Akun Terdaftar
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['proses_reset'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Query untuk cek apakah email ada di tabel users
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        // JIKA TERDAFTAR: Munculkan notifikasi sukses
        $script_alert = "
            alert('Kode OTP akan diberikan ke email anda untuk pemulihan password.');
            window.location.href = 'index.php?page=login';
        ";
    } else {
        // JIKA TIDAK TERDAFTAR: Munculkan peringatan
        $script_alert = "alert('Maaf, akun dengan email tersebut belum terdaftar di sistem kami.');";
    }
}
?>

<section style="
    min-height: 100vh; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    padding: 24px;
    /* Background Pemandangan & Fauna Indonesia (Harimau Sumatra) */
    background-image: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), 
                      url('https://images.unsplash.com/photo-1502082553048-f009c37129b9?q=80&w=2000'); 
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
">
    <div class="bg-white p-12 rounded-[4rem] shadow-2xl w-full max-w-md border text-center" style="backdrop-filter: blur(10px); background-color: rgba(255, 255, 255, 0.95);">
        
        <h2 class="text-3xl font-black text-red-600 uppercase italic mb-6">Reset Password</h2>
        <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-8 italic">
            Masukkan email terdaftar untuk menerima instruksi reset.
        </p>
        
        <form method="POST" class="space-y-6 font-bold italic text-left">
            <div>
                <label class="text-[10px] ml-2 uppercase text-slate-800">Email Terdaftar</label>
                <input type="email" name="email" placeholder="Ketik Email Terdaftar Anda" required 
                       class="w-full p-5 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-red-600 outline-none transition-all duration-300">
            </div>

            <button type="submit" name="proses_reset" 
                    class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black uppercase tracking-widest shadow-xl hover:bg-red-600 transition-all duration-300">
                Kirim Link Reset
            </button>
        </form>
        
        <div class="mt-8">
            <a href="index.php?page=login" class="text-[10px] font-black text-red-600 uppercase tracking-widest italic border-b-2 border-red-600 pb-1">
                Kembali ke Login
            </a>
        </div>
    </div>

    <?php if ($script_alert != ""): ?>
    <script>
        <?php echo $script_alert; ?>
    </script>
    <?php endif; ?>
</section>