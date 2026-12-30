<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaperSubmission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PaperSubmissionFileController extends Controller
{
    public function download(PaperSubmission $submission, string $type)
    {
        Gate::authorize('view', $submission);

        $field = match ($type) {
            'manuscript' => 'manuscript_path',
            'source' => 'source_file_path',
            default => abort(404),
        };

        $path = $submission->{$field};

        abort_unless(
            $path && Storage::disk('private')->exists($path),
            404
        );

        return Storage::disk('private')->download($path);
    }
}