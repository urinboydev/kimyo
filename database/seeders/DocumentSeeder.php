<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    /**
     * PDF files located in mobile/assets/pdf — each entry defines the DB record.
     */
    private const DOCS = [
        // --- Qarorlar (decisions) ---
        [
            'filename'   => 'qaror_847.pdf',
            'category'   => 'decisions',
            'title_uz'   => "Vazirlar Mahkamasi Qarori 847-son",
            'title_ru'   => "Постановление Кабинета Министров №847",
            'title_en'   => "Cabinet of Ministers Resolution No. 847",
            'sort_order' => 1,
        ],
        [
            'filename'   => 'pq_54.pdf',
            'category'   => 'decisions',
            'title_uz'   => "Prezident Qarori PQ-54",
            'title_ru'   => "Указ Президента ПК-54",
            'title_en'   => "Presidential Decree PD-54",
            'sort_order' => 2,
        ],
        [
            'filename'   => 'pq_2909.pdf',
            'category'   => 'decisions',
            'title_uz'   => "Prezident Qarori PQ-2909 (20.04.2017)",
            'title_ru'   => "Указ Президента ПК-2909 (20.04.2017)",
            'title_en'   => "Presidential Decree PD-2909 (20.04.2017)",
            'sort_order' => 3,
        ],
        [
            'filename'   => 'muallif.pdf',
            'category'   => 'decisions',
            'title_uz'   => "Muallif va nashriyot huquqlari to'g'risida",
            'title_ru'   => "Об авторских и издательских правах",
            'title_en'   => "On Author and Publishing Rights",
            'sort_order' => 4,
        ],
        [
            'filename'   => 'qiziqarli-topshiriqlar.pdf',
            'category'   => 'decisions',
            'title_uz'   => "Kimyodan qiziqarli topshiriqlar to'plami",
            'title_ru'   => "Сборник интересных заданий по химии",
            'title_en'   => "Collection of Interesting Chemistry Tasks",
            'sort_order' => 5,
        ],
        // --- Qonunlar (laws) ---
        [
            'filename'   => 'orq_637.pdf',
            'category'   => 'laws',
            'title_uz'   => "O'zbekiston Respublikasi Qonuni O'RQ-637-son",
            'title_ru'   => "Закон Республики Узбекистан ЗРУ-637",
            'title_en'   => "Law of the Republic of Uzbekistan No. 637",
            'sort_order' => 1,
        ],
        [
            'filename'   => 'orq_901.pdf',
            'category'   => 'laws',
            'title_uz'   => "O'zbekiston Respublikasi Qonuni O'RQ-901-son",
            'title_ru'   => "Закон Республики Узбекистан ЗРУ-901",
            'title_en'   => "Law of the Republic of Uzbekistan No. 901",
            'sort_order' => 2,
        ],
    ];

    public function run(): void
    {
        $srcDir    = base_path('../mobile/assets/pdf');
        $targetDir = storage_path('app/public/documents');

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $filenames = array_column(self::DOCS, 'filename');

        // Remove existing seeded records to avoid duplicates
        Document::whereIn('original_filename', $filenames)->delete();

        foreach (self::DOCS as $def) {
            $src  = $srcDir . DIRECTORY_SEPARATOR . $def['filename'];
            $dest = $targetDir . DIRECTORY_SEPARATOR . $def['filename'];

            $size = 0;
            if (file_exists($src)) {
                copy($src, $dest);
                $size = (int) filesize($src);
            } else {
                $this->command->warn("  [skip] File not found: {$src}");
            }

            Document::create([
                'category'          => $def['category'],
                'title_uz'          => $def['title_uz'],
                'title_ru'          => $def['title_ru'],
                'title_en'          => $def['title_en'],
                'file_path'         => 'documents/' . $def['filename'],
                'original_filename' => $def['filename'],
                'mime_type'         => 'application/pdf',
                'file_size'         => $size,
                'sort_order'        => $def['sort_order'],
                'is_active'         => true,
            ]);

            $this->command->info("  [ok] {$def['filename']} ({$def['category']})");
        }

        $this->command->info('DocumentSeeder: ' . count(self::DOCS) . ' documents seeded.');
    }
}
