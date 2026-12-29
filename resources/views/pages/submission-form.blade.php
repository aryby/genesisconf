@extends('pages.layout')

@section('title', 'GENESIS 2027 - Submit a Paper')
@section('page-title', 'GENESIS 2027 – Paper Submission')
@section('page-intro', 'Please complete all required fields (*). The submission confirmation and paper ID will be sent to the e-mail addresses you provide.')

@section('page-content')
    <p><a href="{{ route('author-instructions') }}">Review the author instructions</a> before submitting. Full papers use the conference template and must be anonymized for double-blind review.</p>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Please correct the following fields:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('submission.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="well">
            <h3>1. Submission details</h3>

            <div class="control-group">
                <label for="participant_category">Participant category *</label>
                <select id="participant_category" name="participant_category" required>
                    <option value="">Select a category</option>
                    <option value="researcher_professional" @selected(old('participant_category') === 'researcher_professional')>Researcher / Professional</option>
                    <option value="phd_student" @selected(old('participant_category') === 'phd_student')>PhD student</option>
                </select>
                @error('participant_category')<span class="help-inline">{{ $message }}</span>@enderror
            </div>

            <div class="control-group">
                <label for="submission_type">Submission type *</label>
                <select id="submission_type" name="submission_type" required>
                    <option value="">Select a submission type</option>
                    @foreach ($submissionTypes as $value => $label)
                        <option value="{{ $value }}" data-doctoral="{{ str_starts_with($value, 'option_') ? '1' : '0' }}" @selected(old('submission_type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <span class="help-block">PhD students select option A–D. Option E (attendance only) requires registration but no paper submission.</span>
                @error('submission_type')<span class="help-inline">{{ $message }}</span>@enderror
            </div>

            <div class="control-group">
                <label for="language">Language *</label>
                <select id="language" name="language" required>
                    <option value="">Select a language</option>
                    <option value="en" @selected(old('language') === 'en')>English</option>
                    <option value="fr" @selected(old('language') === 'fr')>French</option>
                    <option value="ar" @selected(old('language') === 'ar')>Arabic</option>
                </select>
                <span id="language-help" class="help-block">Regular papers and options C–D are in English; option B is in French; option A abstracts may be English, French or Arabic.</span>
                @error('language')<span class="help-inline">{{ $message }}</span>@enderror
            </div>

            <div class="control-group">
                <label for="track">Track *</label>
                <select id="track" name="track" required>
                    <option value="">Select the closest track</option>
                    @foreach ($tracks as $track)
                        <option value="{{ $track }}" @selected(old('track') === $track)>{{ $track }}</option>
                    @endforeach
                </select>
                @error('track')<span class="help-inline">{{ $message }}</span>@enderror
            </div>

            <div class="control-group">
                <label for="title">Paper title *</label>
                <input id="title" name="title" type="text" maxlength="200" value="{{ old('title') }}" required>
                @error('title')<span class="help-inline">{{ $message }}</span>@enderror
            </div>

            <div class="control-group">
                <label for="abstract">Abstract *</label>
                <textarea id="abstract" name="abstract" rows="8" required>{{ old('abstract') }}</textarea>
                <span id="abstract-help" class="help-block">150–250 words for papers; 300–500 words for option A.</span>
                @error('abstract')<span class="help-inline">{{ $message }}</span>@enderror
            </div>

            <div class="control-group">
                <label for="keywords">Keywords *</label>
                <input id="keywords" name="keywords" type="text" value="{{ old('keywords') }}" placeholder="Separate 4–6 keywords with commas" required>
                @error('keywords')<span class="help-inline">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="well">
            <h3>2. Authors</h3>
            <p>Add every author in the order they should appear in the program and publication. Up to eight authors are accepted; exactly one corresponding author is required.</p>
            <div id="authors-list">
                @foreach ($authors as $index => $author)
                    <fieldset class="well author-block" data-author-block>
                        <legend>Author <span data-author-number>{{ $index + 1 }}</span></legend>
                        <div class="control-group">
                            <label data-label-for="first_name" for="author-{{ $index }}-first_name">First name *</label>
                            <input id="author-{{ $index }}-first_name" data-author-field="first_name" name="authors[{{ $index }}][first_name]" type="text" value="{{ old("authors.{$index}.first_name", $author['first_name'] ?? '') }}" maxlength="100" required>
                            @error("authors.{$index}.first_name")<span class="help-inline">{{ $message }}</span>@enderror
                        </div>
                        <div class="control-group">
                            <label data-label-for="last_name" for="author-{{ $index }}-last_name">Last name *</label>
                            <input id="author-{{ $index }}-last_name" data-author-field="last_name" name="authors[{{ $index }}][last_name]" type="text" value="{{ old("authors.{$index}.last_name", $author['last_name'] ?? '') }}" maxlength="100" required>
                            @error("authors.{$index}.last_name")<span class="help-inline">{{ $message }}</span>@enderror
                        </div>
                        <div class="control-group">
                            <label data-label-for="email" for="author-{{ $index }}-email">E-mail *</label>
                            <input id="author-{{ $index }}-email" data-author-field="email" name="authors[{{ $index }}][email]" type="email" value="{{ old("authors.{$index}.email", $author['email'] ?? '') }}" maxlength="255" required>
                            @error("authors.{$index}.email")<span class="help-inline">{{ $message }}</span>@enderror
                        </div>
                        <div class="control-group">
                            <label data-label-for="affiliation" for="author-{{ $index }}-affiliation">Affiliation (laboratory, institution) *</label>
                            <input id="author-{{ $index }}-affiliation" data-author-field="affiliation" name="authors[{{ $index }}][affiliation]" type="text" value="{{ old("authors.{$index}.affiliation", $author['affiliation'] ?? '') }}" maxlength="255" required>
                            @error("authors.{$index}.affiliation")<span class="help-inline">{{ $message }}</span>@enderror
                        </div>
                        <div class="control-group">
                            <label data-label-for="country" for="author-{{ $index }}-country">Country *</label>
                            <input id="author-{{ $index }}-country" data-author-field="country" name="authors[{{ $index }}][country]" type="text" value="{{ old("authors.{$index}.country", $author['country'] ?? '') }}" maxlength="100" autocomplete="country-name" required>
                            @error("authors.{$index}.country")<span class="help-inline">{{ $message }}</span>@enderror
                        </div>
                        <label class="checkbox">
                            <input type="checkbox" data-same-affiliation> Same affiliation and country as Author 1
                        </label>
                        <label class="radio">
                            <input type="radio" name="corresponding_author" data-corresponding-author value="{{ $index }}" @checked((string) old('corresponding_author', '0') === (string) $index) required>
                            Corresponding author
                        </label>
                        <button type="button" class="btn" data-move-up aria-label="Move author up">↑</button>
                        <button type="button" class="btn" data-move-down aria-label="Move author down">↓</button>
                        <button type="button" class="btn btn-danger" data-remove-author>Remove author</button>
                    </fieldset>
                @endforeach
            </div>
            @error('authors')<p class="text-error">{{ $message }}</p>@enderror
            @error('corresponding_author')<p class="text-error">{{ $message }}</p>@enderror
            <button type="button" class="btn" id="add-author">+ Add author</button>
        </div>

        <div class="well">
            <h3>3. Files</h3>
            <div class="control-group">
                <label for="manuscript">Anonymized manuscript (PDF, maximum 10 MB) *</label>
                <input id="manuscript" name="manuscript" type="file" accept=".pdf,application/pdf">
                <span id="manuscript-help" class="help-block">Required for all submissions except option A (abstract only).</span>
                @error('manuscript')<span class="help-inline">{{ $message }}</span>@enderror
            </div>
            <div class="control-group">
                <label for="source_file">Source file (DOCX or ZIP of LaTeX, maximum 20 MB)</label>
                <input id="source_file" name="source_file" type="file" accept=".docx,.zip">
                @error('source_file')<span class="help-inline">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="well">
            <h3>4. Declarations</h3>
            @php
                $declarations = [
                    'originality' => 'This work is original, unpublished and not under review elsewhere.',
                    'anonymized' => 'The manuscript is anonymized for double-blind review.',
                    'similarity_check' => 'I agree that the submission is checked with similarity-detection software.',
                    'presentation' => 'At least one author will register and present the paper at GENESIS 2027.',
                    'privacy' => 'I agree to the processing of my personal data for the conference.',
                ];
            @endphp
            @foreach ($declarations as $key => $label)
                <div class="control-group">
                    <label class="checkbox" for="declaration-{{ $key }}">
                        <input id="declaration-{{ $key }}" type="checkbox" name="declarations[{{ $key }}]" value="1" @checked(old("declarations.{$key}")) required>
                        {{ $label }} *
                    </label>
                    @error("declarations.{$key}")<span class="help-inline">{{ $message }}</span>@enderror
                </div>
            @endforeach
            <div class="control-group">
                <label for="ai_usage">Use of generative AI (optional)</label>
                <textarea id="ai_usage" name="ai_usage" rows="3" maxlength="5000">{{ old('ai_usage') }}</textarea>
                <span class="help-block">Describe any generative AI tools used and how. AI tools may not be listed as authors.</span>
            </div>
            <div class="visually-hidden" aria-hidden="true">
                <label for="website">Leave this field empty</label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Submit paper</button>
        <a class="btn" href="{{ route('submission') }}">Cancel</a>
    </form>
@endsection

@push('styles')
    <style>
        .author-block legend { margin-bottom: 12px; }
        .author-block .control-group { margin-bottom: 12px; }
        .author-block input[type="text"],
        .author-block input[type="email"],
        form textarea { width: min(100%, 560px); }
        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const category = document.getElementById('participant_category');
            const submissionType = document.getElementById('submission_type');
            const language = document.getElementById('language');
            const manuscript = document.getElementById('manuscript');
            const abstractHelp = document.getElementById('abstract-help');
            const manuscriptHelp = document.getElementById('manuscript-help');
            const authorsList = document.getElementById('authors-list');
            const addAuthorButton = document.getElementById('add-author');

            function updateSubmissionOptions() {
                const isDoctoral = category.value === 'phd_student';

                Array.from(submissionType.options).forEach(function (option) {
                    if (!option.value) {
                        return;
                    }

                    option.hidden = (option.dataset.doctoral === '1') !== isDoctoral;
                });

                const selectedOption = submissionType.selectedOptions[0];
                if (selectedOption && selectedOption.value && selectedOption.hidden) {
                    submissionType.value = '';
                }
            }

            function updateSubmissionRequirements() {
                const type = submissionType.value;
                const abstractOnly = type === 'option_a_abstract';
                const allowedLanguages = type === 'option_a_abstract'
                    ? ['en', 'fr', 'ar']
                    : type === 'option_b_french_paper' ? ['fr'] : ['en'];

                Array.from(language.options).forEach(function (option) {
                    option.disabled = option.value !== '' && !allowedLanguages.includes(option.value);
                });

                if (language.value && !allowedLanguages.includes(language.value)) {
                    language.value = '';
                }

                abstractHelp.textContent = abstractOnly
                    ? '300–500 words for option A.'
                    : '150–250 words for papers.';
                manuscript.required = !abstractOnly;
                manuscriptHelp.textContent = abstractOnly
                    ? 'Optional for option A (abstract only).'
                    : 'Required for this submission type. Upload the anonymized PDF.';
            }

            function updateAuthors() {
                const blocks = Array.from(authorsList.querySelectorAll('[data-author-block]'));

                blocks.forEach(function (block, index) {
                    block.querySelector('[data-author-number]').textContent = index + 1;
                    block.querySelectorAll('[data-author-field]').forEach(function (field) {
                        const fieldName = field.dataset.authorField;
                        field.name = `authors[${index}][${fieldName}]`;
                        field.id = `author-${index}-${fieldName}`;
                        block.querySelector(`[data-label-for="${fieldName}"]`).htmlFor = field.id;
                    });
                    block.querySelector('[type="radio"]').value = index;
                    block.querySelector('[type="radio"]').name = 'corresponding_author';
                    block.querySelector('[data-remove-author]').hidden = blocks.length === 1;
                    block.querySelector('[data-move-up]').disabled = index === 0;
                    block.querySelector('[data-move-down]').disabled = index === blocks.length - 1;
                });

                if (!blocks.some((block) => block.querySelector('[type="radio"]').checked)) {
                    blocks[0].querySelector('[type="radio"]').checked = true;
                }

                addAuthorButton.disabled = blocks.length >= 8;
            }

            category.addEventListener('change', updateSubmissionOptions);
            submissionType.addEventListener('change', updateSubmissionRequirements);

            addAuthorButton.addEventListener('click', function () {
                const blocks = authorsList.querySelectorAll('[data-author-block]');
                if (blocks.length >= 8) {
                    return;
                }

                const clone = blocks[0].cloneNode(true);
                clone.querySelectorAll('.help-inline').forEach(function (message) {
                    message.remove();
                });
                clone.querySelectorAll('input').forEach(function (input) {
                    if (input.type === 'radio' || input.type === 'checkbox') {
                        input.checked = false;
                    } else {
                        input.value = '';
                    }
                });
                authorsList.appendChild(clone);
                updateAuthors();
            });

            authorsList.addEventListener('click', function (event) {
                const button = event.target.closest('button');
                if (!button) {
                    return;
                }

                const block = button.closest('[data-author-block]');
                if (button.matches('[data-remove-author]')) {
                    if (authorsList.querySelectorAll('[data-author-block]').length > 1) {
                        block.remove();
                    }
                } else if (button.matches('[data-move-up]') && block.previousElementSibling) {
                    authorsList.insertBefore(block, block.previousElementSibling);
                } else if (button.matches('[data-move-down]') && block.nextElementSibling) {
                    authorsList.insertBefore(block.nextElementSibling, block);
                }

                updateAuthors();
            });

            authorsList.addEventListener('change', function (event) {
                if (!event.target.matches('[data-same-affiliation]')) {
                    return;
                }

                const blocks = Array.from(authorsList.querySelectorAll('[data-author-block]'));
                const block = event.target.closest('[data-author-block]');
                if (event.target.checked && blocks[0] !== block) {
                    ['affiliation', 'country'].forEach(function (fieldName) {
                        block.querySelector(`[data-author-field="${fieldName}"]`).value =
                            blocks[0].querySelector(`[data-author-field="${fieldName}"]`).value;
                    });
                }
            });

            updateSubmissionOptions();
            updateSubmissionRequirements();
            updateAuthors();
        });
    </script>
@endpush
