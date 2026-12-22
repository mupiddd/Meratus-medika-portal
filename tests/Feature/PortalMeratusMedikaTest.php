<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\StudyProgram;
use App\Models\Training;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalMeratusMedikaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_portal_pages_and_training_filters_return_ok(): void
    {
        $this->get('/')->assertOk()->assertSee('Akademi Keperawatan Meratus Medika');
        $this->get('/profil')->assertOk()->assertSee('Visi');
        $this->get('/program-studi')->assertOk()->assertSee('D3 Keperawatan')->assertSee('D4 Gizi');
        $this->get('/fasilitas')->assertOk()->assertSee('Laboratorium Keperawatan Dasar')->assertSee('Laboratorium Kamar Operasi');
        $this->get('/pelatihan')->assertOk()->assertSee('BTCLS');
        $this->get('/pelatihan?q=BTCLS&mode=offline&status=open')->assertOk()->assertSee('BTCLS');
        $this->get('/berita')->assertOk();
        $this->get('/pengumuman')->assertOk();

        $training = Training::query()->firstOrFail();
        $this->get('/pelatihan/' . $training->slug)->assertOk()->assertSee($training->title);
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/trainings')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_editor_is_forbidden_403_on_user_management_and_admin_only_modules(): void
    {
        $editor = User::query()->where('role', 'editor')->firstOrFail();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/trainings')->assertOk();
        $this->actingAs($editor)->get('/admin/articles')->assertOk();

        // Mandatory RBAC assertion: Editor MUST receive 403 Forbidden on user management
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'Unauthorized User',
            'email' => 'unauth@meratusmedika.ac.id',
            'role' => 'admin',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertForbidden();

        $this->actingAs($editor)->get('/admin/study-programs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/facilities')->assertForbidden();
        $this->actingAs($editor)->get('/admin/settings')->assertForbidden();
    }

    public function test_admin_can_manage_users_with_server_validation(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->get('/admin/users')->assertOk();

        // Server-side validation rejects invalid payload
        $this->actingAs($admin)->post('/admin/users', [
            'name' => '',
            'email' => 'not-an-email',
            'role' => 'superadmin',
            'password' => 'short',
        ])->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        // Valid create
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@meratusmedika.ac.id',
            'role' => 'editor',
            'password' => 'SecretPass2026!',
            'password_confirmation' => 'SecretPass2026!',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'editor.baru@meratusmedika.ac.id',
            'role' => 'editor',
        ]);
    }

    public function test_editor_can_crud_special_module_trainings_with_unique_slugs_and_validation(): void
    {
        $editor = User::query()->where('role', 'editor')->firstOrFail();
        $program = StudyProgram::query()->firstOrFail();

        // Validation failure when end_date < start_date
        $this->actingAs($editor)->post('/admin/trainings', [
            'title' => 'Pelatihan Gagal Validasi',
            'start_date' => '2027-04-10',
            'end_date' => '2027-04-05',
        ])->assertSessionHasErrors(['end_date', 'certification_type', 'organizer']);

        $payload = [
            'title' => 'Sertifikasi PPGD Gawat Darurat',
            'certification_type' => 'Sertifikasi Nasional',
            'study_program_id' => $program->id,
            'organizer' => 'LSP Meratus Medika',
            'instructor' => 'Ns. Budi Santoso, M.Kep.',
            'start_date' => '2027-04-10',
            'end_date' => '2027-04-12',
            'schedule_time' => '08.00 - 16.00 WITA',
            'location' => 'Laboratorium Keperawatan Dasar',
            'mode' => 'offline',
            'quota' => 25,
            'fee' => 1250000,
            'status' => 'open',
            'description' => 'Pelatihan penanggulangan penderita gawat darurat.',
            'syllabus' => 'Materi BHD dan Trauma',
        ];

        $this->actingAs($editor)->post('/admin/trainings', $payload)
            ->assertRedirect(route('admin.trainings.index'));

        // Duplicate title produces unique slug automatically
        $this->actingAs($editor)->post('/admin/trainings', $payload)
            ->assertRedirect(route('admin.trainings.index'));

        $this->assertDatabaseHas('trainings', ['slug' => 'sertifikasi-ppgd-gawat-darurat']);
        $this->assertDatabaseHas('trainings', ['slug' => 'sertifikasi-ppgd-gawat-darurat-2']);

        $created = Training::query()->where('slug', 'sertifikasi-ppgd-gawat-darurat-2')->firstOrFail();
        $this->actingAs($editor)->delete(route('admin.trainings.destroy', $created))
            ->assertRedirect(route('admin.trainings.index'));

        $this->assertDatabaseMissing('trainings', ['id' => $created->id]);
    }

    public function test_editor_can_crud_articles_and_view_published_article_publicly(): void
    {
        $editor = User::query()->where('role', 'editor')->firstOrFail();

        $this->actingAs($editor)->post('/admin/articles', [
            'title' => 'Meratus Medika Buka Klinik Simulasi Modern',
            'category' => 'berita',
            'excerpt' => 'Klinik simulasi modern kini hadir untuk mahasiswa keperawatan.',
            'body' => 'Berita lengkap tentang klinik simulasi modern di Meratus Medika.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::query()->where('slug', 'meratus-medika-buka-klinik-simulasi-modern')->firstOrFail();
        $this->get('/artikel/' . $article->slug)
            ->assertOk()
            ->assertSee('Meratus Medika Buka Klinik Simulasi Modern');
    }

    public function test_admin_can_login_and_logout_via_auth_routes(): void
    {
        $this->post('/login', [
            'email' => 'admin@meratusmedika.ac.id',
            'password' => 'AdminMeratus2026!',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }
}
