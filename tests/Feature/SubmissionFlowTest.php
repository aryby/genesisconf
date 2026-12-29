<?php

namespace Tests\Feature;

use App\Mail\SubmissionConfirmation;
use App\Models\PaperSubmission;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Auth\Notifications\VerifyEmail;
use Tests\TestCase;

class SubmissionFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_submission_button_opens_the_local_paper_form(): void
    {
        $response = $this->get(route('submission'));

        $response->assertOk()
            ->assertSee('href="' . route('submission.create') . '">Submit your paper</a>', false);

        $this->get(route('submission.create'))
            ->assertOk()
            ->assertSee('GENESIS 2027 – Paper Submission')
            ->assertSee('Anonymized manuscript');
    }

    public function test_valid_submission_creates_an_author_account_and_sends_receipts(): void
    {
        $this->seed(DatabaseSeeder::class);
        Mail::fake();
        Notification::fake();
        Storage::fake('local');

        $response = $this->post(route('submission.store'), $this->validSubmissionPayload([
            'manuscript' => UploadedFile::fake()->create('paper.pdf', 128, 'application/pdf'),
        ]));

        $response->assertRedirect(route('submission.received'))
            ->assertSessionHas('submission_receipt', 'GENESIS27-1');

        $submission = PaperSubmission::query()->with('authors')->firstOrFail();
        $submitter = User::query()->where('email', 'lead.author@example.org')->firstOrFail();

        $this->assertSame('GENESIS27-1', $submission->paper_id);
        $this->assertSame('under_review', $submission->status);
        $this->assertCount(2, $submission->authors);
        $this->assertTrue($submission->authors[1]->is_corresponding);
        $this->assertTrue($submitter->hasRole('author'));
        $this->assertAuthenticatedAs($submitter);

        Storage::disk('local')->assertExists($submission->manuscript_path);
        Mail::assertSent(SubmissionConfirmation::class, 2);
        Notification::assertSentTo($submitter, VerifyEmail::class);
    }

    public function test_option_a_abstract_submission_does_not_require_a_manuscript(): void
    {
        $this->seed(DatabaseSeeder::class);
        Mail::fake();
        Notification::fake();
        Storage::fake('local');
        $payload = $this->validSubmissionPayload([
            'participant_category' => 'phd_student',
            'submission_type' => 'option_a_abstract',
            'language' => 'ar',
            'abstract' => str_repeat('abstract ', 300),
            'corresponding_author' => 0,
        ]);
        unset($payload['manuscript']);

        $response = $this->post(route('submission.store'), $payload);

        $response->assertRedirect(route('submission.received'));
        $submission = PaperSubmission::query()->firstOrFail();
        $this->assertNull($submission->manuscript_path);
        $this->assertSame('option_a_abstract', $submission->submission_type);
    }

    public function test_invalid_abstract_does_not_create_a_submission_or_account(): void
    {
        Mail::fake();
        Notification::fake();
        Storage::fake('local');
        $payload = $this->validSubmissionPayload([
            'abstract' => 'This abstract is too short.',
            'manuscript' => UploadedFile::fake()->create('paper.pdf', 128, 'application/pdf'),
        ]);

        $response = $this->post(route('submission.store'), $payload);

        $response->assertSessionHasErrors('abstract');
        $this->assertDatabaseCount('paper_submissions', 0);
        $this->assertDatabaseCount('users', 0);
        Mail::assertNothingSent();
        Notification::assertNothingSent();
        Storage::disk('local')->assertDirectoryEmpty('paper-submissions');
    }

    public function test_an_existing_account_cannot_be_claimed_by_a_guest_submission(): void
    {
        Mail::fake();
        Notification::fake();
        Storage::fake('local');
        User::factory()->create(['email' => 'lead.author@example.org']);

        $response = $this->post(route('submission.store'), $this->validSubmissionPayload([
            'manuscript' => UploadedFile::fake()->create('paper.pdf', 128, 'application/pdf'),
        ]));

        $response->assertSessionHasErrors('authors.0.email');
        $this->assertDatabaseCount('paper_submissions', 0);
        $this->assertGuest();
        Mail::assertNothingSent();
        Notification::assertNothingSent();
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function validSubmissionPayload(array $overrides = []): array
    {
        return array_replace_recursive([
            'participant_category' => 'researcher_professional',
            'submission_type' => 'full_paper',
            'language' => 'en',
            'track' => 'Digital Technologies and Artificial Intelligence',
            'title' => 'An anonymized study of digital transformation',
            'abstract' => str_repeat('research ', 150),
            'keywords' => 'digital transformation, artificial intelligence, sustainability, business analytics',
            'authors' => [
                [
                    'first_name' => 'Lead',
                    'last_name' => 'Author',
                    'email' => 'lead.author@example.org',
                    'affiliation' => 'Research Laboratory',
                    'country' => 'Morocco',
                ],
                [
                    'first_name' => 'Second',
                    'last_name' => 'Author',
                    'email' => 'second.author@example.org',
                    'affiliation' => 'Research Laboratory',
                    'country' => 'France',
                ],
            ],
            'corresponding_author' => 1,
            'declarations' => [
                'originality' => '1',
                'anonymized' => '1',
                'similarity_check' => '1',
                'presentation' => '1',
                'privacy' => '1',
            ],
            'website' => '',
        ], $overrides);
    }
}
