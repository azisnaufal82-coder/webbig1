<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\Materi;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeoEduTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    private function pelajar(): User
    {
        return User::factory()->create();
    }

    // ===== Halaman publik =====

    public function test_semua_halaman_publik_terbuka(): void
    {
        $materi = Materi::terurut()->first();
        foreach (['/', '/materi', '/materi?q=peta', "/materi/{$materi->slug}", '/peta', '/quiz', '/feedback', '/login', '/register', '/up'] as $u) {
            $this->get($u)->assertOk();
        }
        $this->get('/materi/tidak-ada')->assertNotFound();
    }

    public function test_beranda_menampilkan_angka_asli(): void
    {
        $this->get('/')->assertOk()
            ->assertSee((string) Materi::count())
            ->assertSee((string) Quiz::aktif()->count())
            ->assertDontSee('10+');
    }

    public function test_detail_materi_dan_navigasi_antar_bab(): void
    {
        [$satu, $dua] = Materi::terurut()->take(2)->get()->all();
        $this->get(route('materi.detail', $satu))->assertOk()->assertSee($satu->judul)->assertSee($dua->judul)->assertSee('Selanjutnya');
        $this->assertNotEmpty($satu->slug);
    }

    // ===== Pendaftaran & masuk =====

    public function test_daftar_lewat_form_asli_tanpa_username_berhasil(): void
    {
        $this->post('/register', ['name' => 'Cici Lestari', 'email' => 'cici.l@x.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertRedirect(route('home'));

        $u = User::where('email', 'cici.l@x.com')->first();
        $this->assertNotNull($u);
        $this->assertSame('cici.l', $u->username);
        $this->assertFalse($u->is_admin);
        $this->assertAuthenticatedAs($u);
    }

    public function test_username_otomatis_tidak_bentrok(): void
    {
        User::factory()->create(['username' => 'budi']);
        $this->post('/register', ['name' => 'Budi', 'email' => 'budi@x.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123']);
        $this->assertSame('budi2', User::where('email', 'budi@x.com')->value('username'));
    }

    public function test_daftar_dengan_username_pilihan_dan_validasi(): void
    {
        $this->post('/register', ['name' => 'A', 'username' => 'Budi Keren!', 'email' => 'a@x.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertSessionHasErrors('username');
        $this->post('/register', ['name' => 'A', 'username' => 'Budi_Keren', 'email' => 'a@x.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertSessionHasNoErrors();
        $this->assertSame('budi_keren', User::where('email', 'a@x.com')->value('username'));
    }

    public function test_password_lemah_ditolak_dan_tidak_bisa_jadi_admin(): void
    {
        $this->post('/register', ['name' => 'X', 'email' => 'x@x.com', 'password' => 'abcdefgh', 'password_confirmation' => 'abcdefgh'])
            ->assertSessionHasErrors('password');
        $this->post('/register', ['name' => 'X', 'email' => 'x@x.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'is_admin' => 1]);
        $this->assertFalse(User::where('email', 'x@x.com')->first()->is_admin);
    }

    public function test_masuk_pakai_username_atau_email_dan_dibatasi(): void
    {
        User::factory()->create(['username' => 'dina', 'email' => 'dina@x.com', 'password' => bcrypt('rahasia123')]);

        $this->post('/login', ['login' => 'DINA', 'password' => 'rahasia123'])->assertRedirect(route('home'));
        $this->post('/logout');
        $this->post('/login', ['login' => 'dina@x.com', 'password' => 'rahasia123'])->assertRedirect(route('home'));
        $this->post('/logout');

        // Pembatasan: akun lain (belum pernah login) — 5 salah, percobaan ke-6 ditolak walau password benar.
        User::factory()->create(['username' => 'eko', 'password' => bcrypt('rahasia123')]);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['login' => 'eko', 'password' => 'salah'])->assertRedirect()->assertSessionHasErrors('login');
        }
        $this->post('/login', ['login' => 'eko', 'password' => 'rahasia123'])->assertStatus(429);
        $this->assertGuest();
    }

    public function test_admin_diarahkan_ke_panel(): void
    {
        $this->post('/login', ['login' => 'admin', 'password' => 'Admin12345!'])->assertRedirect(route('admin.dashboard'));
    }

    // ===== Kuis =====

    public function test_kuis_wajib_login(): void
    {
        $this->get('/quiz/start')->assertRedirect(route('login'));
        $this->post('/quiz/submit', [])->assertRedirect(route('login'));
    }

    public function test_nilai_dihitung_dari_semua_soal_yang_dibagikan(): void
    {
        $u = $this->pelajar();
        $this->actingAs($u)->get('/quiz/start')->assertOk();
        $attempt = QuizAttempt::latest('id')->first();
        $this->assertSame(25, count($attempt->quiz_ids));

        // Hanya kirim 1 jawaban benar → dulu nilai 100, sekarang 4 (1 dari 25).
        $id = $attempt->quiz_ids[0];
        $this->post('/quiz/submit', ['attempt_id' => $attempt->id, 'jawaban' => [$id => Quiz::find($id)->jawaban]])
            ->assertRedirect(route('quiz.result', $attempt));

        $attempt->refresh();
        $this->assertSame(1, $attempt->benar);
        $this->assertSame(25, $attempt->total);
        $this->assertSame(4, $attempt->nilai);
        $this->get(route('quiz.result', $attempt))->assertOk()->assertSee('Hasil Kuis Anda');
    }

    public function test_semua_benar_nilai_100(): void
    {
        $this->actingAs($this->pelajar())->get('/quiz/start');
        $a = QuizAttempt::latest('id')->first();
        $jawaban = Quiz::whereIn('id', $a->quiz_ids)->pluck('jawaban', 'id')->all();
        $this->post('/quiz/submit', ['attempt_id' => $a->id, 'jawaban' => $jawaban]);
        $this->assertSame(100, $a->fresh()->nilai);
    }

    public function test_soal_di_luar_sesi_tidak_ikut_dinilai(): void
    {
        Quiz::query()->update(['is_active' => false]);
        Quiz::query()->take(3)->update(['is_active' => true]);
        $luar = Quiz::where('is_active', false)->first();

        $this->actingAs($this->pelajar())->get('/quiz/start');
        $a = QuizAttempt::latest('id')->first();
        $this->assertSame(3, count($a->quiz_ids));

        $this->post('/quiz/submit', ['attempt_id' => $a->id, 'jawaban' => [$luar->id => $luar->jawaban]]);
        $this->assertSame(0, $a->fresh()->benar);
        $this->assertSame(3, $a->fresh()->total);
    }

    public function test_sesi_kuis_orang_lain_dan_kirim_ulang_ditolak(): void
    {
        $this->actingAs($this->pelajar())->get('/quiz/start');
        $a = QuizAttempt::latest('id')->first();
        $this->post('/quiz/submit', ['attempt_id' => $a->id, 'jawaban' => []]);
        $nilai = $a->fresh()->nilai;

        // Kirim ulang dengan semua jawaban benar → nilai tidak berubah.
        $this->post('/quiz/submit', ['attempt_id' => $a->id, 'jawaban' => Quiz::whereIn('id', $a->quiz_ids)->pluck('jawaban', 'id')->all()]);
        $this->assertSame($nilai, $a->fresh()->nilai);

        $lain = $this->pelajar();
        $this->actingAs($lain)->get(route('quiz.result', $a))->assertNotFound();
        $this->actingAs($lain)->post('/quiz/submit', ['attempt_id' => $a->id])->assertRedirect(route('quiz.intro'));
    }

    public function test_tanpa_soal_aktif_tidak_error(): void
    {
        Quiz::query()->update(['is_active' => false]);
        $this->actingAs($this->pelajar())->get('/quiz')->assertOk()->assertSee('Belum ada soal aktif');
        $this->get('/quiz/start')->assertRedirect(route('quiz.intro'));
    }

    // ===== Feedback =====

    public function test_feedback_tamu_dan_user(): void
    {
        $this->post('/feedback', ['nama' => 'Tamu', 'subjek' => 'Saran', 'pesan' => 'Petanya bagus sekali.', 'rating' => 5])->assertSessionHasNoErrors();
        $this->assertNull(Feedback::latest('id')->first()->user_id);

        $u = $this->pelajar();
        $this->actingAs($u)->post('/feedback', ['nama' => 'Nama Palsu', 'email' => 'palsu@x.com', 'subjek' => 'Bug', 'pesan' => 'Ada tombol yang tidak jalan.', 'tipe' => 'Bug']);
        $f = Feedback::latest('id')->first();
        $this->assertSame($u->id, $f->user_id);
        $this->assertSame($u->name, $f->nama);
        $this->assertSame($u->email, $f->email);

        $this->post('/feedback', ['nama' => 'X', 'subjek' => 'X', 'pesan' => 'pendek', 'tipe' => 'Spam'])->assertSessionHasErrors(['pesan', 'tipe']);
    }

    // ===== Admin =====

    public function test_hanya_admin_yang_bisa_masuk_panel(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->actingAs($this->pelajar())->get('/admin')->assertForbidden();
        $this->actingAs($this->pelajar())->get('/admin/materi')->assertForbidden();
    }

    public function test_semua_halaman_admin_terbuka(): void
    {
        $admin = User::where('is_admin', true)->first();
        $this->actingAs($this->pelajar())->get('/quiz/start');
        $a = QuizAttempt::latest('id')->first();
        $this->post('/quiz/submit', ['attempt_id' => $a->id, 'jawaban' => []]);
        Feedback::create(['nama' => 'A', 'subjek' => 'S', 'pesan' => 'Pesan cukup panjang', 'rating' => 4]);

        $q = Quiz::first();
        $m = Materi::first();
        $this->actingAs($admin);
        foreach (['/admin', '/admin/quiz', '/admin/quiz?q=peta&status=active', '/admin/quiz/create', "/admin/quiz/{$q->id}/edit",
                  '/admin/materi', '/admin/materi/create', "/admin/materi/{$m->id}/edit", '/admin/feedback', '/admin/feedback?tipe=Saran'] as $u) {
            $this->get($u)->assertOk();
        }
    }

    public function test_admin_tambah_soal_berhasil(): void
    {
        $admin = User::where('is_admin', true)->first();
        $m = Materi::first();
        $this->actingAs($admin)->post('/admin/quiz', ['materi_id' => $m->id, 'kategori' => 'Peta', 'pertanyaan' => 'Uji?', 'a' => '1', 'b' => '2', 'c' => '3', 'd' => '4', 'jawaban' => 'c', 'is_active' => 1])
            ->assertRedirect(route('admin.quiz.index'));
        $q = Quiz::latest('id')->first();
        $this->assertSame('Uji?', $q->pertanyaan);
        $this->assertSame($admin->id, $q->user_id);
        $this->assertSame($m->id, $q->materi_id);

        // Tanpa materi (soal umum) juga boleh
        $this->post('/admin/quiz', ['kategori' => 'Umum', 'pertanyaan' => 'Umum?', 'a' => 'w', 'b' => 'x', 'c' => 'y', 'd' => 'z', 'jawaban' => 'a'])->assertSessionHasNoErrors();
        $this->assertNull(Quiz::latest('id')->first()->materi_id);

        // Pilihan kembar ditolak
        $this->post('/admin/quiz', ['kategori' => 'Umum', 'pertanyaan' => 'Kembar?', 'a' => 'sama', 'b' => 'Sama', 'c' => 'y', 'd' => 'z', 'jawaban' => 'a'])->assertSessionHasErrors('a');
    }

    public function test_admin_edit_toggle_hapus_soal(): void
    {
        $this->actingAs(User::where('is_admin', true)->first());
        $q = Quiz::first();
        $this->put("/admin/quiz/{$q->id}", ['kategori' => 'Peta', 'pertanyaan' => 'Ubah?', 'a' => '1', 'b' => '2', 'c' => '3', 'd' => '4', 'jawaban' => 'b'])->assertSessionHasNoErrors();
        $this->assertSame('Ubah?', $q->fresh()->pertanyaan);
        $this->assertFalse($q->fresh()->is_active); // checkbox tidak dicentang

        $this->patch("/admin/quiz/{$q->id}/toggle");
        $this->assertTrue($q->fresh()->is_active);

        $this->delete("/admin/quiz/{$q->id}");
        $this->assertNull($q->fresh());
    }

    public function test_admin_kelola_materi_dan_html_dibersihkan(): void
    {
        $admin = User::where('is_admin', true)->first();
        $this->actingAs($admin)->post('/admin/materi', [
            'judul' => 'Sistem Koordinat UTM', 'kategori' => 'Kartografi', 'urutan' => 9, 'ringkasan' => 'Ringkas.',
            'isi' => '<p onclick="alert(1)">Aman</p><script>alert(2)</script><a href="javascript:alert(3)">x</a><img src=x onerror=alert(4)><h3>Judul</h3><iframe src="//jahat"></iframe>',
        ])->assertRedirect(route('admin.materi.index'));

        $m = Materi::where('judul', 'Sistem Koordinat UTM')->first();
        $this->assertSame('sistem-koordinat-utm', $m->slug);
        $this->assertSame($admin->id, $m->user_id);
        foreach (['onclick', '<script', 'javascript:', 'onerror', '<iframe', 'alert(2)'] as $jahat) {
            $this->assertStringNotContainsString($jahat, $m->isi);
        }
        $this->assertStringContainsString('<p>Aman</p>', $m->isi);
        $this->assertStringContainsString('<h3>Judul</h3>', $m->isi);
        $this->get('/materi/sistem-koordinat-utm')->assertOk()->assertSee('Sistem Koordinat UTM');

        // Judul sama → slug unik
        $this->post('/admin/materi', ['judul' => 'Sistem Koordinat UTM', 'kategori' => 'K', 'urutan' => 10, 'ringkasan' => 'R', 'isi' => '<p>a</p>']);
        $this->assertTrue(Materi::where('slug', 'sistem-koordinat-utm-2')->exists());

        $this->put("/admin/materi/{$m->id}", ['judul' => 'UTM Lanjutan', 'slug' => 'utm', 'kategori' => 'K', 'urutan' => 1, 'ringkasan' => 'R', 'isi' => '<p>b</p>'])->assertSessionHasNoErrors();
        $this->get('/materi/utm')->assertOk()->assertSee('UTM Lanjutan');
    }

    public function test_materi_yang_dipakai_soal_tidak_bisa_dihapus(): void
    {
        $admin = User::where('is_admin', true)->first();
        $m = Materi::first();
        Quiz::query()->take(2)->update(['materi_id' => $m->id]);

        $this->actingAs($admin)->delete("/admin/materi/{$m->id}")->assertSessionHas('error');
        $this->assertNotNull($m->fresh());

        $kosong = Materi::create(['user_id' => $admin->id, 'judul' => 'Hapus Saya', 'kategori' => 'K', 'ringkasan' => 'R', 'isi' => 'x']);
        $this->delete("/admin/materi/{$kosong->id}")->assertSessionHas('success');
        $this->assertNull($kosong->fresh());
    }

    public function test_admin_hapus_feedback(): void
    {
        $f = Feedback::create(['nama' => 'A', 'subjek' => 'S', 'pesan' => 'Pesan cukup panjang']);
        $this->actingAs(User::where('is_admin', true)->first())->delete("/admin/feedback/{$f->id}");
        $this->assertNull($f->fresh());
    }
}
