<?php
// 1. Inisialisasi Database & Session
require_once '../app/config/database.php';
global $conn;

if (session_status() === PHP_SESSION_NONE) { session_start(); }
$id_user = $_SESSION['user']['id'];
$nama_user = $_SESSION['user']['nama_lengkap'];

// 2. Logic Ambil Data Ringkasan (Identik dengan Simpanan & Pinjaman)
$res_simp = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM simpanan WHERE id_user = '$id_user' AND status = 'success'");
$total_aset = mysqli_fetch_assoc($res_simp)['total'] ?? 0;

$res_pinj = mysqli_query($conn, "SELECT SUM(jumlah_pinjaman) as total FROM pinjaman WHERE id_user = '$id_user' AND status = 'approved'");
$total_hutang = mysqli_fetch_assoc($res_pinj)['total'] ?? 0;

// 3. Query Riwayat Terpadu
$query_riwayat_simpanan = mysqli_query($conn, "SELECT * FROM simpanan WHERE id_user = '$id_user' ORDER BY tanggal_transaksi DESC LIMIT 5");
$query_riwayat_pinjaman = mysqli_query($conn, "SELECT * FROM pinjaman WHERE id_user = '$id_user' ORDER BY tanggal_pengajuan DESC LIMIT 5");
?>

<style>
    /* LOGO BENDERA INDONESIA (Identik Simpanan) */
    .flag-container { width: 45px; height: 30px; border: 1px solid #000; display: flex; flex-direction: column; overflow: hidden; }
    .flag-red { background: #FF0000; height: 50%; width: 100%; }
    .flag-white { background: #FFFFFF; height: 50%; width: 100%; }

    /* PDF PRINT ENGINE (SYMMETRIC & CLEAN) */
    @media print {
        @page { size: A4; margin: 0 !important; }
        body { margin: 0; padding: 0; background: white !important; -webkit-print-color-adjust: exact; }
        aside, nav, header, .no-print { display: none !important; }
        main { margin: 0 !important; padding: 0 !important; width: 100% !important; }

        .print-document {
            display: block !important;
            width: 21cm !important;
            margin: 0 auto !important;
            padding: 2cm !important;
            margin-top: -1.3cm !important;
            background: white !important;
        }

        .kop-surat {
            border-bottom: 4px solid #000;
            padding-bottom: 15px;
            margin-bottom: 30px;
            display: flex !important;
            justify-content: space-between;
            align-items: center;
        }

        table { width: 100% !important; border: 1px solid #000 !important; border-collapse: collapse !important; margin-bottom: 20px; }
        th, td { border: 1px solid #000 !important; padding: 10px !important; }
    }

    /* WEB UI (Identik Simpanan) */
    .card-status { border-radius: 2.5rem; padding: 2.5rem; text-align: center; border: 2px solid #f1f5f9; transition: all 0.3s ease; }
</style>

<div class="print-document max-w-7xl mx-auto px-4 md:px-10 py-6">
    
    <div class="hidden kop-surat">
        <div class="flex items-center gap-4">
            <div class="flag-container"><div class="flag-red"></div><div class="flag-white"></div></div>
            <div>
                <h1 class="text-2xl font-black italic uppercase tracking-tighter">SATU <span class="text-red-600">TANAH AIR</span></h1>
                <p class="text-[8px] font-black uppercase tracking-[0.3em] text-slate-500">Laporan Keuangan Terpadu Resmi | Koperasi Digital Indonesia</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-[8px] font-black uppercase text-slate-400">Dokumen ID:</p>
            <p class="text-xs font-black italic">STA/REPORT/<?= date('Ymd') ?>/<?= $id_user ?></p>
        </div>
    </div>

    <div class="no-print flex justify-between items-center mb-10">
        <div>
            <h2 class="text-4xl font-black italic uppercase text-slate-900 tracking-tighter">Laporan <span class="text-red-600">Terpadu</span></h2>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">Rekapitulasi Simpanan & Pinjaman Anggota</p>
        </div>
        <button onclick="window.print()" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase italic tracking-widest hover:bg-red-600 transition shadow-2xl flex items-center gap-3">
            <i class="fas fa-print"></i> CETAK LAPORAN 
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12 no-print">
        <div class="card-status bg-white shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase italic mb-2">Total Aset Simpanan</p>
            <h3 class="text-3xl font-black text-slate-900 italic">Rp <?= number_format($total_aset, 0, ',', '.') ?></h3>
        </div>
        <div class="card-status bg-red-600 text-white shadow-xl">
            <p class="text-[10px] font-black text-red-100 uppercase italic mb-2">Total Hutang Berjalan</p>
            <h3 class="text-3xl font-black italic">Rp <?= number_format($total_hutang, 0, ',', '.') ?></h3>
        </div>
    </div>

    <div class="mb-10">
        <h4 class="text-xs font-black uppercase mb-4 tracking-widest flex items-center gap-2">
            <span class="w-1 h-4 bg-red-600"></span> Mutasi Simpanan Terakhir
        </h4>
        <table class="w-full text-left">
            <thead class="bg-slate-50 print:bg-gray-100">
                <tr class="text-[10px] font-black uppercase">
                    <th class="p-4">Tanggal</th>
                    <th class="p-4 text-center">Layanan</th>
                    <th class="p-4 text-right">Nominal</th>
                </tr>
            </thead>
            <tbody class="text-[11px] font-bold italic">
                <?php while($row = mysqli_fetch_assoc($query_riwayat_simpanan)): ?>
                <tr>
                    <td class="p-4"><?= date('d/m/Y', strtotime($row['tanggal_transaksi'])) ?></td>
                    <td class="p-4 text-center uppercase">Setoran <?= $row['jenis_simpanan'] ?></td>
                    <td class="p-4 text-right">+ <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="mb-12">
        <h4 class="text-xs font-black uppercase mb-4 tracking-widest flex items-center gap-2">
            <span class="w-1 h-4 bg-slate-900"></span> Riwayat Pinjaman Aktif
        </h4>
        <table class="w-full text-left">
            <thead class="bg-slate-50 print:bg-gray-100">
                <tr class="text-[10px] font-black uppercase">
                    <th class="p-4">Tanggal</th>
                    <th class="p-4 text-center">Produk</th>
                    <th class="p-4 text-right">Plafon</th>
                </tr>
            </thead>
            <tbody class="text-[11px] font-bold italic">
                <?php while($row = mysqli_fetch_assoc($query_riwayat_pinjaman)): ?>
                <tr>
                    <td class="p-4"><?= date('d/m/Y', strtotime($row['tanggal_pengajuan'])) ?></td>
                    <td class="p-4 text-center uppercase"><?= str_replace('_', ' ', $row['jenis_pinjaman']) ?></td>
                    <td class="p-4 text-right">Rp <?= number_format($row['jumlah_pinjaman'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="hidden print:grid grid-cols-2 mt-20 text-center italic font-bold text-xs">
        <div>
            <p class="mb-20 uppercase text-slate-400">Verifikator Sistem,</p>
            <p class="border-b-2 border-black w-48 mx-auto pb-1 uppercase">SATU TANAH AIR</p>
        </div>
        <div>
            <p class="mb-20 uppercase text-slate-400">Tanda Tangan Anggota,</p>
            <p class="border-b-2 border-black w-48 mx-auto pb-1 uppercase"><?= $nama_user ?></p>
        </div>
    </div>
</div>