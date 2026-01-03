<?php
// 1. Inisialisasi Database & Session
require_once '../app/config/database.php';
global $conn;

if (session_status() === PHP_SESSION_NONE) { session_start(); }
$id_user = $_SESSION['user']['id'];
$nama_user = $_SESSION['user']['nama_lengkap'];

// 2. Logic Ambil Saldo Real-time (Hanya yang statusnya 'success')
function ambilSaldo($conn, $id_user, $jenis) {
    $sql = "SELECT SUM(jumlah) as total FROM simpanan WHERE id_user = '$id_user' AND jenis_simpanan = '$jenis' AND status = 'success'";
    $res = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

$pokok = ambilSaldo($conn, $id_user, 'pokok');
$wajib = ambilSaldo($conn, $id_user, 'wajib');
$berkala = ambilSaldo($conn, $id_user, 'berkala');
$total_aset = $pokok + $wajib + $berkala;

// 3. Query Riwayat Transaksi
$query_history = mysqli_query($conn, "SELECT * FROM simpanan WHERE id_user = '$id_user' ORDER BY tanggal_transaksi DESC");
?>

<style>
    /* LOGO BENDERA INDONESIA (CSS) */
    .flag-container { width: 45px; height: 30px; border: 1px solid #000; display: flex; flex-direction: column; overflow: hidden; }
    .flag-red { background: #FF0000; height: 50%; width: 100%; }
    .flag-white { background: #FFFFFF; height: 50%; width: 100%; }

    /* LAYOUT RESPONSIF UNTUK HP */
    @media (max-width: 768px) {
        .card-grid { grid-template-columns: 1fr !important; }
        .flex-header { flex-direction: column !important; align-items: flex-start !important; }
    }

    /* PDF PRINT ENGINE (SIMETRIS, BERSIH, & TOP) */
    @media print {
        @page { 
            size: A4; 
            margin: 0 !important; /* Hilangkan tulisan localhost & footer browser */
        }
        
        body { margin: 0; padding: 0; background: white !important; -webkit-print-color-adjust: exact; }
        
        /* Sembunyikan elemen dashboard */
        aside, nav, header, .no-print { display: none !important; }
        
        main { margin: 0 !important; padding: 0 !important; width: 100% !important; }

        .print-document {
            display: block !important;
            width: 21cm !important; /* Lebar standar A4 */
            margin: 0 auto !important; /* PAKSA TENGAH (SYMMETRIC) */
            padding: 2cm !important;
            margin-top: -1.3cm !important; /* Tarik konten ke paling atas */
            background: white !important;
            color: black !important;
            box-shadow: none !important;
        }

        .kop-surat {
            border-bottom: 4px solid #000;
            padding-bottom: 15px;
            margin-bottom: 30px;
            display: flex !important;
            justify-content: space-between;
            align-items: center;
        }

        table { border: 1px solid #000 !important; border-collapse: collapse !important; }
        th, td { border: 1px solid #000 !important; padding: 10px !important; }
    }
</style>

<div class="print-document max-w-7xl mx-auto px-4 md:px-10 py-6">
    
    <div class="hidden kop-surat">
        <div class="flex items-center gap-4">
            <div class="flag-container">
                <div class="flag-red"></div>
                <div class="flag-white"></div>
            </div>
            <div>
                <h1 class="text-2xl font-black italic uppercase tracking-tighter">SATU <span class="text-red-600">TANAH AIR</span></h1>
                <p class="text-[8px] font-black uppercase tracking-[0.3em] text-slate-500">Laporan Mutasi Simpanan Resmi | Koperasi Digital Indonesia</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-[8px] font-black uppercase text-slate-400">Dokumen ID:</p>
            <p class="text-xs font-black">STA/SIMP/<?= date('Ymd') ?>/<?= $id_user ?></p>
        </div>
    </div>

    <div class="no-print flex-header flex justify-between items-center mb-10 gap-4">
        <div>
            <h2 class="text-3xl md:text-5xl font-black italic uppercase text-slate-900 tracking-tighter">Simpanan <span class="text-red-600">Saya</span></h2>
            <p class="text-slate-400 text-[10px] font-bold italic uppercase tracking-widest mt-1">Status Keuangan & Aset Digital</p>
        </div>
        <button onclick="window.print()" class="no-print w-full md:w-auto bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase italic tracking-widest hover:bg-red-600 transition shadow-2xl flex items-center justify-center gap-3">
            <i class="fas fa-print"></i> CETAK PDF 
        </button>
    </div>

    <div class="card-grid grid grid-cols-1 md:grid-cols-3 gap-6 mb-12 text-center">
        <div class="bg-white p-8 rounded-[2rem] border-2 border-slate-100 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase italic mb-2">Simpanan Pokok</p>
            <h3 class="text-2xl font-black text-slate-900 italic">Rp <?= number_format($pokok, 0, ',', '.') ?></h3>
        </div>
        <div class="bg-red-600 p-8 rounded-[2rem] shadow-xl text-white">
            <p class="text-[10px] font-black text-red-100 uppercase italic mb-2">Simpanan Wajib</p>
            <h3 class="text-2xl font-black italic">Rp <?= number_format($wajib, 0, ',', '.') ?></h3>
        </div>
        <div class="bg-white p-8 rounded-[2rem] border-2 border-slate-100 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase italic mb-2">Simpanan Berkala</p>
            <h3 class="text-2xl font-black text-slate-900 italic">Rp <?= number_format($berkala, 0, ',', '.') ?></h3>
        </div>
    </div>

    <div class="flex flex-col lg:grid lg:grid-cols-3 gap-10">
        <div class="no-print lg:col-span-1">
            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-slate-50">
                <h4 class="text-lg font-black italic uppercase mb-6 flex items-center gap-3">
                    <span class="w-2 h-6 bg-red-600 rounded-full"></span> Setoran Baru
                </h4>
                
                <div class="bg-slate-50 p-4 rounded-2xl mb-6 border border-slate-100">
                    <p class="text-[8px] font-black text-red-600 uppercase italic mb-1">Tujuan Transfer (SeaBank):</p>
                    <p class="text-sm font-black text-slate-800 tracking-tighter">9012 3456 7890</p>
                    <p class="text-[9px] font-bold text-slate-400 italic uppercase">A/N SATU TANAH AIR</p>
                </div>

                <form action="index.php?action=add_simpanan" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <select name="jenis" class="w-full bg-slate-50 p-4 rounded-xl text-xs font-bold italic outline-none border-none focus:ring-2 focus:ring-red-600 transition">
                        <option value="pokok">Pokok</option>
                        <option value="wajib">Wajib</option>
                        <option value="berkala">Berkala</option>
                    </select>
                    <input type="number" name="amount" required placeholder="Nominal" class="w-full bg-slate-50 p-4 rounded-xl text-xs font-bold italic border-none outline-none focus:ring-2 focus:ring-red-600 transition">
                    
                    <div>
                        <label class="text-[9px] font-black uppercase text-slate-400 italic mb-2 block ml-2">Upload Bukti Transfer</label>
                        <input type="file" name="bukti" required class="w-full text-[10px] text-slate-400 bg-slate-50 p-3 rounded-xl outline-none">
                    </div>

                    <button type="submit" class="w-full bg-red-600 text-white py-5 rounded-xl font-black uppercase text-[10px] italic shadow-lg shadow-red-200 hover:bg-slate-900 transition duration-300">Konfirmasi Transaksi</button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-50 overflow-hidden print:border-none">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 print:bg-gray-100">
                        <tr class="text-[10px] font-black uppercase text-slate-400 border-b border-slate-100 print:text-black">
                            <th class="p-6">Tanggal</th>
                            <th class="p-6 text-center">Layanan & Status</th>
                            <th class="p-6 text-right pr-10">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs font-bold italic">
                        <?php if(mysqli_num_rows($query_history) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query_history)): ?>
                                <tr class="border-b border-slate-50 print:border-gray-300">
                                    <td class="p-6 text-slate-400 print:text-black"><?= date('d/m/Y', strtotime($row['tanggal_transaksi'])) ?></td>
                                    <td class="p-6 text-center">
                                        <span class="block text-slate-800 uppercase font-black">Setoran <?= $row['jenis_simpanan'] ?></span>
                                        <span class="text-[8px] uppercase font-black <?= $row['status'] == 'success' ? 'text-green-600' : 'text-orange-500' ?>">
                                            [<?= $row['status'] == 'success' ? 'Berhasil' : 'Pending' ?>]
                                        </span>
                                    </td>
                                    <td class="p-6 text-right pr-10 <?= $row['status'] == 'success' ? 'text-green-600' : 'text-slate-300' ?>">
                                        + <?= number_format($row['jumlah'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <tr class="bg-slate-900 text-white print:bg-gray-100 print:text-black font-black">
                                <td colspan="2" class="p-6 text-right uppercase italic text-[10px] tracking-widest">Total Aset Terverifikasi:</td>
                                <td class="p-6 text-right pr-10 text-lg">Rp <?= number_format($total_aset, 0, ',', '.') ?></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="p-20 text-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-folder-open text-slate-200 text-2xl"></i>
                                    </div>
                                    <h4 class="text-[10px] font-black italic uppercase text-slate-400 tracking-widest">Belum Ada Riwayat Transaksi</h4>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="hidden print:grid grid-cols-2 mt-20 text-center italic font-bold text-xs">
                <div class="flex flex-col items-center">
                    <p class="mb-20">Verifikasi Sistem,</p>
                    <p class="border-b border-black w-48 pb-1 uppercase">SATU TANAH AIR</p>
                </div>
                <div class="flex flex-col items-center">
                    <p class="mb-20">Tanda Tangan Anggota,</p>
                    <p class="border-b border-black w-48 pb-1 uppercase"><?= $nama_user ?></p>
                </div>
            </div>
        </div>
    </div>
</div>