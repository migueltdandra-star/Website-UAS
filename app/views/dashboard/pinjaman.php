<?php
// 1. Inisialisasi Database & Session
require_once '../app/config/database.php';
global $conn;

if (session_status() === PHP_SESSION_NONE) { session_start(); }
$id_user = $_SESSION['user']['id'];
$nama_user = $_SESSION['user']['nama_lengkap'];

// 2. Logic Ambil Total Pinjaman Real-time (Hanya status 'approved')
function ambilTotalPinjaman($conn, $id_user, $jenis) {
    $sql = "SELECT SUM(jumlah_pinjaman) as total FROM pinjaman WHERE id_user = '$id_user' AND jenis_pinjaman = '$jenis' AND status = 'approved'";
    $res = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}

$modal_kerja = ambilTotalPinjaman($conn, $id_user, 'modal_kerja');
$serbaguna = ambilTotalPinjaman($conn, $id_user, 'serbaguna');
$total_pinjaman_aktif = $modal_kerja + $serbaguna;

// 3. Query Riwayat Pinjaman
$query_history = mysqli_query($conn, "SELECT * FROM pinjaman WHERE id_user = '$id_user' ORDER BY tanggal_pengajuan DESC");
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

    /* PDF PRINT ENGINE (SIMETRIS & TOP) */
    @media print {
        @page { size: A4; margin: 0 !important; }
        body { margin: 0; padding: 0; background: white !important; -webkit-print-color-adjust: exact; }
        aside, nav, header, .no-print { display: none !important; }
        main { margin: 0 !important; padding: 0 !important; width: 100% !important; }
        .print-document {
            display: block !important;
            width: 21cm !important;
            margin: 0 auto !important; /* PAKSA TENGAH (SYMMETRIC) */
            padding: 2cm !important;
            margin-top: -1.3cm !important;
            background: white !important;
            color: black !important;
        }
        .kop-surat { border-bottom: 4px solid #000; padding-bottom: 15px; margin-bottom: 30px; display: flex !important; justify-content: space-between; align-items: center; }
        table { border: 1px solid #000 !important; border-collapse: collapse !important; width: 100%; }
        th, td { border: 1px solid #000 !important; padding: 10px !important; }
    }
</style>

<div class="print-document max-w-7xl mx-auto px-4 md:px-10 py-6">
    <div class="hidden kop-surat">
        <div class="flex items-center gap-4">
            <div class="flag-container"><div class="flag-red"></div><div class="flag-white"></div></div>
            <div>
                <h1 class="text-2xl font-black italic uppercase tracking-tighter">SATU <span class="text-red-600">TANAH AIR</span></h1>
                <p class="text-[8px] font-black uppercase tracking-[0.3em] text-slate-500">Laporan Kontrak Pinjaman Resmi | Koperasi Digital Indonesia</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-[8px] font-black uppercase text-slate-400">Dokumen ID:</p>
            <p class="text-xs font-black">STA/PINJ/<?= date('Ymd') ?>/<?= $id_user ?></p>
        </div>
    </div>

    <div class="no-print flex-header flex justify-between items-center mb-10 gap-4">
        <div>
            <h2 class="text-3xl md:text-5xl font-black italic uppercase text-slate-900 tracking-tighter">Pinjaman <span class="text-red-600">Saya</span></h2>
            <p class="text-slate-400 text-[10px] font-bold italic uppercase tracking-widest mt-1">Fasilitas Kredit & Modal Kerja</p>
        </div>
        <button onclick="window.print()" class="no-print w-full md:w-auto bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase italic tracking-widest hover:bg-red-600 transition shadow-2xl flex items-center justify-center gap-3">
            <i class="fas fa-print"></i> CETAK PDF
        </button>
    </div>

    <div class="card-grid grid grid-cols-1 md:grid-cols-2 gap-6 mb-12 text-center">
        <div class="bg-white p-8 rounded-[2rem] border-2 border-slate-100 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase italic mb-2">Limit Kredit Tersedia</p>
            <h3 class="text-2xl font-black text-slate-900 italic">Rp <?= number_format(50000000 - $total_pinjaman_aktif, 0, ',', '.') ?></h3>
        </div>
        <div class="bg-red-600 p-8 rounded-[2rem] shadow-xl text-white">
            <p class="text-[10px] font-black text-red-100 uppercase italic mb-2">Pinjaman Berjalan</p>
            <h3 class="text-2xl font-black italic">Rp <?= number_format($total_pinjaman_aktif, 0, ',', '.') ?></h3>
        </div>
    </div>

    <div class="flex flex-col lg:grid lg:grid-cols-3 gap-10">
        <div class="no-print lg:col-span-1">
            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-slate-50">
                <h4 class="text-lg font-black italic uppercase mb-6 flex items-center gap-3">
                    <span class="w-2 h-6 bg-red-600 rounded-full"></span> Ajukan Kredit
                </h4>
                
                <form action="index.php?action=add_pinjaman" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <select name="jenis" class="w-full bg-slate-50 p-4 rounded-xl text-xs font-bold italic outline-none border-none focus:ring-2 focus:ring-red-600 transition">
                        <option value="modal_kerja">Modal Kerja</option>
                        <option value="serbaguna">Serbaguna</option>
                    </select>

                    <div class="space-y-2">
                        <p class="text-[9px] font-black text-slate-400 uppercase italic ml-2">Detail Rekening:</p>
                        <select name="bank" class="w-full bg-slate-50 p-4 rounded-xl text-xs font-bold italic outline-none">
                            <option value="SEABANK">SeaBank</option>
                            <option value="BCA">BCA</option>
                            <option value="MANDIRI">Mandiri</option>
                        </select>
                        <input type="text" name="nomor_rekening" required placeholder="Nomor Rekening Anda" class="w-full bg-slate-50 p-4 rounded-xl text-xs font-bold italic outline-none">
                    </div>

                    <input type="number" name="amount" required placeholder="Nominal Pinjaman" class="w-full bg-slate-50 p-4 rounded-xl text-xs font-bold italic outline-none">
                    
                    <select name="tenor" class="w-full bg-slate-50 p-4 rounded-xl text-xs font-bold italic outline-none">
                        <option value="6">6 Bulan</option>
                        <option value="12">12 Bulan</option>
                    </select>

                    <div>
                        <label class="text-[9px] font-black uppercase text-slate-400 italic mb-2 block ml-2">Upload Foto KTP</label>
                        <input type="file" name="bukti" required class="w-full text-[10px] text-slate-400 bg-slate-50 p-3 rounded-xl">
                    </div>

                    <button type="submit" class="w-full bg-red-600 text-white py-5 rounded-xl font-black uppercase text-[10px] italic shadow-lg hover:bg-slate-900 transition">Kirim Pengajuan</button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-50 overflow-hidden print:border-none">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 print:bg-gray-100">
                        <tr class="text-[10px] font-black uppercase text-slate-400 border-b border-slate-100 print:text-black">
                            <th class="p-6">Detail & Rekening</th>
                            <th class="p-6 text-center">Status</th>
                            <th class="p-6 text-right pr-10">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs font-bold italic">
                        <?php if(mysqli_num_rows($query_history) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query_history)): ?>
                                <tr class="border-b border-slate-50 print:border-gray-300">
                                    <td class="p-6">
                                        <span class="block text-slate-900 uppercase font-black"><?= str_replace('_', ' ', $row['jenis_pinjaman']) ?></span>
                                        <span class="text-[9px] text-slate-400 italic"><?= $row['bank'] ?> - <?= $row['nomor_rekening'] ?></span>
                                    </td>
                                    <td class="p-6 text-center">
                                        <span class="px-3 py-1 rounded-full text-[8px] uppercase font-black <?= $row['status'] == 'approved' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' ?>">
                                            <?= $row['status'] ?>
                                        </span>
                                    </td>
                                    <td class="p-6 text-right pr-10">Rp <?= number_format($row['jumlah_pinjaman'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="p-20 text-center uppercase text-[10px] font-black text-slate-300 italic tracking-[0.3em]">Belum Ada Pengajuan</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="hidden print:grid grid-cols-2 mt-20 text-center italic font-bold text-xs">
                <div class="flex flex-col items-center">
                    <p class="mb-20">Verifikator Koperasi,</p>
                    <p class="border-b border-black w-48 pb-1 uppercase">SATU TANAH AIR</p>
                </div>
                <div class="flex flex-col items-center">
                    <p class="mb-20">Anggota Penerima,</p>
                    <p class="border-b border-black w-48 pb-1 uppercase"><?= $nama_user ?></p>
                </div>
            </div>
        </div>
    </div>
</div>