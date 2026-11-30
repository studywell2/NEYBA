<?php

namespace Database\Seeders;

use App\Models\Lga;
use App\Models\Neighbourhood;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NeighbourhoodSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [

            // 1. AGEGE
            'Agege' => [
                'Agege',
                'Dopemu',
                'Orile Agege',
                'Oko Oba',
                'Pen Cinema',
                'Mangoro',
                'Isale Oja',
                'Onipetesi',
            ],

            // 2. AJEROMI-IFELODUN
            'Ajeromi-Ifelodun' => [
                'Ajegunle',
                'Olodi Apapa',
                'Tolu',
                'Boundary',
                'Alaba Oro',
                'Awodi Ora',
                'Layeni',
            ],

            // 3. ALIMOSHO
            'Alimosho' => [
                'Ikotun',
                'Egbeda',
                'Idimu',
                'Igando',
                'Akowonjo',
                'Abule Egba',
                'Ayobo',
                'Ipaja',
                'Shasha',
                'Isheri Olofin',
            ],

            // 4. AMUWO-ODOFIN
            'Amuwo-Odofin' => [
                'Festac Town',
                'Mile 2',
                'Satellite Town',
                'Kirikiri',
                'Ijegun',
                'Apple Junction',
                'Amuwo',
                'Igbologun',
            ],

            // 5. APAPA
            'Apapa' => [
                'Apapa',
                'Apapa GRA',
                'Ijora',
                'Marine Beach',
                'Coconut',
                'Liverpool',
                'Tincan Island',
            ],

            // 6. BADAGRY
            'Badagry' => [
                'Badagry',
                'Ajara',
                'Ibereko',
                'Seme',
                'Topo',
                'Apa',
                'Gberefu',
            ],

            // 7. EPE
            'Epe' => [
                'Epe',
                'Poka',
                'Odomola',
                'Itoikin',
                'Ejirin',
                'Igboye',
                'Agbowa',
            ],

            // 8. ETI-OSA
            'Eti-Osa' => [
                'Victoria Island',
                'Ikoyi',
                'Lekki',
                'Ajah',
                'Ikate',
                'Osapa London',
                'Sangotedo',
                'Ilasan',
                'Oniru',
                'Obalende',
            ],

            // 9. IBEJU-LEKKI
            'Ibeju-Lekki' => [
                'Akodo',
                'Ibeju',
                'Eleko',
                'Awoyaya',
                'Lakowe',
                'Orimedu',
                'Eleranigbe',
                'Bogije',
            ],

            // 10. IFAKO-IJAIYE
            'Ifako-Ijaiye' => [
                'Ifako',
                'Ijaiye',
                'Ojokoro',
                'Iju',
                'Fagba',
                'Agbado',
                'Abule Egba',
            ],

            // 11. IKEJA
            'Ikeja' => [
                'Ikeja GRA',
                'Allen Avenue',
                'Opebi',
                'Oregun',
                'Alausa',
                'Computer Village',
                'Oba Akran',
                'Anifowoshe',
                'Maryland',
                'Onigbongbo',
            ],

            // 12. IKORODU
            'Ikorodu' => [
                'Ikorodu Town',
                'Igbogbo',
                'Bayeku',
                'Imota',
                'Ijede',
                'Agric',
                'Itamaga',
                'Isiu',
                'Gberigbe',
            ],

            // 13. KOSOFE
            'Kosofe' => [
                'Ketu',
                'Mile 12',
                'Ikosi',
                'Magodo',
                'Isheri',
                'Ojota',
                'Shangisha',
                'Agboyi',
                'Owode Onirin',
            ],

            // 14. LAGOS ISLAND
            'Lagos Island' => [
                'Lagos Island',
                'Isale Eko',
                'Idumota',
                'Obalende',
                'Marina',
                'Campos',
                'Olowogbowo',
                'Ebute Ero',
            ],

            // 15. LAGOS MAINLAND
            'Lagos Mainland' => [
                'Yaba',
                'Ebute Metta',
                'Oyingbo',
                'Iwaya',
                'Sabo',
                'Onike',
                'Jibowu',
                'Alagomeji',
            ],

            // 16. MUSHIN
            'Mushin' => [
                'Mushin',
                'Papa Ajao',
                'Idi Oro',
                'Itire',
                'Odi Olowo',
                'Babalosa',
                'Olateju',
                'Palm Avenue',
            ],

            // 17. OJO
            'Ojo' => [
                'Ojo Town',
                'Iba',
                'Okokomaiko',
                'Alaba International',
                'Ijanikin',
                'Trade Fair',
                'Lagos State University',
                'Ajangbadi',
            ],

            // 18. OSHODI-ISOLO
            'Oshodi-Isolo' => [
                'Oshodi',
                'Isolo',
                'Ejigbo',
                'Mafoluku',
                'Ajao Estate',
                'Okota',
                'Ilasamaja',
                'Isagatedo',
                'Shogunle',
            ],

            // 19. SHOMOLU
            'Shomolu' => [
                'Shomolu',
                'Bariga',
                'Pedro',
                'Palmgrove',
                'Onipanu',
                'Bajulaiye',
                'Fadeyi',
                'Akoka',
            ],

            // 20. SURULERE
            'Surulere' => [
                'Surulere',
                'Aguda',
                'Stadium',
                'Ojuelegba',
                'Lawanson',
                'Ijesha',
                'Bode Thomas',
                'Adeniran Ogunsanya',
                'Itire',
            ],

        ];

        foreach ($locations as $lgaName => $neighbourhoods) {

            $lga = Lga::where('name', $lgaName)->first();

            if (!$lga) {
                $this->command->warn(
                    "LGA not found: {$lgaName}. Skipping."
                );

                continue;
            }

            foreach ($neighbourhoods as $name) {

                $slug = Str::slug($lgaName . '-' . $name);

                Neighbourhood::updateOrCreate(
                    [
                        'lga_id' => $lga->id,
                        'slug' => $slug,
                    ],
                    [
                        'name' => $name,
                        'is_active' => true,
                    ]
                );
            }

            $this->command->info(
                "{$lgaName}: " . count($neighbourhoods) .
                " neighbourhoods processed."
            );
        }

        $this->command->info(
            'NEYBA neighbourhood seeding completed.'
        );
    }
}
