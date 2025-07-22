<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TinNhanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tin_nhans')->delete();
        DB::table('tin_nhans')->truncate();
        DB::table('tin_nhans')->insert([
            [
                'id_nguoi_gui'  =>  1,
                'id_nguoi_nhan' =>  2,
                'noi_dung'      =>  'Alo',
            ],
            [
                'id_nguoi_gui'  =>  2,
                'id_nguoi_nhan' =>  1,
                'noi_dung'      =>  'Tao đây',
            ],
            [
                'id_nguoi_gui'  =>  2,
                'id_nguoi_nhan' =>  1,
                'noi_dung'      =>  'Tối có đi date không?',
            ],
            [
                'id_nguoi_gui'  =>  2,
                'id_nguoi_nhan' =>  1,
                'noi_dung'      =>  'Tao định date với bé Chi',
            ],
            [
                'id_nguoi_gui'  =>  1,
                'id_nguoi_nhan' =>  2,
                'noi_dung'      =>  'Bé Chi là bé mô rứa',
            ],
            [
                'id_nguoi_gui'  =>  1,
                'id_nguoi_nhan' =>  3,
                'noi_dung'      =>  'Alo em yêu ơi',
            ],

        ]);
    }
}
