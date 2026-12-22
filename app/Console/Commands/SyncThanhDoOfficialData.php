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
    protected $signature = 'tdu:sync-official
        {--dry-run : Đếm bản ghi còn thiếu, không ghi dữ liệu hoặc tải ảnh}
        {--force : Bỏ qua kiểm tra phiên bản, vẫn giữ các bản ghi hiện có}';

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

        $preview = (bool) $this->option('dry-run');
        if ($alreadySynced && ! $this->option('force') && ! $preview) {
            $this->info('Dữ liệu đã ở phiên bản mới nhất ('.ThanhDoOfficialDataSync::SYNC_VERSION.'). Dùng --force để đồng bộ lại.');

            return self::SUCCESS;
        }

        try {
            $summary = ThanhDoOfficialDataSync::syncAll(dryRun: $preview);
        } catch (\Throwable $error) {
            report($error);
            $this->error('Đồng bộ thất bại. Kiểm tra admin đang hoạt động, schema và nhật ký ứng dụng.');

            return self::FAILURE;
        }
        $this->info(($preview ? 'Dự kiến thêm' : 'Đã thêm').': '.$summary['created'].'. Giữ nguyên: '.$summary['kept'].'.');

        return self::SUCCESS;
    }
}
