<?php

namespace App\Console\Commands;

use App\Models\SiteSetting;
use App\Services\ThanhDoOfficialDataSync;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class SyncThanhDoOfficialData extends Command
{
    /**
     * Tên lệnh và tham số Artisan.
     */
    protected $signature = 'tdu:sync-official {--force : Bỏ qua kiểm tra phiên bản và đồng bộ lại toàn bộ dữ liệu chuẩn}';

    /**
     * Mô tả lệnh Artisan.
     */
    protected $description = 'Đồng bộ dữ liệu chuẩn Khoa CNTT – Trường Đại học Thành Đô vào cơ sở dữ liệu.';

    public function handle(): int
    {
        if (! Schema::hasTable('site_settings') || ! Schema::hasTable('posts')) {
            $this->error('Cơ sở dữ liệu chưa được migrate. Hãy chạy `php artisan migrate` trước.');

            return self::FAILURE;
        }

        $alreadySynced = SiteSetting::where('key', 'data_sync_version')
            ->where('value', ThanhDoOfficialDataSync::SYNC_VERSION)
            ->exists();

        if ($alreadySynced && ! $this->option('force')) {
            $this->info('Dữ liệu đã ở phiên bản mới nhất (' . ThanhDoOfficialDataSync::SYNC_VERSION . '). Dùng --force để đồng bộ lại.');

            return self::SUCCESS;
        }

        $this->info('Đang đồng bộ dữ liệu chuẩn Khoa CNTT – Đại học Thành Đô...');
        ThanhDoOfficialDataSync::syncAll();
        $this->info('Đồng bộ hoàn tất (phiên bản: ' . ThanhDoOfficialDataSync::SYNC_VERSION . ').');

        return self::SUCCESS;
    }
}
