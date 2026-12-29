<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConferenceContentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_remaining_conference_pages_render_their_documented_content(): void
    {
        $pages = [
            ['/author-instructions', 'Anonymization for double-blind review'],
            ['/submission', 'Double-blind peer review'],
            ['/publication', 'Journal special issues (confirmed)'],
            ['/program', 'Program at a glance (provisional)'],
            ['/registration', 'Moroccan PhD student fees'],
            ['/venue', 'Getting there'],
            ['/contact', 'Submissions and reviews'],
        ];

        foreach ($pages as [$uri, $content]) {
            $this->get($uri)
                ->assertOk()
                ->assertSee($content);
        }
    }

    public function test_navigation_links_to_each_documented_conference_section(): void
    {
        $response = $this->get('/author-instructions');

        $response->assertOk();

        $navigationLinks = [
            'home' => 'HOME',
            'about' => 'ABOUT',
            'committee' => 'COMMITTEES',
            'call-for-papers' => 'CALL FOR PAPERS',
            'author-instructions' => 'AUTHOR INSTRUCTIONS',
            'submission' => 'SUBMISSION &amp; REVIEW',
            'publication' => 'PUBLICATION',
            'program' => 'PROGRAM &amp; KEYNOTES',
            'registration' => 'REGISTRATION',
            'venue' => 'VENUE',
            'contact' => 'CONTACT',
        ];

        foreach ($navigationLinks as $routeName => $label) {
            $response->assertSee('href="'.route($routeName).'">'.$label.'</a>', false);
        }
    }
}
