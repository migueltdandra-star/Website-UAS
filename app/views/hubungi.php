<?php
require_once '../app/config/database.php';
global $conn;

// Logika Penanganan Form
if (isset($_POST['kirim_pesan'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    $query = "INSERT INTO pesan_kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Pesan Berhasil Terkirim!');
                window.location.href = 'index.php?page=hubungi'; 
              </script>";
        exit();
    }
}
?>

<div id="hubungi" class="bg-white min-h-screen">
    <style>
        /* Perbaikan utama: Gunakan Flex-Direction Column untuk mobile */
        .contact-wrapper {
            display: flex;
            gap: 40px;
            align-items: flex-start;
            flex-direction: column; /* Default mobile tumpuk ke bawah */
        }

        /* Jika layar lebar (Desktop), balikkan ke samping */
        @media (min-width: 1024px) {
            .contact-wrapper {
                flex-direction: row;
            }
        }

        .contact-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }
        
        /* Input Responsive */
        .input-group {
            width: 100%;
            padding: 18px 25px;
            border-radius: 20px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            font-weight: 600;
            outline: none;
            transition: 0.3s;
        }
        .input-group:focus {
            border-color: #dc2626;
            background: #fff;
        }
    </style>

    <section class="max-w-7xl mx-auto px-6 py-12 lg:py-24">
        <div class="contact-wrapper">
            
            <div class="w-full lg:w-1/2">
                <h1 class="text-4xl lg:text-6xl font-black italic uppercase text-slate-900 leading-tight mb-10">
                    <span class="border-l-8 border-red-600 pl-6">Kontak</span> <br>Kami
                </h1>

                <div class="space-y-4">
                    <a href="https://wa.me/6281368112405" target="_blank" class="contact-card block">
                        <div class="bg-white p-6 rounded-[2.5rem] flex items-center gap-5 border border-slate-100 shadow-sm">
                            <div class="w-14 h-14 bg-[#25d366] rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg shadow-green-200">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase text-slate-400 italic">Whatsapp Official</p>
                                <p class="text-lg font-bold text-slate-800">0813-6811-2405</p>
                            </div>
                        </div>
                    </a>

                    <a href="https://instagram.com/satutanahair.id" target="_blank" class="contact-card block">
                        <div class="bg-white p-6 rounded-[2.5rem] flex items-center gap-5 border border-slate-100 shadow-sm">
                            <div class="w-14 h-14 bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg shadow-red-100">
                                <i class="fab fa-instagram"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase text-slate-400 italic">Instagram</p>
                                <p class="text-lg font-bold text-slate-800">@satutanahair.id</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="w-full lg:w-1/2 bg-white p-8 lg:p-12 rounded-[3.5rem] border border-slate-100 shadow-2xl shadow-slate-100">
                <form action="" method="POST" class="space-y-4">
                    <input type="text" name="nama" placeholder="Nama Lengkap" required class="input-group">
                    <input type="email" name="email" placeholder="Email Aktif" required class="input-group">
                    <textarea name="pesan" placeholder="Ada yang bisa kami bantu?" rows="5" required class="input-group resize-none"></textarea>
                    
                    <button type="submit" name="kirim_pesan" class="w-full bg-red-600 text-white py-5 rounded-2xl font-black uppercase italic tracking-widest shadow-xl shadow-red-200 hover:bg-slate-900 transition-all duration-500 transform hover:-translate-y-1">
                        Kirim Sekarang
                    </button>
                </form>
            </div>

        </div>
    </section>
</div>