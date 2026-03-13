<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $quiz1 = Quiz::where('title', 'Dasar Busana')->first();
        $quiz2 = Quiz::where('title', 'Sejarah Mode')->first();
        $quiz3 = Quiz::where('title', 'Tekstil & Material')->first();

        // ===================== QUIZ 1 =====================
        $quiz1->questions()->create([
            'question' => 'Apa fungsi utama pola dalam pembuatan busana?',
            'options' => [
                'A' => ['text' => 'Sebagai hiasan', 'description' => 'Pola bukan digunakan untuk dekorasi.'],
                'B' => ['text' => 'Sebagai cetakan dasar', 'description' => 'Pola berfungsi sebagai acuan bentuk busana.'],
                'C' => ['text' => 'Untuk pewarnaan', 'description' => 'Pola tidak digunakan dalam proses mewarnai kain.'],
                'D' => ['text' => 'Untuk memilih ukuran', 'description' => 'Pola bukan alat untuk menentukan ukuran.'],
            ],
            'answer' => 'B'
        ]);

        $quiz1->questions()->create([
            'question' => 'Istilah “silhouette” dalam fashion merujuk pada apa?',
            'options' => [
                'A' => ['text' => 'Bahan kain', 'description' => 'Silhouette tidak terkait jenis kain.'],
                'B' => ['text' => 'Bentuk keseluruhan busana', 'description' => 'Silhouette menggambarkan bentuk umum pakaian.'],
                'C' => ['text' => 'Teknik menjahit', 'description' => 'Silhouette bukan teknik konstruksi.'],
                'D' => ['text' => 'Aksesoris tambahan', 'description' => 'Silhouette tidak terkait aksesoris.'],
            ],
            'answer' => 'B'
        ]);

        // ===================== QUIZ 2 =====================
        $quiz2->questions()->create([
            'question' => 'Siapa desainer yang dikenal sebagai “Bapak Haute Couture”?',
            'options' => [
                'A' => ['text' => 'Christian Dior', 'description' => 'Dior terkenal dengan “New Look”, bukan pelopor couture.'],
                'B' => ['text' => 'Charles Frederick Worth', 'description' => 'Ia adalah pencipta konsep haute couture.'],
                'C' => ['text' => 'Yves Saint Laurent', 'description' => 'YSL adalah pelopor gaya siap pakai.'],
                'D' => ['text' => 'Karl Lagerfeld', 'description' => 'Lagerfeld sukses di Chanel, tapi bukan pendiri couture.'],
            ],
            'answer' => 'B'
        ]);

        $quiz2->questions()->create([
            'question' => 'Era 1920-an dikenal dengan gaya busana apa?',
            'options' => [
                'A' => ['text' => 'Boho Chic', 'description' => 'Boho populer di era modern, bukan 1920-an.'],
                'B' => ['text' => 'Flapper', 'description' => 'Flapper adalah simbol mode 1920-an.'],
                'C' => ['text' => 'Minimalist', 'description' => 'Minimalist muncul pada 90-an.'],
                'D' => ['text' => 'Avant Garde', 'description' => 'Avant Garde berkembang di era selanjutnya.'],
            ],
            'answer' => 'B'
        ]);

        // ===================== QUIZ 3 =====================
        $quiz3->questions()->create([
            'question' => 'Katun berasal dari serat apa?',
            'options' => [
                'A' => ['text' => 'Plastik', 'description' => 'Plastik merupakan dasar bahan sintetis.'],
                'B' => ['text' => 'Serat pohon kapas', 'description' => 'Katun dibuat dari serat alami tanaman kapas.'],
                'C' => ['text' => 'Serat bambu', 'description' => 'Serat bambu menghasilkan rayon bambu, bukan katun.'],
                'D' => ['text' => 'Serat hewan', 'description' => 'Serat hewan menghasilkan wool, bukan katun.'],
            ],
            'answer' => 'B'
        ]);

        $quiz3->questions()->create([
            'question' => 'Apa ciri khas bahan satin?',
            'options' => [
                'A' => ['text' => 'Berbulu', 'description' => 'Bahan berbulu biasanya wool atau fleece.'],
                'B' => ['text' => 'Mengkilap dan halus', 'description' => 'Satin dikenal dengan kilau dan kelembutannya.'],
                'C' => ['text' => 'Kasar', 'description' => 'Satin bukan bahan bertekstur kasar.'],
                'D' => ['text' => 'Elastis', 'description' => 'Tidak semua satin elastis, tergantung campuran kain.'],
            ],
            'answer' => 'B'
        ]);
    }
}
