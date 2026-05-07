<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\LessonLabItem;
use App\Models\LessonTranslation;
use Database\Seeders\Concerns\SeedsTranslatableByLanguageCode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LessonSeeder extends Seeder
{
    use SeedsTranslatableByLanguageCode;

    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        LessonLabItem::truncate();
        Lesson::truncate();
        LessonTranslation::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $byCode = $this->languageIdsByCode();

        $lessons = [
            [
                'type' => 'theory',
                'order' => 1,
                'translations' => [
                    1 => ['title' => 'Atom tuzilishi', 'content' => '# Atom tuzilishi\n\nAtom — kimyoviy elementning barcha xossalarini oʻzida saqlab qoluvchi eng kichik zarrachasidir.'],
                    2 => ['title' => 'Строение атома', 'content' => '# Строение атома\n\nАтом — наименьшая частица химического элемента, сохраняющая все его химические свойства.'],
                    3 => ['title' => 'Atomic structure', 'content' => '# Atomic structure\n\nAn atom is the smallest unit of ordinary matter that forms a chemical element.'],
                ]
            ],
            [
                'type' => 'theory',
                'order' => 2,
                'translations' => [
                    1 => ['title' => 'Kimyoviy bog\'lanish', 'content' => '# Kimyoviy bog\'lanish\n\nKimyoviy bogʻlanish — atomlarning oʻzaro taʼsiri natijasida turgʻun koʻp atomli tizimlar (molekulalar, kristallar va boshqalar) hosil boʻlishi.'],
                    2 => ['title' => 'Химическая связь', 'content' => '# Химическая связь\n\nХимическая связь — это взаимодействие атомов, обуславливающее образование молекул или кристаллов.'],
                    3 => ['title' => 'Chemical bonding', 'content' => '# Chemical bonding\n\nA chemical bond is a lasting attraction between atoms, ions or molecules that enables the formation of chemical compounds.'],
                ]
            ],
            [
                'type' => 'theory',
                'order' => 3,
                'translations' => [
                    1 => ['title' => 'Valentlik', 'content' => '# Valentlik\n\nValentlik — kimyoviy element atomlarining boshqa element atomlarining maʼlum sonini oʻziga biriktirib olish xossasi.'],
                    2 => ['title' => 'Валентность', 'content' => '# Валентность\n\nВалентность — способность атомов химических элементов образовывать определённое число химических связей.'],
                    3 => ['title' => 'Valence', 'content' => '# Valence\n\nIn chemistry, the valence of an element is a measure of its combining capacity with other atoms when it forms chemical compounds.'],
                ]
            ],
            [
                'type' => 'theory',
                'order' => 4,
                'translations' => [
                    1 => ['title' => 'Oksidlanish darajasi', 'content' => '# Oksidlanish darajasi\n\nOksidlanish darajasi — birikmadagi atomning shartli zaryadi.'],
                    2 => ['title' => 'Степень окисления', 'content' => '# Степень окисления\n\nСтепень окисления — вспомогательная величина для учёта распределения электронов в молекуле.'],
                    3 => ['title' => 'Oxidation state', 'content' => '# Oxidation state\n\nThe oxidation state, sometimes referred to as oxidation number, describes the degree of oxidation of an atom.'],
                ]
            ],
            [
                'type' => 'theory',
                'order' => 5,
                'translations' => [
                    1 => ['title' => 'Kislotalar', 'content' => '# Kislotalar\n\nKislotalar — tarkibida metall atomlariga almashina oladigan vodorod atomlari va kislota qoldigʻidan iborat murakkab moddalar.'],
                    2 => ['title' => 'Кислоты', 'content' => '# Кислоты\n\nКислоты — сложные вещества, в состав которых входят атомы водорода и кислотный остаток.'],
                    3 => ['title' => 'Acids', 'content' => '# Acids', 'content' => 'An acid is a molecule or ion capable of donating a proton.'],
                ]
            ],
            [
                'type' => 'theory',
                'order' => 6,
                'translations' => [
                    1 => ['title' => 'Asoslar', 'content' => '# Asoslar\n\nAsoslar — tarkibida metall atomi va bitta yoki bir nechta gidroksil (OH) guruhlari boʻlgan murakkab moddalar.'],
                    2 => ['title' => 'Основания', 'content' => '# Основания\n\nОснования — сложные вещества, состоящие из ионов металлов и связанных с ними одной или нескольких гидроксильных групп.'],
                    3 => ['title' => 'Bases', 'content' => '# Bases\n\nIn chemistry, there are three definitions in common use of the word base: Arrhenius bases, Brønsted bases, and Lewis bases.'],
                ]
            ],
            [
                'type' => 'theory',
                'order' => 7,
                'translations' => [
                    1 => ['title' => 'Tuzlar', 'content' => '# Tuzlar\n\nTuzlar — tarkibi metall atomlari va kislota qoldiqlaridan iborat boʻlgan murakkab moddalar.'],
                    2 => ['title' => 'Соли', 'content' => '# Соли\n\nСоли — сложные вещества, которые состоят из катионов металлов и анионов кислотных остатков.'],
                    3 => ['title' => 'Salts', 'content' => '# Salts\n\nIn chemistry, a salt is a chemical compound consisting of an ionic assembly of a positive ion and a negative ion.'],
                ]
            ],
            [
                'type' => 'theory',
                'order' => 8,
                'translations' => [
                    1 => ['title' => 'Oksidlar', 'content' => '# Oksidlar\n\nOksidlar — ikki elementdan tashkil topgan, biri kislorod boʻlgan murakkab moddalar.'],
                    2 => ['title' => 'Оксиды', 'content' => '# Оксиды\n\nОксиды — бинарные соединения химического элемента с кислородом в степени окисления −2.'],
                    3 => ['title' => 'Oxides', 'content' => '# Oxides\n\nAn oxide is a chemical compound that contains at least one oxygen atom and one other element in its chemical formula.'],
                ]
            ],
            [
                'type' => 'theory',
                'order' => 9,
                'translations' => [
                    1 => ['title' => 'Elektrolitik dissotsiatsiya', 'content' => '# Elektrolitik dissotsiatsiya\n\nElektrolitik dissotsiatsiya — eritmada yoki suyuqlanmada moddalarning ionlarga parchalanish jarayoni.'],
                    2 => ['title' => 'Электролитическая диссоциация', 'content' => '# Электролитическая диссоциация\n\nЭлектролитическая диссоциация — процесс распада электролита на ионы при его растворении или плавлении.'],
                    3 => ['title' => 'Electrolytic dissociation', 'content' => '# Electrolytic dissociation\n\nElectrolytic dissociation is the separation of a compound into its ions in the solution.'],
                ]
            ],
            // Lab and Practice samples
            [
                'type' => 'lab',
                'order' => 1,
                'translations' => [
                    1 => ['title' => 'Tuzlar eritmalari va metallar', 'content' => '# Laboratoriya ishi: Tuzlar eritmalari va metallar\n\nMetall qaytaruvchanligini solishtirish.'],
                    2 => ['title' => 'Растворы солей и металлы', 'content' => '# Лабораторная работа: Растворы солей и металлы\n\nСравнение восстановительной способности металлов.'],
                    3 => ['title' => 'Salt solutions and metals', 'content' => '# Lab: Salt solutions and metals\n\nComparing the reducing ability of metals.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 2,
                'translations' => [
                    1 => ['title' => 'Natriy, kaliy, kalsiy tuzlari', 'content' => '# Laboratoriya ishi: Natriy, kaliy, kalsiy tuzlari\n\nAlanga ranglarini aniqlash.'],
                    2 => ['title' => 'Соли натрия, калия, кальция', 'content' => '# Лабораторная работа: Соли натрия, калия, кальция\n\nОпределение цвета пламени.'],
                    3 => ['title' => 'Sodium, potassium, calcium salts', 'content' => '# Lab: Sodium, potassium, calcium salts\n\nDetermination of flame colors.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 3,
                'translations' => [
                    1 => ['title' => 'Metallar namunalarini ko\'zdan kechirish', 'content' => '# Laboratoriya ishi: Metallar namunalarini ko\'zdan kechirish\n\nFizik xossalarni tahlil qilish.'],
                    2 => ['title' => 'Осмотр образцов металлов', 'content' => '# Лабораторная работа: Осмотр образцов металлов\n\nАнализ физических свойств.'],
                    3 => ['title' => 'Inspection of metal samples', 'content' => '# Lab: Inspection of metal samples\n\nAnalysis of physical properties.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 4,
                'translations' => [
                    1 => ['title' => 'Vodorod olish', 'content' => '# Laboratoriya ishi: Vodorod olish\n\nMetallning kislota bilan reaksiyasi.'],
                    2 => ['title' => 'Получение водорода', 'content' => '# Лабораторная работа: Получение водорода\n\nРеакция металла с кислотой.'],
                    3 => ['title' => 'Hydrogen preparation', 'content' => '# Lab: Hydrogen preparation\n\nReaction of metal with acid.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 5,
                'translations' => [
                    1 => ['title' => 'Kislorod olish', 'content' => '# Laboratoriya ishi: Kislorod olish\n\nVodorod peroksidni parchalash.'],
                    2 => ['title' => 'Получение кислорода', 'content' => '# Лабораторная работа: Получение кислорода\n\nРазложение перекиси водорода.'],
                    3 => ['title' => 'Oxygen preparation', 'content' => '# Lab: Oxygen preparation\n\nDecomposition of hydrogen peroxide.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 6,
                'translations' => [
                    1 => ['title' => 'Karbonat angidrid olish', 'content' => '# Laboratoriya ishi: Karbonat angidrid olish\n\nKarbonatlarga kislota ta\'siri.'],
                    2 => ['title' => 'Получение углекислого газа', 'content' => '# Лабораторная работа: Получение углекислого газа\n\nДействие кислоты на карбонаты.'],
                    3 => ['title' => 'Carbon dioxide preparation', 'content' => '# Lab: Carbon dioxide preparation\n\nAction of acid on carbonates.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 7,
                'translations' => [
                    1 => ['title' => 'Ammiak olish', 'content' => '# Laboratoriya ishi: Ammiak olish\n\nAmmoniy tuzlarini ishqor bilan isitish.'],
                    2 => ['title' => 'Получение аммиака', 'content' => '# Лабораторная работа: Получение аммиака\n\nНагревание солей аммония со щелочью.'],
                    3 => ['title' => 'Ammonia preparation', 'content' => '# Lab: Ammonia preparation\n\nHeating ammonium salts with alkali.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 8,
                'translations' => [
                    1 => ['title' => 'Mis sulfat kristallarini o\'stirish', 'content' => '# Laboratoriya ishi: Mis sulfat kristallarini o\'stirish\n\nKristallanish jarayoni.'],
                    2 => ['title' => 'Выращивание кристаллов медного купороса', 'content' => '# Лабораторная работа: Выращивание кристаллов медного купороса\n\nПроцесс кристаллизации.'],
                    3 => ['title' => 'Growing copper sulfate crystals', 'content' => '# Lab: Growing copper sulfate crystals\n\nCrystallization process.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 9,
                'translations' => [
                    1 => ['title' => 'Kislota va ishqorning neytrallanishi', 'content' => '# Laboratoriya ishi: Kislota va ishqorning neytrallanishi\n\npH indikatorlar bilan ishlash.'],
                    2 => ['title' => 'Нейтрализация кислоты и щелочи', 'content' => '# Лабораторная работа: Нейтрализация кислоты и щелочи\n\nРабота с pH индикаторами.'],
                    3 => ['title' => 'Neutralization of acid and alkali', 'content' => '# Lab: Neutralization of acid and alkali\n\nWorking with pH indicators.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 10,
                'translations' => [
                    1 => ['title' => 'Temir va mis sulfat reaksiyasi', 'content' => '# Laboratoriya ishi: Temir va mis sulfat reaksiyasi\n\nO\'rin olish reaksiyasi.'],
                    2 => ['title' => 'Реакция железа и сульфата меди', 'content' => '# Лабораторная работа: Реакция железа и сульфата меди\n\nРеакция замещения.'],
                    3 => ['title' => 'Reaction of iron and copper sulfate', 'content' => '# Lab: Reaction of iron and copper sulfate\n\nSubstitution reaction.'],
                ]
            ],
            [
                'type' => 'lab',
                'order' => 11,
                'translations' => [
                    1 => ['title' => 'Kraxmal va yod reaksiyasi', 'content' => '# Laboratoriya ishi: Kraxmal va yod reaksiyasi\n\nSifat reaksiyasi.'],
                    2 => ['title' => 'Реакция крахмала и йода', 'content' => '# Лабораторная работа: Реакция крахмала и йода\n\nКачественная реакция.'],
                    3 => ['title' => 'Reaction of starch and iodine', 'content' => '# Lab: Reaction of starch and iodine\n\nQualitative reaction.'],
                ]
            ],
            [
                'type' => 'practice',
                'order' => 1,
                'translations' => [
                    1 => ['title' => 'Amaliy ish: Ishqoriy metallar va kalsiy', 'content' => '# Amaliy ish: Ishqoriy metallar va kalsiy\n\nNatriy, kaliy, kalsiy bo\'yicha tajribalar.'],
                    2 => ['title' => 'Практическая работа: Щелочные металлы и кальций', 'content' => '# Практическая работа: Щелочные металлы и кальций\n\nОпыты с натрием, калием и кальцием.'],
                    3 => ['title' => 'Practical work: Alkali metals and calcium', 'content' => '# Practical work: Alkali metals and calcium\n\nExperiments with sodium, potassium and calcium.'],
                ]
            ],
            [
                'type' => 'practice',
                'order' => 2,
                'translations' => [
                    1 => ['title' => 'Amaliy ish: Metallar', 'content' => '# Amaliy ish: Metallar\n\nMetallar mavzusi bo\'yicha mashg\'ulot.'],
                    2 => ['title' => 'Практическая работа: Металлы', 'content' => '# Практическая работа: Металлы\n\nЗанятие по теме металлы.'],
                    3 => ['title' => 'Practical work: Metals', 'content' => '# Practical work: Metals\n\nLesson on the topic of metals.'],
                ]
            ],
        ];

        foreach ($lessons as $l) {
            $lesson = Lesson::create([
                'type' => $l['type'],
                'order' => $l['order'],
                'is_active' => true,
            ]);

            $this->seedLessonTranslationRows($lesson, $l['translations'], $byCode);
        }
    }
}
