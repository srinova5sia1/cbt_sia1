<?php

namespace App\Filament\Resources\Questions\Schemas;

use App\Models\Subject;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class QuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->options(
                        Subject::query()
                            ->where('is_active', true)
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->placeholder('Pilih Mata Pelajaran'),

                Textarea::make('payload')
                    ->label('Soal')
                    ->placeholder('Masukkan soal...')
                    ->rows(5)
                    ->columnSpanFull()
                    ->required(),

                TextInput::make('score')
                    ->label('Nilai')
                    ->numeric()
                    ->default(1)
                    ->minValue(1)
                    ->required(),

                Textarea::make('description')
                    ->label('Keterangan')
                    ->placeholder('Keterangan tambahan...')
                    ->rows(3)
                    ->columnSpanFull(),

                Repeater::make('answers')
                    ->label('Pilihan Jawaban')
                    ->relationship('answers')
                    ->schema([
                        TextInput::make('text')
                            ->label('Jawaban')
                            ->placeholder('Masukkan pilihan jawaban...')
                            ->required()
                            ->columnSpanFull(),

                        Toggle::make('is_correct')
                            ->label('Jawaban Benar')
                            ->default(false)
                            ->inline(false),
                    ])
                    ->defaultItems(4)
                    ->minItems(4)
                    ->maxItems(4)
                    ->reorderable(false)
                    ->addable(false)
                    ->deletable(false)
                    ->rules([
                        function () {
                            return function (string $attribute, $value, $fail) {
                                $correctAnswers = collect($value ?? [])
                                    ->where('is_correct', true)
                                    ->count();

                                if ($correctAnswers !== 1) {
                                    $fail(
                                        'Harus ada tepat 1 jawaban yang benar.'
                                    );
                                }
                            };
                        },
                    ])
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Tersedia')
                    ->default(true)
                    ->inline(false)
                    ->helperText(
                        fn ($state) => $state
                            ? 'Soal ini tersedia untuk digunakan.'
                            : 'Soal ini tidak tersedia untuk digunakan.'
                    ),
            ]);
    }
}