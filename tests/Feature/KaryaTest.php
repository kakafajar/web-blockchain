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
            'file_hash' => $expectedHash,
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
            'deskripsi' => 'Deskripsi karya asli.',
            'file_karya' => $file1,
            'klausul_lisensi' => 'All Rights Reserved',
        ]);

        // Coba daftarkan karya kedua dengan file yang sama (hash sama)
        $response = $this->actingAs($user2)->post(route('karya.store'), [
            'judul' => 'Karya Plagiat File',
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
            'deskripsi' => 'Deskripsi karya asli.',
            'file_karya' => $file1,
            'klausul_lisensi' => 'All Rights Reserved',
        ]);

        // Coba daftarkan karya kedua dengan judul yang sangat mirip 'Lukisan Kucing Hitam Keren'
        $response = $this->actingAs($user2)->post(route('karya.store'), [
            'judul' => 'Lukisan Kucing Hitam Keren',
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
            'deskripsi' => 'Deskripsi karya menunggu minting.',
            'file_hash' => 'dummyhash123456789abcdef0123456789abcdef0123456789abcdef0123456789',
            'status' => 'Verified',
            'klausul_lisensi' => 'Creative Commons BY-SA',
        ]);

        // Panggil route processMint via AJAX
        $response = $this->actingAs($user)->postJson(route('karya.process_mint', $karya->id), [
            'wallet_address' => '0x71C7656EC7ab88b098defB751B7401B5f6d8976F',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'ipfs_hash', 'tx_hash', 'redirect_url']);

        // Pastikan record di-update di database
        $karya->refresh();
        $this->assertEquals('Minted', $karya->status);
        $this->assertEquals('0x71C7656EC7ab88b098defB751B7401B5f6d8976F', $karya->wallet_address);
        $this->assertNotNull($karya->ipfs_hash);
        $this->assertNotNull($karya->tx_hash);
    }
}
