<?php

namespace App\Filament\Resources\AdminAuditEntries;

use App\Filament\Resources\AdminAuditEntries\Pages\ListAdminAuditEntries;
use App\Models\AdminAuditEntry;
use App\Services\AdminAudit;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AdminAuditEntryResource extends Resource
{
    protected static ?string $model = AdminAuditEntry::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|UnitEnum|null $navigationGroup = 'Hệ thống';

    protected static ?string $navigationLabel = 'Nhật ký quản trị';

    protected static ?string $modelLabel = 'Nhật ký quản trị';

    protected static ?string $pluralModelLabel = 'Nhật ký quản trị';

    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->paginated([10, 20, 50])
            ->defaultPaginationPageOption(20)
            ->columns([
                TextColumn::make('created_at')->label('Thời gian')->dateTime('d/m/Y H:i:s')->sortable(),
                TextColumn::make('actor_name')->label('Người thực hiện')->placeholder('Hệ thống')->searchable(),
                TextColumn::make('action')->label('Thao tác')->badge()
                    ->formatStateUsing(fn (string $state) => AdminAuditEntry::ACTIONS[$state] ?? $state),
                TextColumn::make('subject_type')->label('Đối tượng')
                    ->formatStateUsing(fn (string $state) => AdminAuditEntry::SUBJECTS[$state] ?? $state),
                TextColumn::make('subject_label')->label('Bản ghi')->searchable()->wrap()
                    ->description(fn (AdminAuditEntry $record) => '#'.$record->subject_id),
                TextColumn::make('changed_fields')->label('Thông tin thay đổi')->wrap()->placeholder('—')
                    ->state(function (AdminAuditEntry $record): string {
                        $fields = array_map([AdminAudit::class, 'fieldLabel'], $record->details['fields'] ?? []);
                        if ($revision = $record->details['restored_from_id'] ?? null) {
                            $fields[] = 'Khôi phục từ phiên bản #'.$revision;
                        }

                        return implode(', ', $fields);
                    }),
            ])
            ->filters([
                SelectFilter::make('action')->label('Thao tác')->options(AdminAuditEntry::ACTIONS)->searchable(),
                SelectFilter::make('subject_type')->label('Đối tượng')->options(AdminAuditEntry::SUBJECTS),
                SelectFilter::make('actor_id')->label('Người thực hiện')->relationship('actor', 'name')->searchable(),
                Filter::make('date')->label('Thời gian')
                    ->schema([
                        DatePicker::make('from')->label('Từ ngày'),
                        DatePicker::make('until')->label('Đến ngày'),
                    ])->query(fn (Builder $query, array $data): Builder => $query
                    ->when($data['from'] ?? null, fn (Builder $query, $date) => $query->whereDate('created_at', '>=', $date))
                    ->when($data['until'] ?? null, fn (Builder $query, $date) => $query->whereDate('created_at', '<=', $date))),
            ])
            ->emptyStateHeading('Chưa có thao tác được ghi nhận');
    }

    public static function getPages(): array
    {
        return ['index' => ListAdminAuditEntries::route('/')];
    }
}
