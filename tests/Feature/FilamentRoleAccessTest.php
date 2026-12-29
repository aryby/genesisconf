<?php

namespace Tests\Feature;

use App\Models\HomeScreen;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FilamentRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_accounts_are_limited_to_their_role_panel_and_permissions(): void
    {
        $this->seed(DatabaseSeeder::class);

        $accounts = [
            'admin@gensis.org' => 'admin',
            'reviewer@gensis.org' => 'reviewer',
            'author@gensis.org' => 'author',
            'cordinateur@gensis.org' => 'cordinateur',
        ];

        foreach ($accounts as $email => $role) {
            $user = User::whereEmail($email)->firstOrFail();

            $this->assertTrue($user->hasRole($role));
            $this->assertTrue($user->canAccessPanel(Filament::getPanel($role)));
            $this->assertTrue(Hash::check('password', $user->password));

            foreach (array_values($accounts) as $otherRole) {
                if ($otherRole !== $role) {
                    $this->assertFalse($user->canAccessPanel(Filament::getPanel($otherRole)));
                }
            }
        }

        $reviewer = User::whereEmail('reviewer@gensis.org')->firstOrFail();
        $author = User::whereEmail('author@gensis.org')->firstOrFail();
        $cordinateur = User::whereEmail('cordinateur@gensis.org')->firstOrFail();
        $admin = User::whereEmail('admin@gensis.org')->firstOrFail();
        $homeScreen = new HomeScreen;

        $this->assertTrue($reviewer->can('viewAny', HomeScreen::class));
        $this->assertFalse($reviewer->can('create', HomeScreen::class));
        $this->assertTrue($author->can('create', HomeScreen::class));
        $this->assertFalse($author->can('delete', $homeScreen));
        $this->assertTrue($cordinateur->can('delete', $homeScreen));
        $this->assertTrue($admin->can('delete', $homeScreen));
    }

    public function test_each_role_panel_renders_its_login_page(): void
    {
        foreach (['admin', 'reviewer', 'cordinateur', 'author'] as $panel) {
            $this->get("/{$panel}/login")->assertOk();
        }
    }

    public function test_author_can_open_home_screen_create_page(): void
    {
        $this->seed(DatabaseSeeder::class);

        $author = User::whereEmail('author@gensis.org')->firstOrFail();

        $this->actingAs($author)
            ->get('/author/home-screens/create')
            ->assertOk();
    }

    public function test_reviewer_can_read_but_cannot_create_or_access_admin_panel(): void
    {
        $this->seed(DatabaseSeeder::class);

        $reviewer = User::whereEmail('reviewer@gensis.org')->firstOrFail();

        $this->actingAs($reviewer)
            ->get('/reviewer/home-screens')
            ->assertOk();

        $this->actingAs($reviewer)
            ->get('/reviewer/home-screens/create')
            ->assertForbidden();

        $this->actingAs($reviewer)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_home_screen_highlights_are_persisted_as_an_array(): void
    {
        $homeScreen = HomeScreen::factory()->create([
            'highlights' => ['First highlight', 'Second highlight'],
        ]);

        $this->assertSame(
            ['First highlight', 'Second highlight'],
            $homeScreen->fresh()->highlights,
        );
    }
}
