<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Enums\PostPublicationState;
use App\Filament\Resources\Posts\Actions\PostActions;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('Ảnh'),
                TextColumn::make('title')
                    ->label('Tiêu đề')
                    ->searchable(['title', 'slug', 'excerpt'])
                    ->wrap()
                    ->description(fn (Post $record): string => $record->author?->name ?? '')
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Danh mục')
                    ->badge()
                    ->sortable(),
                TextColumn::make('publication_state')
                    ->label('Trạng thái')
                    ->state(fn (Post $record): string => $record->trashed() ? 'Trong thùng rác' : $record->publicationState()->label())
                    ->badge()
                    ->color(fn (Post $record): string => $record->publicationState()->color()),
                IconColumn::make('is_featured')
                    ->label('Nổi bật')
                    ->boolean(),
                TextColumn::make('view_count')
                    ->label('Lượt xem')
                    ->numeric()
                    ->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('published_at')
                    ->label('Ngày đăng')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Chưa đặt')
                    ->sortable(),
                TextColumn::make('updated_at')->label('Cập nhật')->since()->sortable(),
                TextColumn::make('deleted_at')->label('Ngày vào thùng rác')->dateTime('d/m/Y H:i')
                    ->visible(fn ($livewire) => $livewire->activeTab === 'trash')->sortable(),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['category', 'author']))
            ->defaultSort('updated_at', 'desc')
            ->paginated([10, 20, 50])
            ->defaultPaginationPageOption(10)
            ->emptyStateHeading('Không tìm thấy bài viết')
            ->emptyStateDescription('Thử bỏ bộ lọc hoặc tạo bản nháp mới.')
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Danh mục')
                    ->relationship('category', 'name')->searchable(),
                SelectFilter::make('user_id')->label('Tác giả')->relationship('author', 'name')->searchable(),
                TernaryFilter::make('is_featured')->label('Bài nổi bật'),
                Filter::make('publication_date')->label('Ngày đăng')
                    ->schema([
                        DatePicker::make('from')->label('Từ ngày'),
                        DatePicker::make('until')->label('Đến ngày'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $query, $date) => $query->whereDate('published_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $query, $date) => $query->whereDate('published_at', '<=', $date))),
            ])
            ->recordActions([
                PostActions::review(),
                ActionGroup::make([
                    EditAction::make()->label('Chỉnh sửa nội dung'),
                    Action::make('publicView')->label('Xem trên website')->icon('heroicon-o-arrow-top-right-on-square')
                        ->visible(fn (Post $record) => $record->publicationState() === PostPublicationState::Published)
                        ->url(fn (Post $record) => route('posts.show', $record->slug))->openUrlInNewTab(),
                    PostActions::returnToDraft(),
                    PostActions::archive(),
                    PostActions::history(),
                    DeleteAction::make()->label('Đưa vào thùng rác')->databaseTransaction(),
                    RestoreAction::make()->label('Khôi phục bản nháp')->databaseTransaction()
                        ->modalHeading('Khôi phục từ thùng rác')
                        ->modalDescription('Bài sẽ trở về bản nháp cùng nội dung và URL cũ.'),
                    ForceDeleteAction::make()->label('Xóa vĩnh viễn')->databaseTransaction()
                        ->modalHeading('Xóa vĩnh viễn bài viết')
                        ->modalDescription('Bài và lịch sử phiên bản sẽ bị xóa. Không thể khôi phục trong CMS. Nhật ký thao tác vẫn được giữ.'),
                ])->label('Thao tác khác'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    PostActions::bulkArchive()->visible(fn ($livewire) => $livewire->activeTab !== 'trash'),
                    DeleteBulkAction::make()->label('Đưa bài lưu trữ vào thùng rác')
                        ->visible(fn ($livewire) => $livewire->activeTab !== 'trash')
                        ->authorizeIndividualRecords('delete')->databaseTransaction(),
                    RestoreBulkAction::make()->label('Khôi phục về bản nháp')
                        ->visible(fn ($livewire) => $livewire->activeTab === 'trash')
                        ->authorizeIndividualRecords('restore')->databaseTransaction(),
                ]),
            ]);
    }
}
