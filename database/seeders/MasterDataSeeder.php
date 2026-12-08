<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\DosenAlias;
use App\Models\MataKuliah;
use App\Models\MkSynonym;
use App\Models\Prodi;
use App\Models\Ruangan;
use App\Services\TextHelper;
use Illuminate\Database\Seeder;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $basePath = base_path();
        $reader = new Xlsx;
        $reader->setReadDataOnly(true);

        // 1. Prodis
        $prodiDefs = [
            'TREM' => ['nama' => 'Teknik Rekayasa Elektro Mekanis', 'template' => 'template_import_kelas.xlsx'],
            'RPL' => ['nama' => 'Teknologi Rekayasa Perangkat Lunak', 'template' => 'template_import_kelas_20261 RPL.xlsx'],
            'BD' => ['nama' => 'Bisnis Digital', 'template' => 'template_import_kelas_20261 BD.xlsx'],
            'MRI' => ['nama' => 'Manajemen Relasi Industri', 'template' => 'template_import_kelas_20261 MRI.xlsx'],
        ];

        $prodiModels = [];
        foreach ($prodiDefs as $kode => $info) {
            $prodiModels[$kode] = Prodi::updateOrCreate(
                ['kode' => $kode],
                [
                    'nama' => $info['nama'],
                    'jenjang' => 'D4',
                    'template_filename' => $info['template'],
                ]
            );
        }

        // 2. Load Dosen & Ruangan from TREM template (master reference)
        $tremFile = $basePath.DIRECTORY_SEPARATOR.'template_import_kelas.xlsx';
        if (file_exists($tremFile)) {
            $spreadsheet = $reader->load($tremFile);

            // Dosen
            $dosenSheet = $spreadsheet->getSheetByName('Daftar Dosen');
            if ($dosenSheet) {
                $rows = $dosenSheet->toArray();
                foreach (array_slice($rows, 1) as $r) {
                    $nip = trim((string) ($r[0] ?? ''));
                    $nama = trim((string) ($r[1] ?? ''));
                    if ($nip !== '' && $nama !== '') {
                        Dosen::updateOrCreate(
                            ['nip' => $nip],
                            [
                                'nama' => $nama,
                                'clean_nama' => TextHelper::clean($nama),
                            ]
                        );
                    }
                }
            }

            // Ruangan
            $ruangSheet = $spreadsheet->getSheetByName('Daftar Ruangan');
            if ($ruangSheet) {
                $rows = $ruangSheet->toArray();
                foreach (array_slice($rows, 1) as $r) {
                    $kode = trim((string) ($r[0] ?? ''));
                    $nama = trim((string) ($r[1] ?? ''));
                    if ($kode !== '' && $nama !== '') {
                        Ruangan::updateOrCreate(
                            ['kode_siakad' => $kode],
                            [
                                'nama' => $nama,
                                'kapasitas' => 30,
                            ]
                        );
                    }
                }
            }
        }

        // 3. Load Mata Kuliah for each Prodi
        foreach ($prodiDefs as $kode => $info) {
            $tplFile = $basePath.DIRECTORY_SEPARATOR.$info['template'];
            if (! file_exists($tplFile)) {
                continue;
            }

            $prodi = $prodiModels[$kode];
            $spreadsheet = $reader->load($tplFile);
            $mkSheet = $spreadsheet->getSheetByName('Daftar MK Kurikulum');
            if (! $mkSheet) {
                continue;
            }

            $rows = $mkSheet->toArray();
            foreach (array_slice($rows, 1) as $r) {
                $sem = (int) ($r[0] ?? 1);
                $kodeMk = trim((string) ($r[1] ?? ''));
                $namaMk = trim((string) ($r[2] ?? ''));
                $sks = (int) ($r[3] ?? 2);

                if ($kodeMk !== '' && $namaMk !== '') {
                    MataKuliah::updateOrCreate(
                        [
                            'prodi_id' => $prodi->id,
                            'kode_mk' => $kodeMk,
                        ],
                        [
                            'nama_mk' => $namaMk,
                            'clean_nama' => TextHelper::clean($namaMk),
                            'sks_teori' => $sks,
                            'sks_prak' => 0,
                            'sks_total' => $sks,
                            'semester' => $sem ?: 1,
                        ]
                    );
                }
            }
        }

        // 4. Dosen Aliases
        $aliases = [
            'masrajudin' => '0419067303',
            'masrajuddin' => '0419067303',
            'khairul falah' => '011',
            'hairul falah' => '011',
            'imam prasojo' => '048',
            'imam prasodjo' => '048',
            'marya ulfah' => '21941026004',
            'fadlinatin' => '21941026004',
            'dudi' => '005',
            'zaenal' => '096',
            'siswanto' => '068',
            'tri djoko' => '018',
            'fajri ali' => '0410096702',
            'lantip pramono' => '017',
            'toto haksoro' => '0422016401',
            'padang wardoyo' => '0424096905',
            'ari handoko' => '051',
            'bob anthony' => '051',
            'siti rohmah' => '045',
            'agus humaidi' => '0410058304',
            'arief robi' => '014',
            'nuryati' => '0405117704',
            'ali imron' => '022',
            'mufti sofyan' => '057',
            'irfan alfi' => '089',
            'helmi komara' => '032',
            'sidik susilo' => '045006007',
            'adityas nirmala' => '0419086302',
            'asep rosid' => '045006002',
            'kurniawan putra' => '093',
            'fathullah' => '010',
            'daerobby' => '049',
            'linda evan' => '039',
            'shodik nuryadhin' => '19760512002',
            'sodikin' => '19850117009',
            'efi rohman' => '0401078404',
            'ainin najmi' => '0404048903',
            'yudistira' => '25110003',
        ];

        foreach ($aliases as $alias => $nip) {
            $dosen = Dosen::where('nip', $nip)->first();
            if ($dosen) {
                DosenAlias::updateOrCreate(
                    ['clean_alias' => TextHelper::clean($alias)],
                    [
                        'alias_name' => $alias,
                        'target_dosen_id' => $dosen->id,
                    ]
                );
            }
        }

        // 5. MK Synonyms mapping
        $synonymList = [
            // RPL
            ['prodi' => 'RPL', 'raw' => 'Desain Grafis', 'siakad' => 'Disain Grafis'],
            ['prodi' => 'RPL', 'raw' => 'Design Grafis', 'siakad' => 'Disain Grafis'],
            // BD
            ['prodi' => 'BD', 'raw' => 'Dasar Pengolahan Data & Visualisasi', 'siakad' => 'Aplikasi Pengolahan Data'],
            ['prodi' => 'BD', 'raw' => 'Pengantar TI & Transformasi Digital', 'siakad' => 'Pengantar Teknologi Informasi'],
            ['prodi' => 'BD', 'raw' => 'Aspek Hukum Bisnis Digital', 'siakad' => 'Aspek Hukum Dalam Bisnis'],
            ['prodi' => 'BD', 'raw' => 'User Experience & Interaksi Digital', 'siakad' => 'Interaksi Manusia dan Komputer'],
            ['prodi' => 'BD', 'raw' => 'Pemrograman Dasar (Algo 1)', 'siakad' => 'Algoritma dan Pemrograman I'],
            ['prodi' => 'BD', 'raw' => 'Business Intelligence & Analytics', 'siakad' => 'Business Inteligent'],
            ['prodi' => 'BD', 'raw' => 'Design Grafis', 'siakad' => 'Disain Grafis'],
            ['prodi' => 'BD', 'raw' => 'Technopreneurship (Kewirausahaan Digital)', 'siakad' => 'Technopreunership'],
            ['prodi' => 'BD', 'raw' => 'Technopreneurship', 'siakad' => 'Technopreunership'],
            ['prodi' => 'BD', 'raw' => 'Proposal TA', 'siakad' => 'Proposal Skripsi'],
            ['prodi' => 'BD', 'raw' => 'Metodologi Peningkatan produktivitas', 'siakad' => 'Metodologi Peningkatan Produktifitas'],
            ['prodi' => 'BD', 'raw' => 'Negosiasi & Resolusi Konflik', 'siakad' => 'Negosiasi dan Resolusi Konflik'],
            ['prodi' => 'BD', 'raw' => 'Manajemen Teknologi Pengembangan Produk Baru', 'siakad' => 'Manajemen Teknologi dan Pengembangan Produk Baru'],
            ['prodi' => 'BD', 'raw' => 'Tugas AKhir Angkatan 22/23', 'siakad' => 'Skripsi'],
            ['prodi' => 'BD', 'raw' => 'Tugas AKhir Angkatan 21/22', 'siakad' => 'Skripsi'],
            ['prodi' => 'BD', 'raw' => 'Tugas Akhir', 'siakad' => 'Skripsi'],
            // MRI
            ['prodi' => 'MRI', 'raw' => 'Penddikan Agama Islam', 'siakad' => 'Pendidikan Agama Islam'],
            ['prodi' => 'MRI', 'raw' => 'Pengantar Management', 'siakad' => 'Pengantar Manajemen'],
            ['prodi' => 'MRI', 'raw' => 'E- Businees', 'siakad' => 'E-Business'],
            ['prodi' => 'MRI', 'raw' => 'E- Business', 'siakad' => 'E-Business'],
        ];

        foreach ($synonymList as $item) {
            $prodi = $prodiModels[$item['prodi']] ?? null;
            if (! $prodi) {
                continue;
            }

            $cleanTarget = TextHelper::clean($item['siakad']);
            $targetMk = MataKuliah::where('prodi_id', $prodi->id)
                ->where(function ($q) use ($cleanTarget) {
                    $q->where('clean_nama', $cleanTarget)
                        ->orWhere('clean_nama', 'like', "%{$cleanTarget}%");
                })->first();

            if ($targetMk) {
                MkSynonym::updateOrCreate(
                    [
                        'prodi_id' => $prodi->id,
                        'clean_name' => TextHelper::clean($item['raw']),
                    ],
                    [
                        'raw_name' => $item['raw'],
                        'target_mk_id' => $targetMk->id,
                    ]
                );
            }
        }
    }
}
