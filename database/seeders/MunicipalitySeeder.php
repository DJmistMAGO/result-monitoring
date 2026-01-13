<?php

namespace Database\Seeders;

use App\Models\Barangay;
use App\Models\Municipality;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MunicipalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Bulan' => [
                    'A. BONIFACIO', 'ABAD SANTOS', 'AGUINALDO', 'ANTIPOLO', 'AQUINO', 'BEGUIN', 'BICAL', 'BONGA',
                    'BUTAG', 'CADANDANAN', 'CALOMAGON', 'CALPI', 'COCOK-CABITAN', 'DAGANAS', 'DANAO', 'DOLOS',
                    'E. QUIRINO', 'FABRICA', 'G. DEL PILAR', 'GATE', 'INARARAN', 'J. GERONA', 'JAMORAWON',
                    'JP LAUREL', 'LAJONG', 'LIBERTAD', 'M. ROXAS', 'MAGSAYSAY', 'MANAGANAGA', 'MARINAB',
                    'MONTECALVARIO', 'N. ROQUE', 'NAMO', 'NASUJE', 'OBRERO', 'OSMEÑA', 'OTAVI', 'PADRE DIAZ',
                    'PALALE', 'QUEZON', 'R. GERONA', 'RECTO', 'SAGRADA', 'SAN FRANCISCO', 'SAN ISIDRO',
                    'SAN JUAN BAGO', 'SAN JUAN DAAN', 'SAN RAFAEL', 'SAN RAMON', 'SAN VICENTE', 'SIGAD',
                    'SOMAGONGSONG', 'STA. REMEDIOS', 'STA. TERESITA', 'TAROMATA', 'ZONE 1', 'ZONE 2',
                    'ZONE 3', 'ZONE 4', 'ZONE 5', 'ZONE 6', 'ZONE 7', 'ZONE 8'
                ],

            'Irosin' => [
                'BACOLOD (POBLACION)', 'BAGSANGAN', 'BATANG', 'BOLOS', 'BUENAVISTA', 'BULAWAN', 'CARRIEDO',
                'CASINI', 'CAWAYAN', 'COGON', 'GABAO', 'GULANG-GULANG', 'GUMAPIA', 'LIANG', 'MACAWAYAN',
                'MAPASO', 'MONBON', 'PATAG', 'SALVACION', 'SAN AGUSTIN (POBLACION)', 'SAN ISIDRO',
                'SAN JUAN (POBLACION)', 'SAN JULIAN (POBLACION)', 'SAN PEDRO', 'SANTO DOMINGO',
                'TABON TABON', 'TINAMPO', 'TONGDOL',
            ],

            'Barcelona' => [
                'ALEGRIA', 'BAGACAY', 'BANGATE', 'BUGTONG', 'CAGANG', 'FABRICA', 'JIBONG', 'LAGO', 'LAYOG',
                'LUNETA', 'MACABARI', 'MAPAPAC', 'OLANDIA', 'PAGHALUBAN', 'POBLACION CENTRAL',
                'POBLACION NORTE', 'POBLACION SUR', 'PUTIAO', 'SAN ANTONIO', 'SAN ISIDRO', 'SAN RAMON',
                'SAN VICENTE', 'SANTA CRUZ', 'SANTA LOURDES', 'TAGDON',
            ],

            'Bulusan' => [
                'BAGACAY', 'CENTRAL POBLACION', 'COGON', 'DANCALAN', 'DAPDAP', 'LALUD', 'LOOBAN (POBLACION)', 'MABUHAY (POBLACION)', 'MADLAWON (POBLACION)',
                'POCTOL (POBLACION)', 'POROG', 'SABANG (POBLACION)', 'SALVACION', 'SAN ANTONIO', 'SAN BERNARDO', 'SAN FRANCISCO', 'SAN ISIDRO', 'SAN JOSE',
                'SAN RAFAEL', 'SAN ROQUE', 'SAN VICENTE', 'SANTA BARBARA', 'SAPNGAN (POBLACION)', 'TINAMPO'
            ],
            'Gubat' => [
                'ARIMAN', 'BAGACAY', 'BALUD DEL NORTE', 'BALUD DEL SUR', 'BENGUET', 'BENTUCO', 'BERIRAN', 'BUENAVISTA', 'BULACAO', 'CABIGAAN',
                'CABIGUHAN', 'CARRIEDO', 'CASILI', 'COGON', 'COTA NA DACO (POBLACION)', 'DITA', 'JUPI', 'LAPINIG', 'LUNA-CANDOL (POBLACION)',
                'MANAPAO', 'MANOOK (POBLACION)', 'NAAGTAN', 'NATO', 'NAZARENO', 'OGAO', 'PACO', 'PANGANIBAN (POBLACION)', 'PARADIJON (POBLACION)',
                'PATAG', 'PAYAWIN', 'PINONTINGAN (POBLACION)', 'RIZAL', 'SAN IGNACIO', 'SANGAT', 'SANTA ANA', 'TABI', 'TAGAYTAY', 'TIGKIW',
                'TIRIS', 'TOGAWE', 'UNION', 'VILLAREAL'
            ],
            'Juban' => [
                'ANOG', 'AROROY', 'BACOLOD', 'BINANUAHAN', 'BIRIRAN', 'BURABURAN', 'CALATEO', 'CALMAYON', 'CAROHAYON', 'CATANAGAN',
                'CATANUSAN', 'COGON', 'EMBARCADERO', 'GURUYAN', 'LAJONG', 'MAALO', 'NORTH POBLACION', 'PUTING SAPA', 'RANGAS',
                'SABLAYAN', 'SIPAYA', 'SOUTH POBLACION', 'TABOC', 'TINAGO', 'TUGHAN'
            ],
            'Matnog' => [
                'BALOCAWE', 'BANOGAO', 'BANUANGDAAN', 'BARIIS', 'BOLO', 'BON-OT BIG', 'BON-OT SMALL', 'CABAGAHAN', 'CALAYUAN', 'CALINTAAN',
                'CALOOCAN (POBLACION)', 'CALPI', 'CAMACHILES (POBLACION)', 'CAMCAMAN (POBLACION)', 'CORON-CORON', 'CULASI', 'GADGARON',
                'GENABLAN OCCIDENTAL', 'GENABLAN ORIENTAL', 'HIDHID', 'LABOY', 'LAJONG', 'MAMBAJOG', 'MANJUNLAD', 'MANURABI', 'NABURACAN',
                'PAGHULIRAN', 'PANGI', 'PAWA', 'POROPANDAN', 'SANTA ISABEL', 'SINALMACAN', 'SINANG-ATAN', 'SINIBARAN', 'SISIGON', 'SUA',
                'SULANGAN', 'TABLAC (POBLACION)', 'TABUNAN (POBLACION)', 'TUGAS (POBLACION)'
            ],
            'Prieto Diaz' => [
                'BRILLANTE (POBLACION)', 'BULAWAN', 'CALAO', 'CARAYAT', 'DIAMANTE', 'GOGON', 'LUPI', 'MANINGCAY DE ORO', 'MANLABONG',
                'PERLAS', 'QUIDOLOG', 'RIZAL', 'SAN ANTONIO', 'SAN FERNANDO', 'SAN ISIDRO', 'SAN RAMON', 'SAN RAFAEL', 'SAN JUAN',
                'SANTA LOURDES', 'SANTO DOMINGO', 'TALISAYAN', 'TUPAZ', 'ULAG'
            ],

            'Sta. Magdalena' => [
                'POBLACION I', 'POBLACION II', 'POBLACION III', 'POBLACION IV', 'LA ESPERANZA', 'PENAFRANCIA', 'SALVACION', 'SAN ANTONIO',
                'SAN BARTOLOME', 'SAN EUGENIO', 'SAN ISIDRO', 'SAN RAFAEL', 'SAN ROQUE', 'SAN SEBASTIAN'
            ],
        ];

        foreach ($data as $municipalityName => $barangays) {
            $municipality = Municipality::create(['name' => $municipalityName]);

            foreach ($barangays as $brgy) {
                Barangay::create([
                    'municipality_id' => $municipality->id,
                    'name' => strtoupper(trim($brgy)),
                ]);
            }
        }
    }
}
