<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionSeeder extends Seeder
{
    /**
     * Jumlah soal setiap mata pelajaran.
     */
    private const QUESTIONS_PER_SUBJECT = 150;

    public function run(): void
    {
        $subjects = Subject::whereIn('name', [
            'Bahasa Indonesia',
            'Matematika',
            'Bahasa Inggris',
        ])->get()->keyBy('name');

        /*
        |--------------------------------------------------------------------------
        | Pastikan subject tersedia
        |--------------------------------------------------------------------------
        */

        foreach ([
            'Bahasa Indonesia',
            'Matematika',
            'Bahasa Inggris',
        ] as $subjectName) {

            if (!isset($subjects[$subjectName])) {
                throw new \RuntimeException(
                    "Subject '{$subjectName}' tidak ditemukan. " .
                    "Jalankan SubjectSeeder terlebih dahulu."
                );
            }
        }

        DB::transaction(function () use ($subjects) {

            /*
            |--------------------------------------------------------------------------
            | Hapus soal lama dari tiga subject
            |--------------------------------------------------------------------------
            */

            $subjectIds = $subjects->pluck('id');

            $questionIds = Question::withTrashed()
                ->whereIn('subject_id', $subjectIds)
                ->pluck('id');

            /*
            |--------------------------------------------------------------------------
            | Hapus jawaban lama
            |--------------------------------------------------------------------------
            */

            if ($questionIds->isNotEmpty()) {
                Answer::whereIn('question_id', $questionIds)->delete();
            }

            /*
            |--------------------------------------------------------------------------
            | Hapus soal lama
            |--------------------------------------------------------------------------
            */

            Question::withTrashed()
                ->whereIn('subject_id', $subjectIds)
                ->forceDelete();

            /*
            |--------------------------------------------------------------------------
            | Buat 150 Bahasa Indonesia
            |--------------------------------------------------------------------------
            */

            $this->seedSubject(
                $subjects['Bahasa Indonesia']
            );

            /*
            |--------------------------------------------------------------------------
            | Buat 150 Matematika
            |--------------------------------------------------------------------------
            */

            $this->seedSubject(
                $subjects['Matematika']
            );

            /*
            |--------------------------------------------------------------------------
            | Buat 150 Bahasa Inggris
            |--------------------------------------------------------------------------
            */

            $this->seedSubject(
                $subjects['Bahasa Inggris']
            );
        });

        $this->command?->info(
            'Berhasil membuat 450 soal dan 1.800 pilihan jawaban.'
        );
    }

    /**
     * Membuat soal berdasarkan subject.
     */
    private function seedSubject(Subject $subject): void
    {
        /*
        |--------------------------------------------------------------------------
        | Simpan payload yang sudah pernah digunakan
        |--------------------------------------------------------------------------
        |
        | Untuk Bahasa Indonesia dan Bahasa Inggris, Factory memiliki
        | bank soal terbatas. Kita mencegah soal yang sama muncul
        | terlalu sering sebelum seluruh bank digunakan.
        |
        */

        $usedQuestions = [];

        for ($i = 1; $i <= self::QUESTIONS_PER_SUBJECT; $i++) {

            /*
            |--------------------------------------------------------------------------
            | Coba mendapatkan soal yang belum digunakan
            |--------------------------------------------------------------------------
            */

            $attempt = 0;

            do {

                $questionModel = Question::factory()
                    ->forSubject($subject)
                    ->make();

                $payload = $questionModel->getAttribute('payload');

                $attempt++;

                /*
                |--------------------------------------------------------------------------
                | Matematika boleh memiliki payload berbeda karena angka random.
                |--------------------------------------------------------------------------
                */

                if (
                    $subject->name === 'Matematika' ||
                    !in_array($payload, $usedQuestions, true) ||
                    $attempt >= 50
                ) {
                    break;
                }

            } while (true);

            $usedQuestions[] = $payload;

            /*
            |--------------------------------------------------------------------------
            | Ambil data jawaban sementara dari Factory
            |--------------------------------------------------------------------------
            */

            $answers = $questionModel->getAttribute('__answers');
            $correctIndex = $questionModel->getAttribute('__correct');

            /*
            |--------------------------------------------------------------------------
            | Buang attribute sementara.
            |--------------------------------------------------------------------------
            |
            | __answers dan __correct bukan kolom database.
            |
            */

            $questionData = $questionModel->getAttributes();

            unset(
                $questionData['__answers'],
                $questionData['__correct']
            );

            /*
            |--------------------------------------------------------------------------
            | Simpan question
            |--------------------------------------------------------------------------
            */

            $question = Question::create($questionData);

            /*
            |--------------------------------------------------------------------------
            | Simpan 4 jawaban
            |--------------------------------------------------------------------------
            */

            foreach ($answers as $index => $answerText) {

                Answer::create([
                    'question_id' => $question->id,
                    'text' => $answerText,
                    'is_correct' => $index === $correctIndex,
                    'is_active' => true,
                ]);
            }
        }

        $this->command?->info(
            "{$subject->name}: " .
            self::QUESTIONS_PER_SUBJECT .
            " soal berhasil dibuat."
        );
    }
}