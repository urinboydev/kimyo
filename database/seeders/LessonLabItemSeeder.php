<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\LessonLabItem;
use Illuminate\Database\Seeder;

class LessonLabItemSeeder extends Seeder
{
    public function run(): void
    {
        $lesson = Lesson::query()
            ->where('type', 'lab')
            ->whereHas('translations', function ($query) {
                $query->where('title', "Metallar namunalarini ko'zdan kechirish");
            })
            ->first();

        if (! $lesson) {
            $this->command?->warn("Lab lesson not found: Metallar namunalarini ko'zdan kechirish");
            return;
        }

        // Seeder qayta ishlatilganda aynan shu laboratoriya namunalarini yangidan yozamiz.
        LessonLabItem::query()->where('lesson_id', $lesson->id)->delete();

        $items = [
            [
                'category' => LessonLabItem::CATEGORY_EQUIPMENT,
                'name' => "Metall namunalari to'plami uchun taglik",
                'quantity' => '1',
                'unit' => 'dona',
                'notes' => 'Namunalarni alohida kataklarda joylashtirish uchun.',
                'sort_order' => 1,
            ],
            [
                'category' => LessonLabItem::CATEGORY_EQUIPMENT,
                'name' => 'Lupa yoki kichik kattalashtirgich',
                'quantity' => '1',
                'unit' => 'dona',
                'notes' => 'Metall sirtining rangi, yaltiroqligi va tuzilishini kuzatish uchun.',
                'sort_order' => 2,
            ],
            [
                'category' => LessonLabItem::CATEGORY_EQUIPMENT,
                'name' => "Pinset",
                'quantity' => '1',
                'unit' => 'dona',
                'notes' => "Namunalarga qo'l bilan tegmasdan ishlash uchun.",
                'sort_order' => 3,
            ],
            [
                'category' => LessonLabItem::CATEGORY_EQUIPMENT,
                'name' => "Magnit",
                'quantity' => '1',
                'unit' => 'dona',
                'notes' => 'Temir kabi ferromagnit namunalarning magnitga tortilishini tekshirish uchun.',
                'sort_order' => 4,
            ],
            [
                'category' => LessonLabItem::CATEGORY_EQUIPMENT,
                'name' => "Elektr o'tkazuvchanlik tekshirgichi",
                'quantity' => '1',
                'unit' => 'to‘plam',
                'notes' => "Oddiy batareya, lampochka/LED va simlar yordamida metall o'tkazuvchanligini solishtirish.",
                'sort_order' => 5,
            ],
            [
                'category' => LessonLabItem::CATEGORY_VESSEL,
                'name' => "Petri kosachasi yoki soat oynasi",
                'quantity' => '4-6',
                'unit' => 'dona',
                'notes' => 'Har bir metall namunani alohida qo‘yib kuzatish uchun.',
                'sort_order' => 6,
            ],
            [
                'category' => LessonLabItem::CATEGORY_ELEMENT,
                'name' => "Temir namunasi",
                'formula' => 'Fe',
                'quantity' => '1',
                'unit' => 'bo‘lak',
                'notes' => 'Rangi, yaltiroqligi, magnitga tortilishi va elektr o‘tkazuvchanligi kuzatiladi.',
                'sort_order' => 7,
            ],
            [
                'category' => LessonLabItem::CATEGORY_ELEMENT,
                'name' => "Mis namunasi",
                'formula' => 'Cu',
                'quantity' => '1',
                'unit' => 'bo‘lak',
                'notes' => 'Qizg‘ish rang, metall yaltiroqlik va elektr o‘tkazuvchanlik kuzatiladi.',
                'sort_order' => 8,
            ],
            [
                'category' => LessonLabItem::CATEGORY_ELEMENT,
                'name' => "Alyuminiy namunasi",
                'formula' => 'Al',
                'quantity' => '1',
                'unit' => 'bo‘lak',
                'notes' => 'Yengilligi, kumushsimon rangi va sirtidagi oksid pardasi kuzatiladi.',
                'sort_order' => 9,
            ],
            [
                'category' => LessonLabItem::CATEGORY_ELEMENT,
                'name' => "Rux namunasi",
                'formula' => 'Zn',
                'quantity' => '1',
                'unit' => 'bo‘lak',
                'notes' => 'Ko‘kimtir-kumushsimon rang va mo‘rtlik xossasi taqqoslanadi.',
                'sort_order' => 10,
            ],
            [
                'category' => LessonLabItem::CATEGORY_REAGENT,
                'name' => "Distillangan suv",
                'formula' => 'H2O',
                'quantity' => '20',
                'unit' => 'ml',
                'notes' => 'Namuna sirtini yuvish yoki tozalashda ishlatiladi.',
                'sort_order' => 11,
                'is_required' => false,
            ],
            [
                'category' => LessonLabItem::CATEGORY_REAGENT,
                'name' => "Filtr qog'ozi yoki salfetka",
                'quantity' => '4-6',
                'unit' => 'dona',
                'notes' => 'Metall yuzasini quritish va tozalash uchun.',
                'sort_order' => 12,
                'is_required' => false,
            ],
        ];

        foreach ($items as $item) {
            LessonLabItem::create([
                'lesson_id' => $lesson->id,
                'category' => $item['category'],
                'name' => $item['name'],
                'formula' => $item['formula'] ?? null,
                'quantity' => $item['quantity'] ?? null,
                'unit' => $item['unit'] ?? null,
                'notes' => $item['notes'] ?? null,
                'sort_order' => $item['sort_order'] ?? 0,
                'is_required' => $item['is_required'] ?? true,
                'is_active' => $item['is_active'] ?? true,
            ]);
        }
    }
}
