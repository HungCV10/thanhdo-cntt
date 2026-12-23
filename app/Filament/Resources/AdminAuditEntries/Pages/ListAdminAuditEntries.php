<?php

namespace App\Filament\Resources\AdminAuditEntries\Pages;

use App\Filament\Resources\AdminAuditEntries\AdminAuditEntryResource;
use Filament\Resources\Pages\ListRecords;

class ListAdminAuditEntries extends ListRecords
{
    protected static string $resource = AdminAuditEntryResource::class;

    protected static ?string $title = 'Nhật ký quản trị';

    public function getSubheading(): ?string
    {
        return 'Theo dõi thao tác quản trị, thay đổi nội dung và tài khoản. Nhật ký chỉ đọc.';
    }
}
