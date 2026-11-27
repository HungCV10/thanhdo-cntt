<?php

namespace App\Filament\Resources\ConsultationRequests\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ConsultationRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Nội dung Thư liên hệ & Góp ý')
                    ->description('Thông tin người gửi liên hệ, hợp tác doanh nghiệp hoặc câu hỏi gửi về Văn phòng Khoa CNTT')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('full_name')
                            ->label('Họ và tên người liên hệ')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Số điện thoại')
                            ->required()
                            ->maxLength(20),
                        TextInput::make('email')
                            ->label('Địa chỉ Email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('topic')
                            ->label('Chủ đề liên hệ')
                            ->maxLength(255),
                        Textarea::make('message')
                            ->label('Nội dung chi tiết')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Trạng thái Xử lý của Văn phòng Khoa')
                    ->description('Cập nhật tiến độ phản hồi và ghi chú nội bộ')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')
                            ->label('Trạng thái xử lý')
                            ->options([
                                'new' => 'Mới tiếp nhận (Chưa xử lý)',
                                'contacted' => 'Đang xử lý / Đã phản hồi',
                                'completed' => 'Đã hoàn tất',
                                'cancelled' => 'Hủy / Spam',
                            ])
                            ->default('new')
                            ->required(),
                        Textarea::make('admin_note')
                            ->label('Ghi chú nội bộ của Cán bộ phụ trách')
                            ->rows(4),
                    ]),
            ]);
    }
}
