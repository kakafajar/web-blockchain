<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KaryaController extends Controller
{
    /**
     * Tampilkan daftar karya milik user yang sedang login (Dashboard).
     */
    public function index()
    {
        // Mengambil semua karya milik user yang sedang login dengan relasi user ter-load
        $karyas = Karya::with('user')->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Mengambil semua karya dari user lain yang sudah di-minting untuk Marketplace
        $marketplaceKaryas = Karya::with('user')->where('user_id', '!=', Auth::id())
            ->where('status', 'Minted')
            ->orderBy('created_at', 'desc')
            ->get();

        // Mengambil ID karya-karya yang lisensinya sudah dibeli oleh user ini
        $purchasedLicenseKaryaIds = Auth::user()->purchasedLicenses()->pluck('karya_id')->toArray();

        // Mengambil seluruh lisensi yang telah dibeli oleh user login beserta relasi karya dan kreatornya
        $purchasedLicenses = Auth::user()->purchasedLicenses()->with('karya.user')->get();

        // Menghitung total pendapatan royalti dinamis milik user login (dari pembelian karya dia oleh user lain)
        $dynamicRoyalti = \App\Models\PurchasedLicense::whereHas('karya', function($q) {
            $q->where('user_id', Auth::id());
        })->sum('price');

        // Total royalti dihitung dari pendapatan dinamis riil (dimulai dari 0)
        $totalRoyalti = $dynamicRoyalti;

        // Mengembalikan view dashboard dengan data-data di atas
        return view('dashboard', compact('karyas', 'marketplaceKaryas', 'purchasedLicenseKaryaIds', 'purchasedLicenses', 'totalRoyalti'));
    }

    /**
     * Tampilkan form pendaftaran karya HKI baru.
     */
    public function create()
    {
        return view('karya.create');
    }

    /**
     * Proses penyimpanan pendaftaran karya baru dengan validasi ketat sesuai flowchart.
     */
    public function store(Request $request)
    {
        // 1. FORM INPUT & VALIDASI:
        // Memastikan inputan dari user memenuhi kriteria tipe data dan wajib diisi
        $request->validate([
            'judul' => 'required|string|max:255',
            'jenis_karya' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'file_karya' => 'required|file|max:20480', // Maksimal 20MB
            'klausul_lisensi' => 'required|string',
        ], [
            'judul.required' => 'Judul karya wajib diisi.',
            'jenis_karya.required' => 'Jenis karya wajib dipilih.',
            'deskripsi.required' => 'Deskripsi karya wajib diisi.',
            'file_karya.required' => 'File karya wajib diunggah.',
            'file_karya.max' => 'Ukuran file karya maksimal adalah 20MB.',
            'klausul_lisensi.required' => 'Klausul lisensi wajib diisi.',
        ]);

        // Mengambil file dari request
        $file = $request->file('file_karya');

        // 2. HASHING FILE (SHA-256):
        // Menghitung hash SHA-256 dari file menggunakan fungsi hash_file().
        // Ini adalah sidik jari digital unik yang berfungsi sebagai alat bukti elektronik sah (UU ITE).
        $fileHash = hash_file('sha256', $file->getRealPath());

        // 3. GERBANG LOGIKA 1 - CEK DUPLIKASI HASH (Perlindungan Preventif):
        // Memeriksa ke database apakah hash file ini sudah pernah terdaftar sebelumnya.
        $duplicateHashExists = Karya::where('file_hash', $fileHash)->exists();

        if ($duplicateHashExists) {
            // Jika hash sudah ada, proses dihentikan dan kembali ke form dengan pesan error
            return redirect()->back()
                ->withInput()
                ->withErrors(['file_karya' => 'Pendaftaran Ditolak: Karya Sudah Terdaftar di Sistem!']);
        }

        // 4. VERIFIKASI SUBSTANTIF & FILTER ORISINALITAS (Pencegahan GIGO - Kasus Ardneks vs Twisted Vacancy):
        // Memeriksa kemiripan judul dengan membandingkan judul inputan terhadap judul yang sudah ada di database.
        // Kita menggunakan query LIKE untuk mendeteksi kemiripan substring dua arah.
        $judulInput = $request->judul;
        
        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $plagiarismDetected = Karya::where('judul', 'like', '%' . $judulInput . '%')
                ->orWhereRaw('? LIKE "%" || judul || "%"', [$judulInput])
                ->exists();
        } else {
            $plagiarismDetected = Karya::where('judul', 'like', '%' . $judulInput . '%')
                ->orWhereRaw('? LIKE CONCAT("%", judul, "%")', [$judulInput])
                ->exists();
        }

        if ($plagiarismDetected) {
            // Jika terdeteksi kemiripan judul, proses dihentikan dan kembali ke form dengan pesan error
            return redirect()->back()
                ->withInput()
                ->withErrors(['judul' => 'Notifikasi Pelanggaran: Terdeteksi Kemiripan Substansial dengan Karya Lain!']);
        }

        // Simpan file fisik karya ke storage lokal (storage/app/public/karyas)
        $filePath = $file->store('karyas', 'public');

        // 5. PENYIMPANAN DATA (Lolos Verifikasi):
        // Jika lolos kedua pengecekan di atas, simpan data ke database tabel karyas
        $karya = Karya::create([
            'user_id' => Auth::id(), // Mengaitkan dengan ID user yang sedang login
            'judul' => $judulInput,
            'jenis_karya' => $request->jenis_karya,
            'deskripsi' => $request->deskripsi,
            'file_hash' => $fileHash,
            'file_path' => $filePath,
            'status' => 'Verified', // Status awal diset 'Verified' karena telah lolos verifikasi substantif
            'klausul_lisensi' => $request->klausul_lisensi,
        ]);

        // Setelah sukses menyimpan, redirect user ke halaman minting (karya.mint) dengan membawa ID karya tersebut
        return redirect()->route('karya.mint', $karya->id)
            ->with('success', 'Karya berhasil terverifikasi secara substantif! Silakan lanjutkan ke proses Minting Blockchain.');
    }

    /**
     * Tampilkan halaman minting karya HKI.
     */
    public function mint($id)
    {
        // Cari karya berdasarkan ID
        $karya = Karya::findOrFail($id);

        // Memastikan karya tersebut adalah milik user yang sedang login (akses kontrol)
        if ($karya->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk karya ini.');
        }

        // Tampilkan halaman minting
        return view('karya.mint', compact('karya'));
    }

    /**
     * Proses simulasi minting blockchain (Simulated Web3 Minting).
     */
    public function processMint(Request $request, $id)
    {
        // Cari karya berdasarkan ID
        $karya = Karya::findOrFail($id);

        // Memastikan karya milik user yang sedang login
        if ($karya->user_id !== Auth::id()) {
            return response()->json(['error' => 'Akses ditolak.'], 403);
        }

        // Validasi alamat wallet dan signature_image
        $request->validate([
            'wallet_address' => 'required|string|regex:/^0x[a-fA-F0-9]{40}$/',
            'signature_image' => 'required|string', // Base64 signature image
        ], [
            'wallet_address.required' => 'Alamat wallet Crypto wajib diisi.',
            'wallet_address.regex' => 'Format alamat wallet tidak valid (Harus diawali 0x dan 40 karakter heksadesimal).',
            'signature_image.required' => 'Tanda tangan digital Anda wajib dibubuhkan.',
        ]);

        // Simulasi pembuatan IPFS Hash (CID v0) menggunakan string acak base58
        $ipfsHash = 'Qm' . Str::random(44);

        // Simulasi pembuatan Hash Transaksi Blockchain (Ethereum/EVM Tx Hash)
        $txHash = '0x' . bin2hex(random_bytes(32));

        // Update data karya di database
        $karya->update([
            'wallet_address' => $request->wallet_address,
            'signature_image' => $request->signature_image,
            'ipfs_hash' => $ipfsHash,
            'tx_hash' => $txHash,
            'status' => 'Minted', // Ubah status menjadi 'Minted' setelah proses blockchain sukses
        ]);

        // Kembalikan response JSON sukses untuk keperluan animasi di frontend
        return response()->json([
            'success' => true,
            'message' => 'Token HKI berhasil di-minting ke Blockchain!',
            'ipfs_hash' => $ipfsHash,
            'tx_hash' => $txHash,
            'redirect_url' => route('dashboard')
        ]);
    }

    /**
     * Proses simulasi pembelian lisensi karya (simulated license purchase).
     */
    public function buyLicense(Request $request, $id)
    {
        $karya = Karya::findOrFail($id);

        // Pastikan karya sudah minted (tersertifikasi)
        if ($karya->status !== 'Minted') {
            return response()->json(['error' => 'Karya belum tersertifikasi on-chain.'], 400);
        }

        // Tidak boleh membeli lisensi karya sendiri
        if ($karya->user_id === Auth::id()) {
            return response()->json(['error' => 'Anda tidak bisa membeli lisensi karya Anda sendiri.'], 400);
        }

        // Coba validasi wallet address pembeli
        $request->validate([
            'wallet_address' => 'required|string|regex:/^0x[a-fA-F0-9]{40}$/',
        ], [
            'wallet_address.required' => 'Alamat wallet pembeli wajib diisi untuk otorisasi smart contract.',
            'wallet_address.regex' => 'Format alamat wallet tidak valid.',
        ]);

        // Cek jika sudah pernah dibeli sebelumnya
        $alreadyPurchased = \App\Models\PurchasedLicense::where('buyer_id', Auth::id())
            ->where('karya_id', $karya->id)
            ->exists();

        if ($alreadyPurchased) {
            return response()->json(['error' => 'Anda sudah memiliki lisensi untuk karya ini.'], 400);
        }

        // Simulasi TX hash pembelian lisensi
        $txHash = '0x' . bin2hex(random_bytes(32));

        // Buat record pembelian lisensi (Harga default prototype Rp 1.500.000)
        $price = 1500000;

        \App\Models\PurchasedLicense::create([
            'buyer_id' => Auth::id(),
            'karya_id' => $karya->id,
            'price' => $price,
            'tx_hash' => $txHash,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lisensi komersial berhasil dibeli secara on-chain!',
            'price' => number_format($price, 0, ',', '.'),
            'tx_hash' => $txHash,
        ]);
    }
}
