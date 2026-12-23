@if($entries)
    <div class="space-y-2">
        <div class="font-semibold">Kết quả nhập tài liệu gần nhất</div>
        <div class="text-sm text-gray-500 dark:text-gray-400">Mở từng bản nháp để kiểm tra và xác nhận đăng.</div>
        <div style="display:grid;gap:8px">
            @foreach($entries as $entry)
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:12px;border:1px solid #94a3b8;border-radius:8px">
                    <div style="min-width:0;flex:1;overflow-wrap:anywhere">
                        <div class="font-medium">{{ $entry['filename'] }}</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            @if($entry['status'] === 'duplicate')
                                {{ $entry['post']?->trashed() ? 'Trùng tài liệu · Bài đang trong thùng rác' : 'Trùng tài liệu · Dùng bài hiện có' }}
                            @elseif($entry['status'] === 'error')
                                Lỗi nhập tài liệu
                            @else
                                {{ $entry['post'] ? $entry['post']->publicationState()->label() : 'Bài không còn tồn tại' }}
                            @endif
                        </div>
                        @foreach($entry['messages'] as $message)
                            <p class="text-sm">{{ $message }}</p>
                        @endforeach
                    </div>
                    @if($entry['post'])
                        @if($entry['post']->trashed())
                            <x-filament::button tag="a" color="gray" size="sm"
                                :href="\App\Filament\Resources\Posts\PostResource::getUrl('index', ['tab' => 'trash', 'search' => $entry['post']->slug])">
                                Mở thùng rác
                            </x-filament::button>
                        @elseif($entry['current'])
                            <span class="text-sm font-semibold" aria-current="page">Đang xem</span>
                        @else
                            <x-filament::button tag="a" color="gray" size="sm"
                                :href="\App\Filament\Resources\Posts\PostResource::getUrl('review', ['record' => $entry['post']])">
                                Kiểm tra bài
                            </x-filament::button>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif
