<?php

namespace Tests\Feature;

use App\Filament\Resources\Enquiries\Pages\ListEnquiries;
use App\Filament\Resources\Enquiries\Pages\ViewEnquiry;
use App\Filament\Resources\JournalArticles\Pages\CreateJournalArticle;
use App\Filament\Resources\JournalArticles\Pages\ListJournalArticles;
use App\Filament\Resources\Treasures\Pages\EditTreasure;
use App\Filament\Resources\Treasures\Pages\ListTreasures;
use App\Models\Enquiry;
use App\Models\JournalArticle;
use App\Models\Treasure;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create(['email' => 'admin@example.test', 'password' => 'a-long-test-password']);
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('sildel:import-content')->assertSuccessful();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Sildel Admin');
    }

    public function test_login_works_for_admins_only(): void
    {
        $this->admin();

        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@example.test', 'password' => 'wrong-password'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);
        $this->assertGuest();

        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@example.test', 'password' => 'a-long-test-password'])
            ->call('authenticate')
            ->assertHasNoFormErrors();
        $this->assertAuthenticated();
    }

    public function test_a_user_without_admin_rights_cannot_open_the_panel(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_admin_sees_all_sections(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin')->assertOk();
        $this->get('/admin/treasures')->assertOk()->assertSee('Abyss');
        $this->get('/admin/journal-articles')->assertOk();
        $this->get('/admin/enquiries')->assertOk();

        Livewire::test(ListTreasures::class)->assertCanSeeTableRecords(Treasure::query()->limit(5)->get());
        Livewire::test(ListJournalArticles::class)->assertCanSeeTableRecords(JournalArticle::query()->limit(5)->get());
    }

    public function test_import_copies_every_piece_and_article(): void
    {
        $this->assertSame(count(config('treasures.products')), Treasure::count());
        $this->assertSame(count(config('journal.articles')), JournalArticle::count());
        $this->assertNotEmpty(JournalArticle::firstWhere('slug', 'how-to-care-for-cork-furniture-and-decor')->content['pt']['body'] ?? null);
    }

    public function test_a_new_article_written_in_the_admin_appears_on_the_site(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateJournalArticle::class)
            ->fillForm([
                'slug' => 'a-test-article',
                'date' => '2026-12-01',
                'published' => true,
                'content.en.title' => 'A Test Article About Cork',
                'content.en.excerpt' => 'A short summary for the test.',
                'content.en.topic' => 'Care',
                'content.en.body' => "## A heading\n\nSome **bold** text.",
                'content.pt.title' => 'Um Artigo de Teste',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->get('/journal/a-test-article')->assertOk()
            ->assertSee('A Test Article About Cork')
            ->assertSee('<h2>A heading</h2>', false);
        // Portuguese title is used, the untranslated body falls back to English.
        $this->get('/pt/journal/a-test-article')->assertOk()
            ->assertSee('Um Artigo de Teste')
            ->assertSee('<h2>A heading</h2>', false);
        $this->get('/journal')->assertSee('A Test Article About Cork');
    }

    public function test_editing_a_piece_changes_the_product_page_and_unpublishing_hides_it(): void
    {
        $this->actingAs($this->admin());
        $piece = Treasure::firstWhere('slug', 'marlin');

        Livewire::test(EditTreasure::class, ['record' => $piece->getRouteKey()])
            ->fillForm(['content.en.weight' => '4.5 kg'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/treasures/marlin')->assertOk()->assertSee('4.5 kg');

        // Unpublished pieces leave the catalogue (checked on a fresh repository: within one test
        // the router keeps the controller, and its repository, from the request above).
        $piece->refresh()->update(['published' => false]);
        $this->assertNull((new \App\Content\DatabaseContentRepository)->product('marlin', 'en'));
    }

    public function test_enquiries_can_be_read_but_not_created(): void
    {
        $this->actingAs($this->admin());
        $enquiry = Enquiry::create(['name' => 'Ana', 'email' => 'ana@example.test', 'subject' => 'Marlin', 'message' => 'Is it available?', 'locale' => 'pt']);

        Livewire::test(ListEnquiries::class)->assertCanSeeTableRecords([$enquiry]);
        Livewire::test(ViewEnquiry::class, ['record' => $enquiry->getRouteKey()])->assertSee('Is it available?');
        $this->get('/admin/enquiries/create')->assertNotFound();
    }
}
