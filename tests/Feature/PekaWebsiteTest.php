<?php

namespace Tests\Feature;

use App\Models\Aspiration;
use App\Models\Event;
use App\Models\Post;
use App\Models\Program;
use App\Models\SiteProfile;
use App\Models\UmkmPartner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PekaWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_homepage_displays_all_peka_sections_and_seeded_data(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Rakyat Berdaya,')
            ->assertSee('Ekonomi Berjaya.')
            ->assertSee('KENALAN DULU, YUK!')
            ->assertSee('APA YANG KAMI PERCAYAI?')
            ->assertSee('APA TUJUAN KAMI?')
            ->assertSee('APA YANG KAMI PERJUANGKAN?')
            ->assertSee('KENAPA UMKM?')
            ->assertSee('PEKA Digitalisasi')
            ->assertSee('PEKA Market')
            ->assertSee('PEKA Edukasi')
            ->assertSee('PEKA Connect')
            ->assertSee('Dari Aspirasi, Menjadi Aksi.')
            ->assertSee('+62 823-2229-7840')
            ->assertSee('Achmad Mumtaz')
            ->assertSee('Surabaya, Indonesia')
            ->assertDontSee('halo@peka.or.id');
    }

    public function test_public_can_browse_news_directory_and_ruang_peka(): void
    {
        $post = Post::published()->firstOrFail();

        $this->get(route('news.index'))->assertOk()->assertSee($post->title);
        $this->get(route('news.show', $post))->assertOk()->assertSee($post->title);
        $this->get(route('ruang-peka'))->assertOk()->assertSee('Dari Aspirasi, Menjadi Aksi.');
        $this->get(route('umkm.directory'))->assertOk()->assertSee('Kopi Seduh Nusantara');
    }

    public function test_public_can_submit_aspiration_upvote_and_register_umkm(): void
    {
        $this->post(route('aspirations.store'), [
            'sender_name' => 'Budi Santoso',
            'business_name' => 'Batik Maju',
            'business_type' => 'Pelaku UMKM',
            'city' => 'Solo',
            'category' => 'Akses Pasar',
            'title' => 'Ekspansi Pasar Digital Batik',
            'message' => 'Kami ingin pendampingan masuk marketplace dan ekspor.',
        ])->assertRedirect();

        $asp = Aspiration::where('title', 'Ekspansi Pasar Digital Batik')->firstOrFail();
        $this->assertSame(1, $asp->upvotes);

        $this->postJson(route('aspirations.upvote', $asp))
            ->assertOk()
            ->assertJson(['upvotes' => 2, 'alreadyUpvoted' => false]);

        $program = Program::firstOrFail();
        $this->post(route('partners.store'), [
            'program_id' => $program->id,
            'business_name' => 'Keripik Nusantara',
            'owner_name' => 'Sari Dewi',
            'business_scale' => 'Perintis Usaha',
            'sector' => 'Kuliner & F&B',
            'city' => 'Malang',
            'whatsapp' => '081299998888',
            'description' => 'Keripik buah lokal organik tanpa pengawet.',
        ])->assertRedirect();

        $this->assertDatabaseHas('umkm_partners', [
            'business_name' => 'Keripik Nusantara',
            'status' => 'pending',
        ]);
    }

    public function test_admin_authentication_and_full_crud_workflows(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $admin = User::where('email', 'admin@peka.or.id')->firstOrFail();

        $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'peka2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Ringkasan Ekosistem PEKA');

        // Post CRUD
        $this->post(route('admin.posts.store'), [
            'title' => 'Berita Uji Coba PEKA',
            'category' => 'Berita Partai',
            'excerpt' => 'Ringkasan berita uji coba.',
            'content' => 'Konten lengkap berita uji coba PEKA untuk UMKM.',
            'status' => 'published',
        ])->assertRedirect(route('admin.posts.index'));

        $createdPost = Post::where('title', 'Berita Uji Coba PEKA')->firstOrFail();
        $this->put(route('admin.posts.update', $createdPost), [
            'title' => 'Berita Uji Coba PEKA Diedit',
            'category' => 'Kisah UMKM',
            'excerpt' => 'Ringkasan diperbarui.',
            'content' => 'Konten diperbarui.',
            'status' => 'published',
        ])->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseHas('posts', ['id' => $createdPost->id, 'title' => 'Berita Uji Coba PEKA Diedit']);
        $this->delete(route('admin.posts.destroy', $createdPost))->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $createdPost->id]);

        // Program CRUD
        $this->post(route('admin.programs.store'), [
            'name' => 'PEKA Ekspor',
            'badge' => 'Global',
            'tagline' => 'Produk lokal tembus dunia',
            'description' => 'Kurasi produk ekspor UMKM.',
            'benefits_text' => "Pelatihan ekspor\nAkses buyer",
            'target_audience' => 'UMKM Siap Ekspor',
            'icon' => 'sparkles',
            'accent_color' => 'blue',
            'sort_order' => 5,
            'is_active' => 1,
        ])->assertRedirect(route('admin.programs.index'));
        $prog = Program::where('name', 'PEKA Ekspor')->firstOrFail();
        $this->delete(route('admin.programs.destroy', $prog))->assertRedirect(route('admin.programs.index'));

        // SiteProfile Update
        $who = SiteProfile::where('key', 'who_are_we')->firstOrFail();
        $this->put(route('admin.profiles.update', $who), [
            'eyebrow' => $who->eyebrow,
            'title' => $who->title,
            'subtitle' => $who->subtitle,
            'content' => $who->content,
            'is_active' => 1,
        ])->assertRedirect(route('admin.profiles.index'));

        // Aspiration Moderation
        $asp = Aspiration::firstOrFail();
        $this->put(route('admin.aspirations.update', $asp), [
            'status' => 'selesai',
            'admin_response' => 'Sudah kami tindaklanjuti bersama mitra.',
            'is_public' => 1,
        ])->assertRedirect(route('admin.aspirations.index'));
        $this->assertDatabaseHas('aspirations', ['id' => $asp->id, 'status' => 'selesai']);

        // Partner CRUD
        $partner = UmkmPartner::firstOrFail();
        $this->put(route('admin.partners.update', $partner), [
            'program_id' => $partner->program_id,
            'business_name' => $partner->business_name,
            'owner_name' => $partner->owner_name,
            'business_scale' => $partner->business_scale,
            'sector' => $partner->sector,
            'city' => $partner->city,
            'whatsapp' => $partner->whatsapp,
            'description' => $partner->description,
            'status' => 'featured',
        ])->assertRedirect(route('admin.partners.index'));

        // Event CRUD
        $this->post(route('admin.events.store'), [
            'title' => 'Kopdar Pengusaha Muda PEKA',
            'event_type' => 'Temu UMKM',
            'location' => 'Surabaya',
            'event_date' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'quota' => 80,
            'description' => 'Diskusi kolaborasi rantai pasok lokal.',
            'is_published' => 1,
        ])->assertRedirect(route('admin.events.index'));
        $event = Event::where('title', 'Kopdar Pengusaha Muda PEKA')->firstOrFail();
        $this->delete(route('admin.events.destroy', $event))->assertRedirect(route('admin.events.index'));
    }
}
