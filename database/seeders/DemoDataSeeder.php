<?php

namespace Database\Seeders;

use App\Services\ThanhDoOfficialDataSync;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Seed dữ liệu chuẩn Khoa CNTT – Trường Đại học Thành Đô.
     */
    public function run(): void
    {
        ThanhDoOfficialDataSync::syncAll(demo: true);
    }
}
