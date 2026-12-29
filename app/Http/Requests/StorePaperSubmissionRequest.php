<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaperSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        $submissionTypes = $this->input('participant_category') === 'phd_student'
            ? [
                'option_a_abstract',
                'option_b_french_paper',
                'option_c_national_journal',
                'option_d_indexed_publication',
            ]
            : ['full_paper', 'short_paper'];

        $languages = match ($this->input('submission_type')) {
            'option_a_abstract' => ['en', 'fr', 'ar'],
            'option_b_french_paper' => ['fr'],
            default => ['en'],
        };

        $isAbstractOnly = $this->input('submission_type') === 'option_a_abstract';

        return [
            'participant_category' => ['required', 'string', Rule::in(['researcher_professional', 'phd_student'])],
            'submission_type' => ['required', 'string', Rule::in($submissionTypes)],
            'language' => ['required', 'string', Rule::in($languages)],
            'track' => ['required', 'string', Rule::in(config('genesis.tracks', []))],
            'title' => ['required', 'string', 'max:200'],
            'abstract' => ['required', 'string'],
            'keywords' => ['required', 'string'],
            'authors' => ['required', 'array', 'min:1', 'max:8'],
            'authors.*' => ['required', 'array'],
            'authors.*.first_name' => ['required', 'string', 'max:100'],
            'authors.*.last_name' => ['required', 'string', 'max:100'],
            'authors.*.email' => ['required', 'email', 'max:255'],
            'authors.*.affiliation' => ['required', 'string', 'max:255'],
            'authors.*.country' => ['required', 'string', 'max:100'],
            'corresponding_author' => ['required', 'integer', 'min:0', 'max:7'],
            'manuscript' => [
                $isAbstractOnly ? 'nullable' : 'required',
                'file',
                'mimes:pdf',
                'extensions:pdf',
                'max:10240',
            ],
            'source_file' => ['nullable', 'file', 'mimes:docx,zip', 'extensions:docx,zip', 'max:20480'],
            'declarations' => ['required', 'array'],
            'declarations.originality' => ['accepted'],
            'declarations.anonymized' => ['accepted'],
            'declarations.similarity_check' => ['accepted'],
            'declarations.presentation' => ['accepted'],
            'declarations.privacy' => ['accepted'],
            'ai_usage' => ['nullable', 'string', 'max:5000'],
            'website' => ['nullable', 'prohibited'],
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled('website')) {
                    $validator->errors()->add('website', 'The submission could not be accepted.');
                }

                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $submissionType = $this->string('submission_type')->toString();
                $abstractWords = preg_split(
                    '/\s+/u',
                    trim($this->string('abstract')->toString()),
                    -1,
                    PREG_SPLIT_NO_EMPTY,
                ) ?: [];
                $minimumWords = $submissionType === 'option_a_abstract' ? 300 : 150;
                $maximumWords = $submissionType === 'option_a_abstract' ? 500 : 250;

                if (count($abstractWords) < $minimumWords || count($abstractWords) > $maximumWords) {
                    $validator->errors()->add(
                        'abstract',
                        "The abstract must contain between {$minimumWords} and {$maximumWords} words.",
                    );
                }

                $keywords = array_values(array_filter(
                    array_map('trim', explode(',', $this->string('keywords')->toString())),
                    fn (string $keyword): bool => $keyword !== '',
                ));

                if (count($keywords) < 4 || count($keywords) > 6) {
                    $validator->errors()->add('keywords', 'Enter between 4 and 6 keywords, separated by commas.');
                }

                $normalizedKeywords = array_map('mb_strtolower', $keywords);

                if (count(array_unique($normalizedKeywords)) !== count($normalizedKeywords)) {
                    $validator->errors()->add('keywords', 'Keywords must be unique.');
                }

                $authors = $this->input('authors');
                $normalizedEmails = array_map(
                    fn (array $author): string => mb_strtolower(trim($author['email'])),
                    $authors,
                );

                if (count(array_unique($normalizedEmails)) !== count($normalizedEmails)) {
                    $validator->errors()->add('authors', 'Each author must use a different e-mail address.');
                }

                if ((int) $this->input('corresponding_author') >= count($authors)) {
                    $validator->errors()->add('corresponding_author', 'Select one of the listed authors as corresponding author.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'authors.*.first_name' => 'author first name',
            'authors.*.last_name' => 'author last name',
            'authors.*.email' => 'author e-mail',
            'authors.*.affiliation' => 'author affiliation',
            'authors.*.country' => 'author country',
            'declarations.originality' => 'originality declaration',
            'declarations.anonymized' => 'anonymization declaration',
            'declarations.similarity_check' => 'similarity-check declaration',
            'declarations.presentation' => 'presentation declaration',
            'declarations.privacy' => 'privacy declaration',
        ];
    }
}
