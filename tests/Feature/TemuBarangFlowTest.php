<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\StudentNisSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TemuBarangFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_register_is_disabled_and_user_can_login_with_nis_to_create_report(): void
    {
        Storage::fake('public');

        $this->get('/register')->assertStatus(404);
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Kesiswaan SMK Wikrama');

        $category = Category::create(['name' => 'Botol Minum', 'description' => 'Tumbler']);
        $room = Room::create(['name' => 'Lab Komputer 2', 'description' => 'Gedung Barat']);

        User::factory()->create([
            'nis' => '12519999',
            'name' => 'Siswa Uji',
            'email' => '12519999@gmail.com',
            'password' => '12519999',
        ]);

        $this->post('/login', [
            'nis' => '12519999',
            'password' => '12519999',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();

        $response = $this->post(route('reports.store'), [
            'type' => 'found',
            'item_name' => 'Botol Corkcicle Biru',
            'category_id' => $category->id,
            'room_id' => $room->id,
            'location' => 'Meja 3',
            'report_date' => '2026-11-25',
            'storage_location' => 'Ruang BK',
            'description' => 'Ditemukan di meja 3 lab komputer.',
            'photos' => [
                UploadedFile::fake()->image('foto1.jpg'),
                UploadedFile::fake()->image('foto2.jpg'),
            ],
            'primary_photo_index' => 1,
        ]);

        $report = Report::first();
        $this->assertNotNull($report);
        $response->assertRedirect(route('reports.show', $report));

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'status' => 'pending',
            'storage_location' => 'Ruang BK',
        ]);
        $this->assertDatabaseHas('report_photos', [
            'report_id' => $report->id,
            'is_primary' => true,
        ]);
        $this->assertEquals(2, $report->photos()->count());
        $this->assertEquals(1, $room->fresh()->found_count);
    }

    public function test_admin_can_verify_report_approve_claim_and_record_return(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user', 'nis' => '12510778', 'name' => 'Siswa 12510778']);
        $otherStudent = User::factory()->create(['role' => 'user', 'nis' => '12510779']);

        $category = Category::create(['name' => 'Elektronik']);
        $room = Room::create(['name' => 'Toilet Lt. 2']);

        $report = Report::create([
            'user_id' => $admin->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'type' => 'found',
            'item_name' => 'Jam Tangan Hitam',
            'location' => 'Wastafel',
            'report_date' => '2026-11-24',
            'storage_location' => 'Ruang Admin',
            'status' => 'pending',
        ]);

        // Siswa biasa dilarang masuk ruang admin
        $this->actingAs($student)->get(route('admin.dashboard'))->assertStatus(403);

        // Admin mempublikasikan laporan
        $this->actingAs($admin)->patch(route('admin.reports.verify', $report), [
            'status' => 'published',
            'note' => 'Terverifikasi valid.',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('published', $report->fresh()->status);

        // Di halaman beranda & daftar kartu langsung terlihat BELUM DIAMBIL
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Jam Tangan Hitam')
            ->assertSee('BELUM DIAMBIL');

        // Dua siswa mengajukan klaim
        $this->actingAs($student)->post(route('claims.store', $report), [
            'ownership_description' => 'Ada inisial G di belakang strap jam tangan.',
        ])->assertRedirect(route('my.activities'));

        $this->actingAs($otherStudent)->post(route('claims.store', $report), [
            'ownership_description' => 'Saya merasa kehilangan jam tangan hitam kemarin.',
        ])->assertRedirect(route('my.activities'));

        $winnerClaim = Claim::where('user_id', $student->id)->first();
        $losingClaim = Claim::where('user_id', $otherStudent->id)->first();

        // Sebelum disetujui admin, NIS pengklaim tidak tampil di halaman publik
        $this->get(route('reports.show', $report))
            ->assertStatus(200)
            ->assertDontSee('NIS: 12510778');

        // Admin menyetujui klaim pemenang
        $this->actingAs($admin)->patch(route('admin.claims.review', $winnerClaim), [
            'decision' => 'approved',
        ])->assertSessionHasNoErrors();

        // Setelah disetujui admin (belum serah terima), tampil nama+NIS & status BELUM DIAMBIL
        $this->get(route('reports.show', $report))
            ->assertStatus(200)
            ->assertSee('Siswa 12510778')
            ->assertSee('NIS: 12510778')
            ->assertSee('BELUM DIAMBIL');

        $this->actingAs($student)->get(route('my.activities'))
            ->assertStatus(200)
            ->assertSee('#CLM-'.str_pad((string) $winnerClaim->id, 4, '0', STR_PAD_LEFT))
            ->assertSee('BELUM DIAMBIL');

        // Admin BK mencatat serah terima fisik (Returns) -> status berubah jadi SUDAH DIAMBIL
        $this->actingAs($admin)->post(route('admin.claims.return', $winnerClaim), [
            'return_date' => '2026-11-25 10:00:00',
            'notes' => 'Diserahkan lengkap.',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('returned', $report->fresh()->status);
        $this->assertEquals('rejected', $losingClaim->fresh()->status);
        $this->assertDatabaseHas('returns', [
            'claim_id' => $winnerClaim->id,
            'received_by_user_id' => $student->id,
        ]);

        $this->get(route('reports.show', $report))
            ->assertStatus(200)
            ->assertSee('SUDAH DIAMBIL')
            ->assertSee($admin->name);

        $this->actingAs($student)->get(route('my.activities'))
            ->assertStatus(200)
            ->assertSee('SUDAH DIAMBIL');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Jam Tangan Hitam')
            ->assertSee('SUDAH DIAMBIL');
    }

    public function test_admin_can_record_unclaimed_item_disposal_and_view_analytics(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Botol Minum', 'lost_count' => 10]);
        $room = Room::create(['name' => 'Lapangan Basket', 'lost_count' => 8, 'found_count' => 6]);

        $report = Report::create([
            'user_id' => $admin->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'type' => 'found',
            'item_name' => 'Botol Minum Tak Bertuan',
            'location' => 'Tribun',
            'report_date' => '2026-08-01',
            'storage_location' => 'Gudang BK',
            'status' => 'published',
        ]);

        $this->actingAs($admin)->get(route('admin.analytics.index'))
            ->assertStatus(200)
            ->assertSee('Botol Minum')
            ->assertSee('Lapangan Basket');

        $this->actingAs($admin)->post(route('admin.disposals.store'), [
            'report_id' => $report->id,
            'action_type' => 'didonasikan',
            'recipient_or_destination' => 'Panti Asuhan Kasih Mandiri',
            'notes' => 'Tidak ada yang mengeklaim selama >90 hari.',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('donated', $report->fresh()->status);
        $this->assertDatabaseHas('disposals', [
            'report_id' => $report->id,
            'action_type' => 'didonasikan',
            'recipient_or_destination' => 'Panti Asuhan Kasih Mandiri',
        ]);
        $this->assertDatabaseHas('loss_analytics', [
            'category_id' => $category->id,
            'room_id' => $room->id,
            'total_unclaimed' => 1,
        ]);
    }

    public function test_secure_coding_headers_rate_limiting_and_anti_idor_policy(): void
    {
        // 1. Security Headers Verification
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        // 2. Anti-IDOR Policy: User B cannot edit or delete User A's report
        $owner = User::factory()->create(['role' => 'user']);
        $attacker = User::factory()->create(['role' => 'user']);
        $category = Category::create(['name' => 'Buku']);

        $report = Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'type' => 'lost',
            'item_name' => 'Buku Catatan Pribadi',
            'location' => 'Kelas X',
            'report_date' => '2026-11-25',
            'status' => 'published',
        ]);

        $this->actingAs($attacker)->get(route('reports.edit', $report))->assertStatus(403);
        $this->actingAs($attacker)->put(route('reports.update', $report), [
            'item_name' => 'Diubah Hacker',
            'category_id' => $category->id,
            'location' => 'Kelas X',
            'report_date' => '2026-11-25',
        ])->assertStatus(403);
        $this->actingAs($attacker)->delete(route('reports.destroy', $report))->assertStatus(403);

        // Owner CAN edit and delete their own report
        $this->actingAs($owner)->put(route('reports.update', $report), [
            'item_name' => 'Buku Catatan Muji Hitam',
            'category_id' => $category->id,
            'location' => 'Kelas XI',
            'report_date' => '2026-11-25',
            'description' => 'Updated by owner',
        ])->assertRedirect(route('reports.show', $report));

        $this->assertEquals('Buku Catatan Muji Hitam', $report->fresh()->item_name);

        $this->actingAs($owner)->delete(route('reports.destroy', $report))
            ->assertRedirect(route('my.activities'));
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_login_rate_limiter_blocks_brute_force_attempts(): void
    {
        $target = User::factory()->create(['nis' => '12518888', 'email' => '12518888@gmail.com']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['nis' => $target->nis, 'password' => 'wrong-pass'])
                ->assertSessionHasErrors('nis');
        }

        $response = $this->post('/login', ['nis' => $target->nis, 'password' => 'wrong-pass']);
        $response->assertSessionHasErrors('nis');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login gagal',
            session('errors')->first('nis')
        );
    }

    public function test_admin_full_crud_data_master_categories_and_rooms(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);

        // Regular student blocked from master data
        $this->actingAs($student)->get(route('admin.master.index'))->assertStatus(403);

        // Admin views Master Data page
        $this->actingAs($admin)->get(route('admin.master.index'))->assertStatus(200);

        // CRUD Categories: Create -> Update -> Delete
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Aksesoris Olahraga',
            'description' => 'Raket, bola, kacamata renang',
        ])->assertSessionHasNoErrors();

        $cat = Category::where('name', 'Aksesoris Olahraga')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.categories.update', $cat), [
            'name' => 'Perlengkapan Olahraga',
            'description' => 'Raket dan bola',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('Perlengkapan Olahraga', $cat->fresh()->name);

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $cat))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);

        // CRUD Rooms: Create -> Update -> Delete
        $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'name' => 'Lab PPLG 1',
            'description' => 'Gedung B Lt. 3',
        ])->assertSessionHasNoErrors();

        $room = Room::where('name', 'Lab PPLG 1')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.rooms.update', $room), [
            'name' => 'Lab PPLG 1 Utama',
            'description' => 'Gedung B Lt. 3 Timur',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('Lab PPLG 1 Utama', $room->fresh()->name);

        $this->actingAs($admin)->delete(route('admin.rooms.destroy', $room))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_all_646_nis_accounts_from_drive_are_registered_in_database_and_can_login(): void
    {
        $this->seed(StudentNisSeeder::class);

        $this->assertEquals(646, User::whereNotNull('nis')->count());
        $this->assertDatabaseHas('users', [
            'nis' => '12510778',
            'email' => '12510778@gmail.com',
            'role' => 'user',
        ]);
        $this->assertDatabaseHas('users', [
            'nis' => '12511079',
            'email' => '12511079@gmail.com',
            'role' => 'admin',
        ]);
        $this->assertDatabaseHas('users', [
            'nis' => '12511425',
            'email' => '12511425@gmail.com',
            'role' => 'user',
        ]);

        // Test login siswa biasa pakai NIS murni tanpa @gmail.com
        $this->post('/login', [
            'nis' => '12510778',
            'password' => '12510778',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
        auth()->logout();

        // Test login Admin resmi pakai NIS murni 12511079
        $this->post('/login', [
            'nis' => '12511079',
            'password' => '12511079',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isAdmin());
    }

    public function test_found_report_from_lost_report_prefills_form_and_uses_hidden_unique_code(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'user', 'nis' => '12510001']);
        $finder = User::factory()->create(['role' => 'user', 'nis' => '12510002', 'name' => 'Penemu Uji']);
        $stranger = User::factory()->create(['role' => 'user', 'nis' => '12510003']);
        $category = Category::create(['name' => 'Elektronik']);
        $room = Room::create(['name' => 'Lab PPLG 1', 'description' => 'Gedung Utama']);

        $lostReport = Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'type' => 'lost',
            'item_name' => 'Laptop Asus Hitam',
            'description' => 'Stiker biru di pojok kanan.',
            'location' => 'Meja depan',
            'report_date' => '2026-11-26',
            'status' => 'published',
        ]);

        $this->assertNotEmpty($lostReport->unique_code);

        // unique_code tersembunyi di backend, tidak tampil di halaman publik
        $this->get(route('reports.show', $lostReport))
            ->assertStatus(200)
            ->assertDontSee($lostReport->unique_code);

        // Form buat laporan temuan otomatis terisi dari laporan kehilangan
        $this->actingAs($finder)
            ->get(route('reports.create', ['type' => 'found', 'from_report' => $lostReport->id]))
            ->assertStatus(200)
            ->assertSee('Laptop Asus Hitam', false)
            ->assertSee('Meja depan', false)
            ->assertSee('Stiker biru di pojok kanan.', false);

        // Kirim laporan temuan terhubung dengan hidden unique_code
        $this->actingAs($finder)->post(route('reports.store'), [
            'type' => 'found',
            'linked_report_code' => $lostReport->unique_code,
            'item_name' => 'Laptop Asus Hitam',
            'category_id' => $category->id,
            'room_id' => $room->id,
            'location' => 'Meja depan',
            'report_date' => '2026-11-26',
            'storage_location' => 'Ruang BK',
            'description' => 'Stiker biru di pojok kanan.',
        ])->assertSessionHasNoErrors();

        $foundReport = Report::where('type', 'found')->latest('id')->firstOrFail();
        $this->assertNotEmpty($foundReport->unique_code);
        $this->assertNotEquals($lostReport->unique_code, $foundReport->unique_code);
        $this->assertEquals($lostReport->id, $foundReport->linked_report_id);

        $this->assertDatabaseHas('report_histories', [
            'report_id' => $lostReport->id,
            'changed_by_user_id' => $finder->id,
        ]);

        // Admin mempublikasikan laporan temuan terhubung
        $this->actingAs($admin)->patch(route('admin.reports.verify', $foundReport), [
            'status' => 'published',
        ])->assertSessionHasNoErrors();

        // Pada laporan kehilangan, info penemu & lokasi penyimpanan langsung tampil
        $this->actingAs($owner)->get(route('reports.show', $lostReport))
            ->assertStatus(200)
            ->assertSee('Penemu Uji')
            ->assertSee('12510002')
            ->assertSee('Ruang BK');

        // Orang lain (stranger) DILARANG mengklaim barang yang terhubung ke pemilik asal
        $this->actingAs($stranger)->get(route('reports.show', $foundReport))
            ->assertStatus(200)
            ->assertSee('TERKUNCI UNTUK PEMILIK ASAL')
            ->assertDontSee('Kirim Bukti Klaim');

        $this->actingAs($stranger)->post(route('claims.store', $foundReport), [
            'ownership_description' => 'Coba klaim punya orang lain.',
        ])->assertSessionHasErrors('claim');

        // Penemu sendiri juga dilarang mengklaim barang temuannya
        $this->actingAs($finder)->post(route('claims.store', $foundReport), [
            'ownership_description' => 'Coba klaim temuan sendiri.',
        ])->assertSessionHasErrors('claim');

        $this->assertEquals(0, Claim::where('report_id', $foundReport->id)->count());

        // Pemilik laporan kehilangan asal (owner) BISA mengajukan klaim konfirmasi
        $this->actingAs($owner)->post(route('claims.store', $foundReport), [
            'ownership_description' => 'Laptop saya dengan stiker biru dan password bios nama saya.',
        ])->assertRedirect(route('my.activities'));

        $this->assertDatabaseHas('claims', [
            'report_id' => $foundReport->id,
            'user_id' => $owner->id,
        ]);

        // Saat Admin BK menyetujui & mencatat serah terima di laporan temuan, laporan kehilangan asal ikut menjadi returned
        $linkedClaim = Claim::where('report_id', $foundReport->id)->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.claims.review', $linkedClaim), [
            'decision' => 'approved',
        ])->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.claims.return', $linkedClaim), [
            'return_date' => '2026-11-26 11:00:00',
            'notes' => 'Sudah diambil langsung di Ruang BK.',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('returned', $foundReport->fresh()->status);
        $this->assertEquals('returned', $lostReport->fresh()->status);

        $this->actingAs($owner)->get(route('reports.show', $lostReport))
            ->assertStatus(200)
            ->assertSee('SUDAH DIAMBIL PEMILIK');
    }

    public function test_admin_bk_can_directly_acc_unclaimed_found_item_pickup_with_owner_nis(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin 12511079']);
        $owner = User::factory()->create(['role' => 'user', 'nis' => '12510778', 'name' => 'Siswa 12510778']);
        $category = Category::create(['name' => 'Botol Minum & Tumbler']);

        $foundReport = Report::create([
            'user_id' => $admin->id,
            'category_id' => $category->id,
            'type' => 'found',
            'item_name' => 'milik125',
            'location' => 'Meja Piket',
            'report_date' => '2026-11-27',
            'storage_location' => 'Ruang BK',
            'status' => 'published',
        ]);

        // Admin BK melihat milik125 di daftar Barang Temuan Aktif / Belum Diambil
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Barang Temuan Aktif / Belum Diambil (1)')
            ->assertSee('milik125')
            ->assertSee('Acc Sudah Diambil');

        // Admin BK meng-ACC langsung dengan memasukkan NIS pemilik yang datang mengambil
        $this->actingAs($admin)->post(route('admin.reports.direct-return', $foundReport), [
            'receiver_nis' => '12510778',
            'return_date' => '2026-11-27 09:20:00',
            'notes' => 'Diambil langsung di Ruang BK.',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('returned', $foundReport->fresh()->status);
        $this->assertDatabaseHas('claims', [
            'report_id' => $foundReport->id,
            'user_id' => $owner->id,
            'status' => 'approved',
        ]);
        $this->assertDatabaseHas('returns', [
            'received_by_user_id' => $owner->id,
            'returned_by_user_id' => $admin->id,
        ]);

        // Publik & beranda otomatis menampilkan SUDAH DIAMBIL + NIS pengambil
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('milik125')
            ->assertSee('SUDAH DIAMBIL');

        $this->get(route('reports.show', $foundReport))
            ->assertStatus(200)
            ->assertSee('SUDAH DIAMBIL')
            ->assertSee('Siswa 12510778')
            ->assertSee('NIS: 12510778');

        // Tabel Riwayat & Antrean Klaim di Dashboard Admin tetap menyimpan data sebagai bukti serah terima
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Riwayat &amp; Antrean Klaim Kepemilikan (Bukti Serah Terima)', false)
            ->assertSee('milik125')
            ->assertSee('SUDAH DIAMBIL')
            ->assertSee('Diambil langsung di Ruang BK.');
    }

    public function test_authenticated_user_can_open_clickable_profile_and_update_profile_and_password(): void
    {
        $this->get(route('profile.show'))->assertRedirect(route('login'));

        $student = User::factory()->create([
            'nis' => '12510999',
            'name' => 'Siswa 12510999',
            'email' => '12510999@gmail.com',
            'password' => '12510999',
            'role' => 'user',
            'identity_label' => 'Siswa 2025-2026 • NIS 12510999',
        ]);

        // Navbar menampilkan link profil yang bisa diklik
        $this->actingAs($student)->get(route('home'))
            ->assertStatus(200)
            ->assertSee(route('profile.show'), false);

        // Halaman profil tampil dengan identitas NIS terdaftar
        $this->actingAs($student)->get(route('profile.show'))
            ->assertStatus(200)
            ->assertSee('Siswa 12510999')
            ->assertSee('12510999')
            ->assertSee('12510999@gmail.com');

        // Update nama & nomor HP; percobaan mengubah nis/role/email tidak berpengaruh
        $this->actingAs($student)->put(route('profile.update'), [
            'name' => 'Gabriel Siswa XI PPLG',
            'phone' => '081234567890',
            'nis' => '99999999',
            'role' => 'admin',
            'email' => 'hacker@example.com',
        ])->assertSessionHasNoErrors();

        $fresh = $student->fresh();
        $this->assertEquals('Gabriel Siswa XI PPLG', $fresh->name);
        $this->assertEquals('081234567890', $fresh->phone);
        $this->assertEquals('12510999', $fresh->nis);
        $this->assertEquals('user', $fresh->role);
        $this->assertEquals('12510999@gmail.com', $fresh->email);

        // Password salah ditolak
        $this->actingAs($student)->put(route('profile.password'), [
            'current_password' => 'salah-banget',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('current_password');

        // Ubah password berhasil dan bisa dipakai login ulang
        $this->actingAs($student)->put(route('profile.password'), [
            'current_password' => '12510999',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasNoErrors();

        auth()->logout();

        $this->post('/login', [
            'nis' => '12510999',
            'password' => 'passwordbaru123',
        ])->assertRedirect(route('home'));
    }
}
