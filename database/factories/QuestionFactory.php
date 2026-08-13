<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
{
    protected $model = Question::class;

    /**
     * Daftar soal Bahasa Indonesia.
     *
     * Setiap soal memiliki:
     * - payload
     * - options
     * - correct
     */
    private array $bahasaIndonesiaQuestions = [

        [
            'payload' => 'Kalimat yang menggunakan huruf kapital dengan tepat adalah ...',
            'options' => [
                'Saya pergi ke pasar pada hari minggu.',
                'Saya pergi ke pasar pada hari Minggu.',
                'saya pergi ke Pasar pada hari Minggu.',
                'Saya Pergi ke pasar pada Hari Minggu.',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Kata baku yang tepat adalah ...',
            'options' => [
                'Resiko',
                'Risiko',
                'Resikko',
                'Resikho',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Sinonim kata "cerdas" adalah ...',
            'options' => [
                'Bodoh',
                'Pandai',
                'Lambat',
                'Malas',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Antonim kata "optimis" adalah ...',
            'options' => [
                'Pesimis',
                'Semangat',
                'Percaya diri',
                'Yakin',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Gagasan utama yang menjadi dasar pembahasan sebuah paragraf disebut ...',
            'options' => [
                'Kalimat penjelas',
                'Ide pokok',
                'Kata penghubung',
                'Ilustrasi',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Kalimat yang bertujuan memberikan perintah disebut kalimat ...',
            'options' => [
                'Interogatif',
                'Deklaratif',
                'Imperatif',
                'Eksklamatif',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'Tanda baca yang digunakan pada akhir kalimat tanya adalah ...',
            'options' => [
                '.',
                ',',
                '!',
                '?',
            ],
            'correct' => 3,
        ],

        [
            'payload' => 'Kata dasar dari kata "berlarian" adalah ...',
            'options' => [
                'Lari',
                'Berlari',
                'Larian',
                'Pelari',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Kalimat manakah yang menggunakan tanda koma dengan tepat?',
            'options' => [
                'Ibu membeli sayur buah dan ikan.',
                'Ibu membeli sayur, buah, dan ikan.',
                'Ibu membeli, sayur buah dan ikan.',
                'Ibu membeli sayur buah, dan ikan.',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Tujuan utama teks eksposisi adalah ...',
            'options' => [
                'Memberikan informasi atau penjelasan',
                'Menghibur pembaca dengan cerita',
                'Menceritakan pengalaman pribadi',
                'Mengajak pembaca berkhayal',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Teks yang berisi langkah-langkah melakukan suatu kegiatan disebut teks ...',
            'options' => [
                'Narasi',
                'Deskripsi',
                'Prosedur',
                'Puisi',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'Bagian teks berita yang memuat informasi paling penting mengenai suatu peristiwa disebut ...',
            'options' => [
                'Judul',
                'Teras berita',
                'Penutup',
                'Ilustrasi',
            ],
            'correct' => 1,
        ],

        [
            'payload' => '"Tolong tutup pintu itu!" termasuk jenis kalimat ...',
            'options' => [
                'Tanya',
                'Berita',
                'Perintah',
                'Pernyataan',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'Penulisan kata depan "ke" yang tepat terdapat pada kalimat ...',
            'options' => [
                'Ayah pergi kepasar.',
                'Ayah pergi ke pasar.',
                'Ayah pergi kePasar.',
                'Ayah pergi ke-pasar.',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Kalimat efektif adalah ...',
            'options' => [
                'Para siswa-siswa sedang belajar.',
                'Para siswa sedang belajar.',
                'Para siswa semuanya sedang belajar-belajar.',
                'Semua para siswa-siswa sedang belajar.',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Kata hubung yang menunjukkan hubungan sebab adalah ...',
            'options' => [
                'Tetapi',
                'Karena',
                'Atau',
                'Kemudian',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Kalimat "Adik membaca buku di perpustakaan" memiliki pola ...',
            'options' => [
                'S-P',
                'S-P-O',
                'S-P-K',
                'S-P-O-K',
            ],
            'correct' => 3,
        ],

        [
            'payload' => 'Tujuan penulisan teks deskripsi adalah ...',
            'options' => [
                'Menggambarkan objek secara jelas',
                'Memberikan perintah',
                'Menyampaikan berita',
                'Mengajukan pertanyaan',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Kata yang memiliki makna berlawanan disebut ...',
            'options' => [
                'Sinonim',
                'Antonim',
                'Homograf',
                'Akronim',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Kata yang memiliki makna hampir sama disebut ...',
            'options' => [
                'Antonim',
                'Sinonim',
                'Homonim',
                'Konjungsi',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Tokoh yang menjadi pusat perhatian dalam sebuah cerita disebut tokoh ...',
            'options' => [
                'Tambahan',
                'Utama',
                'Figuran',
                'Pendukung',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Pesan yang ingin disampaikan pengarang melalui sebuah cerita disebut ...',
            'options' => [
                'Tema',
                'Alur',
                'Amanat',
                'Latar',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'Tempat, waktu, dan suasana dalam sebuah cerita disebut ...',
            'options' => [
                'Tema',
                'Latar',
                'Alur',
                'Sudut pandang',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Urutan peristiwa yang membentuk sebuah cerita disebut ...',
            'options' => [
                'Alur',
                'Tema',
                'Amanat',
                'Latar',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Sudut pandang yang menggunakan kata "aku" disebut sudut pandang ...',
            'options' => [
                'Orang pertama',
                'Orang kedua',
                'Orang ketiga',
                'Campuran',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Teks persuasi bertujuan untuk ...',
            'options' => [
                'Mempengaruhi pembaca',
                'Menggambarkan tempat',
                'Menceritakan masa lalu',
                'Menjelaskan tokoh',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Pernyataan yang dapat dibuktikan kebenarannya disebut ...',
            'options' => [
                'Opini',
                'Fakta',
                'Saran',
                'Pendapat',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Kalimat "Rina rajin belajar sehingga memperoleh nilai tinggi" menggunakan kata hubung yang menunjukkan hubungan ...',
            'options' => [
                'Pertentangan',
                'Sebab-akibat',
                'Pilihan',
                'Penambahan',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Kata "membaca" mendapat imbuhan ...',
            'options' => [
                'ber-',
                'meN-',
                'peN-',
                'ter-',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Kalimat yang tepat untuk membuka surat resmi adalah ...',
            'options' => [
                'Hai teman-teman!',
                'Dengan hormat,',
                'Halo semuanya!',
                'Apa kabar?',
            ],
            'correct' => 1,
        ],
    ];

    /**
     * Soal Bahasa Inggris.
     */
    private array $bahasaInggrisQuestions = [

        [
            'payload' => 'What is the opposite of "big"?',
            'options' => [
                'Tall',
                'Small',
                'Long',
                'Wide',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'What is the opposite of "hot"?',
            'options' => [
                'Warm',
                'Cold',
                'Dry',
                'Bright',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'What is the Indonesian meaning of "beautiful"?',
            'options' => [
                'Cepat',
                'Indah',
                'Kecil',
                'Lambat',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Choose the correct sentence.',
            'options' => [
                'She go to school every day.',
                'She goes to school every day.',
                'She going to school every day.',
                'She gone to school every day.',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Complete the sentence: "I ___ a student."',
            'options' => [
                'am',
                'is',
                'are',
                'be',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Complete the sentence: "They ___ playing football."',
            'options' => [
                'is',
                'am',
                'are',
                'be',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'What is the plural form of "child"?',
            'options' => [
                'Childs',
                'Childes',
                'Children',
                'Childrens',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'What day comes after Monday?',
            'options' => [
                'Sunday',
                'Tuesday',
                'Wednesday',
                'Friday',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'What is the opposite of "fast"?',
            'options' => [
                'Quick',
                'Slow',
                'Strong',
                'High',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Choose the correct word: "She ___ to school every day."',
            'options' => [
                'go',
                'goes',
                'going',
                'gone',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'What is the Indonesian meaning of "teacher"?',
            'options' => [
                'Dokter',
                'Guru',
                'Petani',
                'Polisi',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'What is the Indonesian meaning of "library"?',
            'options' => [
                'Laboratorium',
                'Perpustakaan',
                'Kantor',
                'Lapangan',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'What is the Indonesian meaning of "hospital"?',
            'options' => [
                'Sekolah',
                'Rumah sakit',
                'Pasar',
                'Kantor',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'What is the opposite of "expensive"?',
            'options' => [
                'Cheap',
                'Large',
                'Heavy',
                'Beautiful',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Choose the correct sentence: "He ___ breakfast every morning."',
            'options' => [
                'eat',
                'eats',
                'eating',
                'eaten',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Choose the correct sentence: "We ___ English at school."',
            'options' => [
                'study',
                'studies',
                'studying',
                'studied',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'What is the past tense of "go"?',
            'options' => [
                'Goed',
                'Gone',
                'Went',
                'Going',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'What is the past tense of "eat"?',
            'options' => [
                'Ate',
                'Eated',
                'Eating',
                'Eaten',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'What is the past tense of "write"?',
            'options' => [
                'Wrote',
                'Written',
                'Writing',
                'Writes',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Complete the sentence: "There ___ a book on the table."',
            'options' => [
                'are',
                'am',
                'is',
                'be',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'Complete the sentence: "There ___ many students in the classroom."',
            'options' => [
                'is',
                'are',
                'am',
                'be',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Which word is a noun?',
            'options' => [
                'Beautiful',
                'Quickly',
                'Teacher',
                'Run',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'Which word is an adjective?',
            'options' => [
                'Beautiful',
                'Teacher',
                'Run',
                'Quickly',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'Which word is a verb?',
            'options' => [
                'Table',
                'Beautiful',
                'Run',
                'Slowly',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'What is the Indonesian meaning of "friend"?',
            'options' => [
                'Saudara',
                'Teman',
                'Tetangga',
                'Guru',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'What is the Indonesian meaning of "house"?',
            'options' => [
                'Rumah',
                'Sekolah',
                'Kantor',
                'Toko',
            ],
            'correct' => 0,
        ],

        [
            'payload' => 'What is the Indonesian meaning of "water"?',
            'options' => [
                'Makanan',
                'Minuman',
                'Air',
                'Api',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'What is the opposite of "young"?',
            'options' => [
                'Small',
                'Old',
                'Short',
                'Weak',
            ],
            'correct' => 1,
        ],

        [
            'payload' => 'Choose the correct pronoun: "___ am going to school."',
            'options' => [
                'He',
                'She',
                'I',
                'They',
            ],
            'correct' => 2,
        ],

        [
            'payload' => 'Choose the correct sentence.',
            'options' => [
                'They is happy.',
                'They are happy.',
                'They am happy.',
                'They be happy.',
            ],
            'correct' => 1,
        ],
    ];

    public function definition(): array
    {
        $subject = Subject::inRandomOrder()->first();

        if (!$subject) {
            throw new \RuntimeException(
                'Subject belum tersedia. Jalankan SubjectSeeder terlebih dahulu.'
            );
        }

        return $this->makeDataForSubject($subject);
    }

    /**
     * Factory berdasarkan subject tertentu.
     */
    public function forSubject(Subject $subject): static
    {
        return $this->state(function () use ($subject) {
            return $this->makeDataForSubject($subject);
        });
    }

    /**
     * Membuat data soal.
     */
    private function makeDataForSubject(Subject $subject): array
    {
        return match ($subject->name) {
            'Bahasa Indonesia' => $this->makeBahasaIndonesia($subject),
            'Matematika' => $this->makeMatematika($subject),
            'Bahasa Inggris' => $this->makeBahasaInggris($subject),
            default => $this->makeUmum($subject),
        };
    }

    /**
     * Bahasa Indonesia.
     */
    private function makeBahasaIndonesia(Subject $subject): array
    {
        $question = $this->faker->randomElement(
            $this->bahasaIndonesiaQuestions
        );

        return [
            'subject_id' => $subject->id,
            'payload' => $question['payload'],
            'score' => 1,
            'description' => null,
            'is_active' => true,

            // Data sementara untuk Seeder.
            '__answers' => $question['options'],
            '__correct' => $question['correct'],
        ];
    }

    /**
     * Bahasa Inggris.
     */
    private function makeBahasaInggris(Subject $subject): array
    {
        $question = $this->faker->randomElement(
            $this->bahasaInggrisQuestions
        );

        return [
            'subject_id' => $subject->id,
            'payload' => $question['payload'],
            'score' => 1,
            'description' => null,
            'is_active' => true,

            // Data sementara untuk Seeder.
            '__answers' => $question['options'],
            '__correct' => $question['correct'],
        ];
    }

    /**
     * Matematika.
     *
     * Soal dibuat secara dinamis supaya angka bervariasi.
     */
    private function makeMatematika(Subject $subject): array
    {
        $type = $this->faker->numberBetween(1, 12);

        switch ($type) {

            case 1:
                $a = $this->faker->numberBetween(12, 80);
                $b = $this->faker->numberBetween(2, 15);
                $correct = $a * $b;

                return $this->mathData(
                    $subject,
                    "Hasil dari {$a} × {$b} adalah ...",
                    $correct
                );

            case 2:
                $a = $this->faker->numberBetween(100, 900);
                $b = $this->faker->numberBetween(10, 500);
                $correct = $a + $b;

                return $this->mathData(
                    $subject,
                    "Hasil dari {$a} + {$b} adalah ...",
                    $correct
                );

            case 3:
                $a = $this->faker->numberBetween(100, 900);
                $b = $this->faker->numberBetween(10, $a - 1);
                $correct = $a - $b;

                return $this->mathData(
                    $subject,
                    "Hasil dari {$a} − {$b} adalah ...",
                    $correct
                );

            case 4:
                $b = $this->faker->numberBetween(2, 20);
                $correct = $this->faker->numberBetween(2, 20);
                $a = $b * $correct;

                return $this->mathData(
                    $subject,
                    "Hasil dari {$a} ÷ {$b} adalah ...",
                    $correct
                );

            case 5:
                $a = $this->faker->numberBetween(2, 20);
                $b = $this->faker->numberBetween(2, 20);
                $c = $this->faker->numberBetween(1, 10);
                $correct = ($a * $b) + $c;

                return $this->mathData(
                    $subject,
                    "Hasil dari {$a} × {$b} + {$c} adalah ...",
                    $correct
                );

            case 6:
                $harga = $this->faker->numberBetween(5, 30) * 1000;
                $jumlah = $this->faker->numberBetween(2, 8);
                $correct = $harga * $jumlah;

                return $this->mathData(
                    $subject,
                    "Rina membeli {$jumlah} buku. Harga satu buku Rp" .
                    number_format($harga, 0, ',', '.') .
                    ". Berapa total uang yang harus dibayar Rina?",
                    $correct
                );

            case 7:
                $panjang = $this->faker->numberBetween(5, 25);
                $lebar = $this->faker->numberBetween(3, 20);
                $correct = $panjang * $lebar;

                return $this->mathData(
                    $subject,
                    "Sebuah persegi panjang memiliki panjang {$panjang} cm dan lebar {$lebar} cm. Berapa luasnya?",
                    $correct
                );

            case 8:
                $sisi = $this->faker->numberBetween(4, 20);
                $correct = $sisi * $sisi;

                return $this->mathData(
                    $subject,
                    "Sebuah persegi memiliki panjang sisi {$sisi} cm. Berapa luas persegi tersebut?",
                    $correct
                );

            case 9:
                $sisi = $this->faker->numberBetween(4, 25);
                $correct = 4 * $sisi;

                return $this->mathData(
                    $subject,
                    "Sebuah persegi memiliki sisi {$sisi} cm. Berapa kelilingnya?",
                    $correct
                );

            case 10:
                $nilai = $this->faker->numberBetween(20, 80);
                $persen = $this->faker->randomElement([10, 20, 25, 50]);
                $correct = ($nilai * $persen) / 100;

                return $this->mathData(
                    $subject,
                    "Berapakah {$persen}% dari {$nilai}?",
                    $correct
                );

            case 11:
                $a = $this->faker->numberBetween(2, 10);
                $b = $this->faker->numberBetween(2, 10);
                $correct = $a + $b;

                return $this->mathData(
                    $subject,
                    "Andi memiliki {$a} pensil. Ia membeli lagi {$b} pensil. Berapa jumlah pensil Andi sekarang?",
                    $correct
                );

            default:
                $awal = $this->faker->numberBetween(50, 200);
                $pakai = $this->faker->numberBetween(10, 40);
                $correct = $awal - $pakai;

                return $this->mathData(
                    $subject,
                    "Sebuah toko memiliki {$awal} buku. Sebanyak {$pakai} buku terjual. Berapa buku yang tersisa?",
                    $correct
                );
        }
    }

    /**
     * Membuat data soal matematika beserta pilihan.
     */
    private function mathData(
        Subject $subject,
        string $payload,
        int|float $correct
    ): array {
        $correct = (int) $correct;

        $options = [
            $correct,
            $correct + 5,
            max(0, $correct - 5),
            $correct + 10,
        ];

        shuffle($options);

        $correctIndex = array_search($correct, $options, true);

        return [
            'subject_id' => $subject->id,
            'payload' => $payload,
            'score' => 1,
            'description' => null,
            'is_active' => true,

            '__answers' => array_map('strval', $options),
            '__correct' => $correctIndex,
        ];
    }

    /**
     * Subject selain tiga subject utama.
     */
    private function makeUmum(Subject $subject): array
    {
        return [
            'subject_id' => $subject->id,
            'payload' => 'Pilihlah jawaban yang paling tepat berdasarkan pertanyaan yang diberikan.',
            'score' => 1,
            'description' => null,
            'is_active' => true,

            '__answers' => [
                'Jawaban pertama',
                'Jawaban kedua',
                'Jawaban ketiga',
                'Jawaban keempat',
            ],

            '__correct' => 0,
        ];
    }
}