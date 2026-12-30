<?php

namespace App\Filament\Resources\PaperSubmissions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class PaperSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Submission Information')
                    ->description('General information about the paper submission.')
                    ->icon('heroicon-o-document-text')
                    ->columns(2)
                    ->schema([
                        Hidden::make('user_id'),

                        TextInput::make('paper_id')
                            ->label('Paper Reference')
                            ->maxLength(255),

                        Select::make('participant_category')
                            ->options([
                                'student' => 'Student',
                                'researcher' => 'Researcher',
                                'professor' => 'Professor',
                                'professional' => 'Professional',
                            ])
                            ->required(),

                        Select::make('submission_type')
                            ->options([
                                'oral' => 'Oral Presentation',
                                'poster' => 'Poster',
                                'full_paper' => 'Full Paper',
                            ])
                            ->required(),

                        Select::make('language')
                            ->options([
                                'en' => 'English',
                                'fr' => 'French',
                                'ar' => 'Arabic',
                            ])
                            ->required(),

                        TextInput::make('track')
                            ->label('Research Track')
                            ->required(),

                        TextInput::make('title')
                            ->label('Paper Title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('abstract')
                            ->required()
                            ->rows(6)
                            ->columnSpanFull(),

                        Textarea::make('keywords')
                            ->label('Keywords')
                            ->helperText('Separate keywords with commas.')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),

                        Textarea::make('ai_usage')
                            ->label('AI Usage Declaration')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),


                    Section::make('Submission Files')
    ->description('Original documents submitted by the author. Read-only.')
    ->icon('heroicon-o-paper-clip')
    ->columns(2)
    ->schema([

        Placeholder::make('manuscript_preview')
            ->label('Manuscript PDF')
            ->content(function ($record) {
                if (! $record?->manuscript_path) {
                    return 'No PDF uploaded.';
                }

                $url = route(
                    'admin.paper-submissions.files.download',
                    [$record, 'manuscript']
                );

                return new HtmlString('
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="rounded-lg bg-danger-50 p-3">
                                <x-heroicon-o-document-text class="w-7 h-7 text-danger-600"/>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-950 dark:text-white">Manuscript.pdf</div>
                                <div class="text-xs text-gray-500">Original submitted PDF</div>
                            </div>
                        </div>
                        <a href="'.e($url).'"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-primary-600">
                            <span>Download PDF</span>
                            <span>↓</span>
                        </a>
                    </div>
                ');
            }),

        Placeholder::make('source_file_preview')
            ->label('Source Document')
            ->content(function ($record) {
                if (! $record?->source_file_path) {
                    return 'No source file uploaded.';
                }

                $url = route(
                    'admin.paper-submissions.files.download',
                    [$record, 'source']
                );

                $extension = strtoupper(
                    pathinfo($record->source_file_path, PATHINFO_EXTENSION)
                );

                return new HtmlString('
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="rounded-lg bg-info-50 p-3">
                                <span class="font-bold text-info-600">'.$extension.'</span>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-950 dark:text-white">
                                    Source Document
                                </div>
                                <div class="text-xs text-gray-500">
                                    Original submitted '.$extension.' file
                                </div>
                            </div>
                        </div>
                        <a href="'.e($url).'"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-primary-600">
                            Download File ↓
                        </a>
                    </div>
                ');
            }),
    ]),
                
                    Section::make('Review & Status')
                    ->description('Manage the submission review process.')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->options([
                                'under_review' => 'Under Review',
                                'pending' => 'Pending',
                                'accepted' => 'Accepted',
                                'rejected' => 'Rejected',
                                'revision_required' => 'Revision Required',
                            ])
                            ->default('under_review')
                            ->required(),

                        DateTimePicker::make('submitted_at')
                            ->label('Submission Date')
                            ->seconds(false)
                            ->required(),
                    ]),

                Section::make('Author Confirmations')
                    ->description('Declarations confirmed by the submitting author.')
                    ->icon('heroicon-o-shield-check')
                    ->columns(2)
                    ->schema([
                        Toggle::make('originality_confirmed')
                            ->label('Originality Confirmed')
                            ->required(),

                        Toggle::make('anonymized_confirmed')
                            ->label('Anonymization Confirmed')
                            ->required(),

                        Toggle::make('similarity_check_confirmed')
                            ->label('Similarity Check Confirmed')
                            ->required(),

                        Toggle::make('presentation_confirmed')
                            ->label('Presentation Confirmed')
                            ->required(),

                        Toggle::make('privacy_confirmed')
                            ->label('Privacy Policy Confirmed')
                            ->required(),
                    ]),
            ]);
    }
}