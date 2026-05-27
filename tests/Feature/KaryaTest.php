<?php

namespace Tests\Feature;

use App\Models\Karya;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KaryaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 1: Tamu (guest) tidak boleh mengakses form pendaftaran dan diarahkan ke login.
     */
    public function test_guest_cannot_access_karya_pages(): void
    {
        $response = $this->get(route('karya.create'));
        $response->assertRedirect(route('login'));

        $response = $this->post(route('karya.store'), []);
        $response->assertRedirect(route('login'));
    }

    /**
     * Test 2: User yang login sukses mendaftarkan karya baru.
     * Menguji kalkulasi SHA-256, penyimpanan status 'Verified', dan relasi ke User.
     */
    public function test_authenticated_user_can_register_karya(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('dummy_art.png', 100);

        // Simulasi input form
        $response = $this->actingAs($user)->post(route('karya.store'), [
            'judul' => 'Karya Seni Orisinal Saya',
            'jenis_karya' => 'Ilustrasi',
            'deskripsi' => 'Deskripsi karya seni digital yang sangat orisinal.',
            'file_karya' => $file,
            'klausul_lisensi' => 'Creative Commons BY-SA',
        ]);

        // Hitung hash yang diharapkan untuk pencocokan
        $expectedHash = hash_file('sha256', $file->getRealPath());

        // Memastikan tersimpan di database dengan status 'Verified'
        $this->assertDatabaseHas('karyas', [
            'user_id' => $user->id,
            'judul' => 'Karya Seni Orisinal Saya',
            'jenis_karya' => 'Ilustrasi',
            'file_hash' => $expectedHash,
            'file_path' => 'karyas/' . $file->hashName(),
            'status' => 'Verified',
            'klausul_lisensi' => 'Creative Commons BY-SA',
        ]);

        // Memastikan file disimpan ke storage
        Storage::disk('public')->assertExists('karyas/' . $file->hashName());

        // Memastikan redirect ke halaman minting
        $karya = Karya::first();
        $response->assertRedirect(route('karya.mint', $karya->id));
    }

    /**
     * Test 3: Gerbang Logika 1 - Mencegah duplikasi file hash yang sama.
     */
    public function test_gerbang_logika_1_duplicate_hash_is_rejected(): void
    {
        Storage::fake('public');

        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        // Gunakan file yang persis sama
        $fileContent = "Konten karya digital rahasia";
        $file1 = UploadedFile::fake()->createWithContent('karya1.txt', $fileContent);
        $file2 = UploadedFile::fake()->createWithContent('karya2.txt', $fileContent);

        // Daftarkan karya pertama
        $this->actingAs($user1)->post(route('karya.store'), [
            'judul' => 'Karya Seni Asli',
            'jenis_karya' => 'Tulisan',
            'deskripsi' => 'Deskripsi karya asli.',
            'file_karya' => $file1,
            'klausul_lisensi' => 'All Rights Reserved',
        ]);

        // Coba daftarkan karya kedua dengan file yang sama (hash sama)
        $response = $this->actingAs($user2)->post(route('karya.store'), [
            'judul' => 'Karya Plagiat File',
            'jenis_karya' => 'Tulisan',
            'deskripsi' => 'Mencoba mendaftarkan file yang sama.',
            'file_karya' => $file2,
            'klausul_lisensi' => 'Creative Commons BY-SA',
        ]);

        // Harus gagal dan kembali dengan error duplikasi
        $response->assertSessionHasErrors(['file_karya']);
        $this->assertEquals(
            'Pendaftaran Ditolak: Karya Sudah Terdaftar di Sistem!',
            session('errors')->first('file_karya')
        );

        // Hanya ada 1 karya di database
        $this->assertEquals(1, Karya::count());
    }

    /**
     * Test 4: Gerbang Logika 2 - Mencegah kemiripan judul substantif (plagiarisme judul).
     */
    public function test_gerbang_logika_2_similar_title_is_rejected(): void
    {
        Storage::fake('public');

        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $file1 = UploadedFile::fake()->createWithContent('karya1.png', 'konten_karya_asli_unik');
        $file2 = UploadedFile::fake()->createWithContent('karya2.png', 'konten_karya_plagiat_unik');

        // Daftarkan karya pertama dengan judul 'Lukisan Kucing Hitam'
        $this->actingAs($user1)->post(route('karya.store'), [
            'judul' => 'Lukisan Kucing Hitam',
            'jenis_karya' => 'Gambar',
            'deskripsi' => 'Deskripsi karya asli.',
            'file_karya' => $file1,
            'klausul_lisensi' => 'All Rights Reserved',
        ]);

        // Coba daftarkan karya kedua dengan judul yang sangat mirip 'Lukisan Kucing Hitam Keren'
        $response = $this->actingAs($user2)->post(route('karya.store'), [
            'judul' => 'Lukisan Kucing Hitam Keren',
            'jenis_karya' => 'Gambar',
            'deskripsi' => 'Deskripsi karya plagiat.',
            'file_karya' => $file2,
            'klausul_lisensi' => 'Creative Commons BY-SA',
        ]);

        // Harus gagal dan kembali dengan error orisinalitas judul
        $response->assertSessionHasErrors(['judul']);
        $this->assertEquals(
            'Notifikasi Pelanggaran: Terdeteksi Kemiripan Substansial dengan Karya Lain!',
            session('errors')->first('judul')
        );

        // Hanya ada 1 karya di database
        $this->assertEquals(1, Karya::count());
    }

    /**
     * Test 5: Proses Minting Blockchain.
     */
    public function test_user_can_mint_karya(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $karya = Karya::create([
            'user_id' => $user->id,
            'judul' => 'Karya Menunggu Minting',
            'jenis_karya' => 'Musik',
            'deskripsi' => 'Deskripsi karya menunggu minting.',
            'file_hash' => 'dummyhash123456789abcdef0123456789abcdef0123456789abcdef0123456789',
            'status' => 'Verified',
            'klausul_lisensi' => 'Creative Commons BY-SA',
        ]);

        // Panggil route processMint via AJAX
        $response = $this->actingAs($user)->postJson(route('karya.process_mint', $karya->id), [
            'wallet_address' => '0x71C7656EC7ab88b098defB751B7401B5f6d8976F',
            'signature_image' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'ipfs_hash', 'tx_hash', 'redirect_url']);

        // Pastikan record di-update di database
        $karya->refresh();
        $this->assertEquals('Minted', $karya->status);
        $this->assertEquals('0x71C7656EC7ab88b098defB751B7401B5f6d8976F', $karya->wallet_address);
        $this->assertNotNull($karya->ipfs_hash);
        $this->assertNotNull($karya->tx_hash);
        $this->assertEquals('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==', $karya->signature_image);
    }

    /**
     * Test 6: Beli Lisensi di Marketplace.
     */
    public function test_user_can_buy_license_marketplace(): void
    {
        $creator = User::factory()->create();
        $buyer = User::factory()->create();

        $karya = Karya::create([
            'user_id' => $creator->id,
            'judul' => 'Karya Seni Kreator Lain',
            'jenis_karya' => 'Gambar',
            'deskripsi' => 'Karya yang ter-minting di blockchain.',
            'file_hash' => 'dummyhash987654321abcdef0123456789abcdef0123456789abcdef0123456789',
            'status' => 'Minted',
            'wallet_address' => '0x1111111111111111111111111111111111111111',
            'signature_image' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ]);

        // Kirim permintaan pembelian lisensi komersial
        $response = $this->actingAs($buyer)->postJson("/karya/{$karya->id}/buy-license", [
            'wallet_address' => '0x2222222222222222222222222222222222222222',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Lisensi komersial berhasil dibeli secara on-chain!'
        ]);
        $response->assertJsonStructure(['success', 'message', 'price', 'tx_hash']);

        // Pastikan record pembelian tersimpan di database
        $this->assertDatabaseHas('purchased_licenses', [
            'buyer_id' => $buyer->id,
            'karya_id' => $karya->id,
            'price' => 1500000,
        ]);
    }

    /**
     * Test 7: Royalti dimulai dari 0 dan bertambah saat ada pembelian lisensi.
     */
    public function test_royalty_starts_at_zero_and_increases_with_purchases(): void
    {
        $creator = User::factory()->create();
        $buyer = User::factory()->create();

        // Cek dashboard kreator saat belum ada karya/pembelian
        $response = $this->actingAs($creator)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertViewHas('totalRoyalti', 0);
        $response->assertViewHas('purchasedLicenses');

        // Tambah karya untuk kreator
        $karya = Karya::create([
            'user_id' => $creator->id,
            'judul' => 'Karya Kreator A',
            'jenis_karya' => 'Gambar',
            'deskripsi' => 'Deskripsi.',
            'file_hash' => 'hashcreatora123456789abcdef0123456789abcdef0123456789abcdef0123456',
            'status' => 'Minted',
        ]);

        // Cek dashboard kreator masih 0 karena belum ada yang beli lisensinya
        $response = $this->actingAs($creator)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertViewHas('totalRoyalti', 0);

        // Buyer membeli lisensi karya Kreator A
        $this->actingAs($buyer)->postJson("/karya/{$karya->id}/buy-license", [
            'wallet_address' => '0x2222222222222222222222222222222222222222',
        ]);

        // Sekarang royalti kreator harus bertambah sebesar harga lisensi (1.500.000)
        $response = $this->actingAs($creator)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertViewHas('totalRoyalti', 1500000);
    }
}
