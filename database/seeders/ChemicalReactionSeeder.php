<?php

namespace Database\Seeders;

use App\Models\ChemicalReactionSymbol;
use App\Models\ChemicalReactionType;
use Illuminate\Database\Seeder;

class ChemicalReactionSeeder extends Seeder
{
    public function run(): void
    {
        ChemicalReactionType::query()->delete();
        ChemicalReactionSymbol::query()->delete();

        foreach ($this->reactionTypes() as $row) {
            ChemicalReactionType::query()->create($row);
        }

        foreach ($this->reactionSymbols() as $row) {
            ChemicalReactionSymbol::query()->create($row);
        }
    }

    /**
     * Mobil `chemical_reactions_page` dagi turlar (ranglar: Flutter Color → hex RRGGBB).
     *
     * @return list<array<string, mixed>>
     */
    private function reactionTypes(): array
    {
        return [
            [
                'name_uz' => 'Birikish reaksiyasi',
                'name_ru' => 'Реакция соединения',
                'name_en' => 'Combination reaction',
                'name_kaa' => 'Birigesiw reakciyası',
                'formula' => 'A + B → AB',
                'color_hex' => 'E8F5E9',
                'icon_color_hex' => '4CAF50',
                'order' => 1,
            ],
            [
                'name_uz' => 'Parchalanish reaksiyasi',
                'name_ru' => 'Реакция разложения',
                'name_en' => 'Decomposition reaction',
                'name_kaa' => 'Páshalanıw reakciyası',
                'formula' => 'AB → A + B',
                'color_hex' => 'FFEBEE',
                'icon_color_hex' => 'E57373',
                'order' => 2,
            ],
            [
                'name_uz' => 'O\'rin olish reaksiyasi',
                'name_ru' => 'Реакция замещения',
                'name_en' => 'Substitution reaction',
                'name_kaa' => 'Orın alma reakciyası',
                'formula' => 'AB + C → AC + B',
                'color_hex' => 'FFF3E0',
                'icon_color_hex' => 'FFA726',
                'order' => 3,
            ],
            [
                'name_uz' => 'Almashinish reaksiyasi',
                'name_ru' => 'Реакция обмена',
                'name_en' => 'Double displacement',
                'name_kaa' => 'Almásınıw reakciyası',
                'formula' => 'AB + CD → AD + CB',
                'color_hex' => 'E3F2FD',
                'icon_color_hex' => '42A5F5',
                'order' => 4,
            ],
            [
                'name_uz' => 'Oksidlanish-kaytarilish (Redoks)',
                'name_ru' => 'Окислительно-восстановительная (редокс)',
                'name_en' => 'Redox reaction',
                'name_kaa' => 'Oksidlanıw-kaytarılıw (Redoks)',
                'formula' => 'Elektron almashinuvi',
                'color_hex' => 'F3E5F5',
                'icon_color_hex' => 'AB47BC',
                'order' => 5,
            ],
            [
                'name_uz' => 'Yonish reaksiyasi',
                'name_ru' => 'Реакция горения',
                'name_en' => 'Combustion reaction',
                'name_kaa' => 'Yanğıw reakciyası',
                'formula' => 'Modda + O2 → ... + Issiqlik',
                'color_hex' => 'FFEBE0',
                'icon_color_hex' => 'FF7043',
                'order' => 6,
            ],
        ];
    }

    /**
     * Reaksiyada ishlatiladigan shartli belgilar tushuntirishlari.
     *
     * @return list<array<string, mixed>>
     */
    private function reactionSymbols(): array
    {
        return [
            [
                'symbol' => '→',
                'desc_uz' => 'Reaksiya yo‘nalishi',
                'desc_ru' => 'Направление реакции',
                'desc_en' => 'Reaction direction',
                'desc_kaa' => 'Reakciya yónelis',
                'order' => 1,
            ],
            [
                'symbol' => '⇄',
                'desc_uz' => 'Qaytimli reaksiya',
                'desc_ru' => 'Обратимая реакция',
                'desc_en' => 'Reversible reaction',
                'desc_kaa' => 'Qaytıwlı reakciya',
                'order' => 2,
            ],
            [
                'symbol' => '↑',
                'desc_uz' => 'Gaz ajralib chiqadi',
                'desc_ru' => 'Выделение газа',
                'desc_en' => 'Gas evolution',
                'desc_kaa' => 'Gaz ajralıb shıgadı',
                'order' => 3,
            ],
            [
                'symbol' => '↓',
                'desc_uz' => 'Cho‘kma hosil bo‘ladi',
                'desc_ru' => 'Образование осадка',
                'desc_en' => 'Precipitation',
                'desc_kaa' => 'Túyin payda boladı',
                'order' => 4,
            ],
            [
                'symbol' => 'Δ',
                'desc_uz' => 'Isitish zarur',
                'desc_ru' => 'Нагревание',
                'desc_en' => 'Heating required',
                'desc_kaa' => 'Qızıw kerek',
                'order' => 5,
            ],
            [
                'symbol' => '+',
                'desc_uz' => 'Moddalar qo‘shiladi',
                'desc_ru' => 'Сложение веществ',
                'desc_en' => 'Addition of substances',
                'desc_kaa' => 'Zatlar qosiladı',
                'order' => 6,
            ],
            [
                'symbol' => '(k)',
                'desc_uz' => 'Katalizator',
                'desc_ru' => 'Катализатор',
                'desc_en' => 'Catalyst',
                'desc_kaa' => 'Katalizator',
                'order' => 7,
            ],
        ];
    }
}
