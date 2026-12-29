<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaperSubmissionRequest;
use App\Mail\SubmissionConfirmation;
use App\Models\PaperSubmission;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Throwable;
use Illuminate\Validation\ValidationException;

class SubmissionController extends Controller
{
    public function create(): View
    {
        $authenticatedUser = Auth::user();
        $nameParts = $authenticatedUser instanceof User
            ? (preg_split('/\s+/u', trim($authenticatedUser->name), -1, PREG_SPLIT_NO_EMPTY) ?: [])
            : [];
        $firstName = array_shift($nameParts) ?? '';
        $defaultAuthors = [[
            'first_name' => $firstName,
            'last_name' => implode(' ', $nameParts),
            'email' => $authenticatedUser instanceof User ? $authenticatedUser->email : '',
            'affiliation' => '',
            'country' => '',
        ]];
        $oldAuthors = old('authors');
        $authors = is_array($oldAuthors)
            ? array_slice(array_values(array_filter($oldAuthors, 'is_array')), 0, 8)
            : [];

        return view('pages.submission-form', [
            'tracks' => config('genesis.tracks'),
            'submissionTypes' => config('genesis.submission_types'),
            'authors' => $authors !== [] ? $authors : $defaultAuthors,
        ]);
    }

    public function store(StorePaperSubmissionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $authors = $validated['authors'];
        $primaryAuthor = $authors[0];
        $primaryEmail = Str::lower($primaryAuthor['email']);
        $authenticatedUser = $request->user();

        if ($authenticatedUser instanceof User && Str::lower($authenticatedUser->email) !== $primaryEmail) {
            return back()
                ->withInput()
                ->withErrors(['authors.0.email' => 'The first author e-mail must match your signed-in account.']);
        }

        if (! ($authenticatedUser instanceof User) && User::query()
            ->whereRaw('LOWER(email) = ?', [$primaryEmail])
            ->exists()) {
            return back()
                ->withInput()
                ->withErrors(['authors.0.email' => 'This e-mail already has an account. Sign in to the author portal before submitting.']);
        }

        $storedPaths = [];
        $newAccountCreated = false;

        try {
            foreach (['manuscript', 'source_file'] as $fileField) {
                if (! $request->hasFile($fileField)) {
                    continue;
                }

                $path = $request->file($fileField)->store('paper-submissions', 'local');

                if (! is_string($path)) {
                    throw new RuntimeException("Unable to store the {$fileField} file.");
                }

                $storedPaths[$fileField] = $path;
            }

            [$submission, $submitter] = DB::transaction(function () use (
                $authenticatedUser,
                $authors,
                $primaryAuthor,
                $primaryEmail,
                $validated,
                $storedPaths,
                &$newAccountCreated,
            ): array {
                $submitter = $authenticatedUser;

                if (! ($submitter instanceof User)) {
                    $submitter = User::query()->firstOrCreate(
                        ['email' => $primaryEmail],
                        [
                            'name' => trim($primaryAuthor['first_name'] . ' ' . $primaryAuthor['last_name']),
                            'password' => Str::random(64),
                        ],
                    );

                    if (! $submitter->wasRecentlyCreated) {
                        throw ValidationException::withMessages([
                            'authors.0.email' => 'This e-mail already has an account. Sign in to the author portal before submitting.',
                        ]);
                    }

                    $newAccountCreated = true;
                }

                Role::findOrCreate('author', 'web');
                $submitter->assignRole('author');

                $submission = PaperSubmission::query()->create([
                    'user_id' => $submitter->id,
                    'participant_category' => $validated['participant_category'],
                    'submission_type' => $validated['submission_type'],
                    'language' => $validated['language'],
                    'track' => $validated['track'],
                    'title' => $validated['title'],
                    'abstract' => $validated['abstract'],
                    'keywords' => array_map('trim', explode(',', $validated['keywords'])),
                    'ai_usage' => $validated['ai_usage'] ?? null,
                    'manuscript_path' => $storedPaths['manuscript'] ?? null,
                    'source_file_path' => $storedPaths['source_file'] ?? null,
                    'status' => 'under_review',
                    'originality_confirmed' => true,
                    'anonymized_confirmed' => true,
                    'similarity_check_confirmed' => true,
                    'presentation_confirmed' => true,
                    'privacy_confirmed' => true,
                    'submitted_at' => now(),
                ]);

                $submission->update([
                    'paper_id' => 'GENESIS27-' . $submission->id,
                ]);

                foreach ($authors as $position => $author) {
                    $submission->authors()->create([
                        'position' => $position + 1,
                        'first_name' => $author['first_name'],
                        'last_name' => $author['last_name'],
                        'email' => Str::lower($author['email']),
                        'affiliation' => $author['affiliation'],
                        'country' => $author['country'],
                        'is_corresponding' => (int) $validated['corresponding_author'] === $position,
                    ]);
                }

                return [$submission, $submitter];
            });
        } catch (Throwable $exception) {
            if ($storedPaths !== []) {
                Storage::disk('local')->delete(array_values($storedPaths));
            }

            throw $exception;
        }

        if (! $submitter->hasVerifiedEmail()) {
            $submitter->sendEmailVerificationNotification();
        }

        if ($newAccountCreated) {
            Auth::login($submitter);
            $request->session()->regenerate();
        }

        $submission->load('authors');

        foreach ($submission->authors as $author) {
            Mail::to($author->email)->send(new SubmissionConfirmation($submission));
        }

        return redirect()
            ->route('submission.received')
            ->with('submission_receipt', $submission->paper_id);
    }

    public function received(Request $request): View
    {
        $paperId = $request->session()->get('submission_receipt');
        abort_unless(is_string($paperId) && $paperId !== '', 404);

        return view('pages.submission-received', ['paperId' => $paperId]);
    }
}
