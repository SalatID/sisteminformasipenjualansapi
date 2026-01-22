<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KategoriUsia;
use App\Models\KategoriTanding;
use App\Models\BeratTanding;

class MasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori_usia =[
            [
                "label" => "Pra Usia Dini",
                "usia_min" => 0,
                "usia_max" => 5,
                "tingkat_pendidikan" => "TK",
                "berat_tanding" =>[
                    [
                        "lable"=>"Under Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>0,
                        "berat_max"=>16,
                    ],
                    [
                        "lable"=>"Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>16,
                        "berat_max"=>18,
                    ],
                    [
                        "lable" => "Kelas B",
                        "kategori_usia_id" => "1",
                        "berat_min" => 18,
                        "berat_max" => 20,
                    ],
                    [
                        "lable" => "Kelas C",
                        "kategori_usia_id" => "1",
                        "berat_min" => 20,
                        "berat_max" => 22,
                    ],
                    [
                        "lable" => "Kelas D",
                        "kategori_usia_id" => "1",
                        "berat_min" => 22,
                        "berat_max" => 24,
                    ],
                    [
                        "lable" => "Kelas E",
                        "kategori_usia_id" => "1",
                        "berat_min" => 24,
                        "berat_max" => 26,
                    ],
                    [
                        "lable" => "Kelas F",
                        "kategori_usia_id" => "1",
                        "berat_min" => 26,
                        "berat_max" => 28,
                    ],
                    [
                        "lable" => "Kelas G",
                        "kategori_usia_id" => "1",
                        "berat_min" => 28,
                        "berat_max" => 30,
                    ],
                    [
                        "lable" => "Kelas H",
                        "kategori_usia_id" => "1",
                        "berat_min" => 30,
                        "berat_max" => 32,
                    ],
                    [
                        "lable" => "Kelas I",
                        "kategori_usia_id" => "1",
                        "berat_min" => 32,
                        "berat_max" => 34,
                    ],
                ]
            ],
            [
                "label" => "Usia Dini 1",
                "usia_min" => 5,
                "usia_max" => 8,
                "tingkat_pendidikan" => "SD",
                "berat_tanding" =>[
                    [
                        "lable"=>"Under Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>0,
                        "berat_max"=>18,
                    ],
                    [
                        "lable"=>"Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>18,
                        "berat_max"=>20,
                    ],
                    [
                        "lable" => "Kelas B",
                        "kategori_usia_id" => "1",
                        "berat_min" => 20,
                        "berat_max" => 22,
                    ],
                    [
                        "lable" => "Kelas C",
                        "kategori_usia_id" => "1",
                        "berat_min" => 22,
                        "berat_max" => 24,
                    ],
                    [
                        "lable" => "Kelas D",
                        "kategori_usia_id" => "1",
                        "berat_min" => 24,
                        "berat_max" => 26,
                    ],
                    [
                        "lable" => "Kelas E",
                        "kategori_usia_id" => "1",
                        "berat_min" => 26,
                        "berat_max" => 28,
                    ],
                    [
                        "lable" => "Kelas F",
                        "kategori_usia_id" => "1",
                        "berat_min" => 28,
                        "berat_max" => 30,
                    ],
                    [
                        "lable" => "Kelas G",
                        "kategori_usia_id" => "1",
                        "berat_min" => 30,
                        "berat_max" => 32,
                    ],
                    [
                        "lable" => "Kelas H",
                        "kategori_usia_id" => "1",
                        "berat_min" => 32,
                        "berat_max" => 34,
                    ],
                    [
                        "lable" => "Kelas I",
                        "kategori_usia_id" => "1",
                        "berat_min" => 34,
                        "berat_max" => 36,
                    ],
                    [
                        "lable" => "Kelas J",
                        "kategori_usia_id" => "1",
                        "berat_min" => 36,
                        "berat_max" => 38,
                    ],
                    [
                        "lable" => "Kelas K",
                        "kategori_usia_id" => "1",
                        "berat_min" => 38,
                        "berat_max" => 40,
                    ],
                    [
                        "lable" => "Kelas L",
                        "kategori_usia_id" => "1",
                        "berat_min" => 40,
                        "berat_max" => 42,
                    ],
                    [
                        "lable" => "Kelas M",
                        "kategori_usia_id" => "1",
                        "berat_min" => 42,
                        "berat_max" => 44,
                    ],
                    [
                        "lable" => "Kelas N",
                        "kategori_usia_id" => "1",
                        "berat_min" => 44,
                        "berat_max" => 46,
                    ],
                    [
                        "lable" => "Kelas O",
                        "kategori_usia_id" => "1",
                        "berat_min" => 46,
                        "berat_max" => 48,
                    ],
                    [
                        "lable" => "Kelas P",
                        "kategori_usia_id" => "1",
                        "berat_min" => 48,
                        "berat_max" => 50,
                    ],
                    [
                        "lable" => "Kelas Bebas",
                        "kategori_usia_id" => "1",
                        "berat_min" => 50,
                        "berat_max" => 150,
                    ],
                ]
            ],
            [
                "label" => "Usia Dini 2",
                "usia_min" => 9,
                "usia_max" => 15,
                "tingkat_pendidikan" => "SD",
                "berat_tanding" =>[
                    [
                        "lable"=>"Under Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>0,
                        "berat_max"=>18,
                    ],
                    [
                        "lable"=>"Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>18,
                        "berat_max"=>20,
                    ],
                    [
                        "lable" => "Kelas B",
                        "kategori_usia_id" => "1",
                        "berat_min" => 20,
                        "berat_max" => 22,
                    ],
                    [
                        "lable" => "Kelas C",
                        "kategori_usia_id" => "1",
                        "berat_min" => 22,
                        "berat_max" => 24,
                    ],
                    [
                        "lable" => "Kelas D",
                        "kategori_usia_id" => "1",
                        "berat_min" => 24,
                        "berat_max" => 26,
                    ],
                    [
                        "lable" => "Kelas E",
                        "kategori_usia_id" => "1",
                        "berat_min" => 26,
                        "berat_max" => 28,
                    ],
                    [
                        "lable" => "Kelas F",
                        "kategori_usia_id" => "1",
                        "berat_min" => 28,
                        "berat_max" => 30,
                    ],
                    [
                        "lable" => "Kelas G",
                        "kategori_usia_id" => "1",
                        "berat_min" => 30,
                        "berat_max" => 32,
                    ],
                    [
                        "lable" => "Kelas H",
                        "kategori_usia_id" => "1",
                        "berat_min" => 32,
                        "berat_max" => 34,
                    ],
                    [
                        "lable" => "Kelas I",
                        "kategori_usia_id" => "1",
                        "berat_min" => 34,
                        "berat_max" => 36,
                    ],
                    [
                        "lable" => "Kelas J",
                        "kategori_usia_id" => "1",
                        "berat_min" => 36,
                        "berat_max" => 38,
                    ],
                    [
                        "lable" => "Kelas K",
                        "kategori_usia_id" => "1",
                        "berat_min" => 38,
                        "berat_max" => 40,
                    ],
                    [
                        "lable" => "Kelas L",
                        "kategori_usia_id" => "1",
                        "berat_min" => 40,
                        "berat_max" => 42,
                    ],
                    [
                        "lable" => "Kelas M",
                        "kategori_usia_id" => "1",
                        "berat_min" => 42,
                        "berat_max" => 44,
                    ],
                    [
                        "lable" => "Kelas N",
                        "kategori_usia_id" => "1",
                        "berat_min" => 44,
                        "berat_max" => 46,
                    ],
                    [
                        "lable" => "Kelas O",
                        "kategori_usia_id" => "1",
                        "berat_min" => 46,
                        "berat_max" => 48,
                    ],
                    [
                        "lable" => "Kelas P",
                        "kategori_usia_id" => "1",
                        "berat_min" => 48,
                        "berat_max" => 50,
                    ],
                    [
                        "lable" => "Kelas Bebas",
                        "kategori_usia_id" => "1",
                        "berat_min" => 50,
                        "berat_max" => 150,
                    ],
                ]
            ],
            [
                "label" => "Pra Remaja",
                "usia_min" => 11,
                "usia_max" => 20,
                "tingkat_pendidikan" => "SMP",
                "berat_tanding" =>[
                    [
                        "lable"=>"Under Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>0,
                        "berat_max"=>28,
                    ],
                    [
                        "lable"=>"Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>28,
                        "berat_max"=>31,
                    ],
                    [
                        "lable" => "Kelas B",
                        "kategori_usia_id" => "1",
                        "berat_min" => 31,
                        "berat_max" => 34,
                    ],
                    [
                        "lable" => "Kelas C",
                        "kategori_usia_id" => "1",
                        "berat_min" => 34,
                        "berat_max" => 37,
                    ],
                    [
                        "lable" => "Kelas D",
                        "kategori_usia_id" => "1",
                        "berat_min" => 37,
                        "berat_max" => 40,
                    ],
                    [
                        "lable" => "Kelas E",
                        "kategori_usia_id" => "1",
                        "berat_min" => 40,
                        "berat_max" => 43,
                    ],
                    [
                        "lable" => "Kelas F",
                        "kategori_usia_id" => "1",
                        "berat_min" => 43,
                        "berat_max" => 46,
                    ],
                    [
                        "lable" => "Kelas G",
                        "kategori_usia_id" => "1",
                        "berat_min" => 46,
                        "berat_max" => 49,
                    ],
                    [
                        "lable" => "Kelas H",
                        "kategori_usia_id" => "1",
                        "berat_min" => 49,
                        "berat_max" => 52,
                    ],
                    [
                        "lable" => "Kelas I",
                        "kategori_usia_id" => "1",
                        "berat_min" => 52,
                        "berat_max" => 55,
                    ],
                    [
                        "lable" => "Kelas J",
                        "kategori_usia_id" => "1",
                        "berat_min" => 55,
                        "berat_max" => 58,
                    ],
                    [
                        "lable" => "Kelas K",
                        "kategori_usia_id" => "1",
                        "berat_min" => 58,
                        "berat_max" => 61,
                    ],
                    [
                        "lable" => "Kelas L",
                        "kategori_usia_id" => "1",
                        "berat_min" => 61,
                        "berat_max" => 64,
                    ],
                    [
                        "lable" => "Kelas M",
                        "kategori_usia_id" => "1",
                        "berat_min" => 64,
                        "berat_max" => 67,
                    ],
                    [
                        "lable" => "Kelas N",
                        "kategori_usia_id" => "1",
                        "berat_min" => 67,
                        "berat_max" => 70,
                    ],
                    [
                        "lable" => "Kelas O",
                        "kategori_usia_id" => "1",
                        "berat_min" => 70,
                        "berat_max" => 73,
                    ],
                    [
                        "lable" => "Kelas Bebas",
                        "kategori_usia_id" => "1",
                        "berat_min" => 73,
                        "berat_max" => 200,
                    ],
                ]
            ],
            [
                "label" => "Remaja",
                "usia_min" => 13,
                "usia_max" => 22,
                "tingkat_pendidikan" => "SMA",
                "berat_tanding" =>[
                    [
                        "lable"=>"Under Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>0,
                        "berat_max"=>39,
                    ],
                    [
                        "lable"=>"Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>39,
                        "berat_max"=>43,
                    ],
                    [
                        "lable" => "Kelas B",
                        "kategori_usia_id" => "1",
                        "berat_min" => 43,
                        "berat_max" => 47,
                    ],
                    [
                        "lable" => "Kelas C",
                        "kategori_usia_id" => "1",
                        "berat_min" => 47,
                        "berat_max" => 51,
                    ],
                    [
                        "lable" => "Kelas D",
                        "kategori_usia_id" => "1",
                        "berat_min" => 51,
                        "berat_max" => 55,
                    ],
                    [
                        "lable" => "Kelas E",
                        "kategori_usia_id" => "1",
                        "berat_min" => 55,
                        "berat_max" => 59,
                    ],
                    [
                        "lable" => "Kelas F",
                        "kategori_usia_id" => "1",
                        "berat_min" => 59,
                        "berat_max" => 63,
                    ],
                    [
                        "lable" => "Kelas G",
                        "kategori_usia_id" => "1",
                        "berat_min" => 63,
                        "berat_max" => 67,
                    ],
                    [
                        "lable" => "Kelas H",
                        "kategori_usia_id" => "1",
                        "berat_min" => 67,
                        "berat_max" => 71,
                    ],
                    [
                        "lable" => "Kelas I",
                        "kategori_usia_id" => "1",
                        "berat_min" => 71,
                        "berat_max" => 75,
                    ],
                    [
                        "lable" => "Kelas J",
                        "kategori_usia_id" => "1",
                        "berat_min" => 75,
                        "berat_max" => 79,
                    ],
                    [
                        "lable" => "Kelas K",
                        "kategori_usia_id" => "1",
                        "berat_min" => 79,
                        "berat_max" => 83,
                    ],
                    [
                        "lable" => "Kelas L",
                        "kategori_usia_id" => "1",
                        "berat_min" => 83,
                        "berat_max" => 87,
                    ],
                    [
                        "lable" => "Kelas Bebas",
                        "kategori_usia_id" => "1",
                        "berat_min" => 87,
                        "berat_max" => 250,
                    ],
                ]
            ],
            [
                "label" => "Dewasa",
                "usia_min" => 15,
                "usia_max" => 30,
                "tingkat_pendidikan" => "Dewasa",
                "berat_tanding" =>[
                    [
                        "lable"=>"Under Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>0,
                        "berat_max"=>45,
                    ],
                    [
                        "lable"=>"Kelas A",
                        "kategori_usia_id"=>"1",
                        "berat_min"=>45,
                        "berat_max"=>50,
                    ],
                    [
                        "lable" => "Kelas B",
                        "kategori_usia_id" => "1",
                        "berat_min" => 50,
                        "berat_max" => 55,
                    ],
                    [
                        "lable" => "Kelas C",
                        "kategori_usia_id" => "1",
                        "berat_min" => 55,
                        "berat_max" => 60,
                    ],
                    [
                        "lable" => "Kelas D",
                        "kategori_usia_id" => "1",
                        "berat_min" => 60,
                        "berat_max" => 65,
                    ],
                    [
                        "lable" => "Kelas E",
                        "kategori_usia_id" => "1",
                        "berat_min" => 65,
                        "berat_max" => 70,
                    ],
                    [
                        "lable" => "Kelas F",
                        "kategori_usia_id" => "1",
                        "berat_min" => 70,
                        "berat_max" => 75,
                    ],
                    [
                        "lable" => "Kelas G",
                        "kategori_usia_id" => "1",
                        "berat_min" => 75,
                        "berat_max" => 80,
                    ],
                    [
                        "lable" => "Kelas H",
                        "kategori_usia_id" => "1",
                        "berat_min" => 80,
                        "berat_max" => 85,
                    ],
                    [
                        "lable" => "Kelas I",
                        "kategori_usia_id" => "1",
                        "berat_min" => 85,
                        "berat_max" => 90,
                    ],
                    [
                        "lable" => "Kelas J",
                        "kategori_usia_id" => "1",
                        "berat_min" => 90,
                        "berat_max" => 95,
                    ],
                     [
                        "lable" => "Kelas Bebas",
                        "kategori_usia_id" => "1",
                        "berat_min" => 95,
                        "berat_max" => 300,
                    ],
                ]
            ]
        ];
        foreach ($kategori_usia as $item) {
            $ins = KategoriUsia::create([
                "label" => $item["label"],
                "usia_min" => $item["usia_min"],
                "usia_max" => $item["usia_max"],
                "tingkat_pendidikan" => $item["tingkat_pendidikan"],
            ]);
            if ($ins) {
                foreach ($item["berat_tanding"] as $berat) {
                    BeratTanding::create([
                        "label" => $berat["lable"],
                        "kategori_usia_id" => $ins->id,
                        "berat_min" => $berat["berat_min"],
                        "berat_max" => $berat["berat_max"],
                    ]);
                }
            }
        }

        $kategori_tanding = [
            [
                "label" => "Tanding",
                "kategori_berat" => true,
            ],
            [
                "label" => "Tunggal",
                "kategori_berat" => false,
            ],
            [
                "label" => "Ganda",
                "kategori_berat" => false,
            ],
            [
                "label" => "Regu",
                "kategori_berat" => false,
            ],
            [
                "label" => "Solo Kreatif",
                "kategori_berat" => false,
            ],
        ];
        foreach ($kategori_tanding as $item) {
            KategoriTanding::create($item);
        }
    }
}
