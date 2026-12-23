<x-filament-panels::page>
    <div style="display:grid;gap:20px">
        <div>
            <h2 style="font-weight:600;font-size:1.125rem;overflow-wrap:anywhere">{{ $post->title }}</h2>
            <p class="text-sm text-gray-600">Chọn phiên bản để đối chiếu. Khôi phục sẽ đưa bài về bản nháp, giữ đường dẫn và lượt xem hiện tại.</p>
        </div>

        <x-filament::section>
            <x-slot name="heading">Các phiên bản</x-slot>
            @if($revisions->isEmpty())
                <p class="text-sm text-gray-600">Chưa có phiên bản. Hệ thống sẽ ghi lại bản gốc khi bài này được chỉnh sửa lần tiếp theo.</p>
            @else
                <div role="group" aria-label="Các phiên bản bài viết" style="display:grid;gap:8px;max-height:252px;overflow-y:auto;padding:2px">
                    @foreach($revisions as $revision)
                        <button type="button" wire:key="revision-{{ $revision->id }}" wire:click="selectRevision({{ $revision->id }})"
                            aria-pressed="{{ $selected?->id === $revision->id ? 'true' : 'false' }}"
                            style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;text-align:left;min-height:44px;padding:12px;border:1px solid {{ $selected?->id === $revision->id ? '#003876' : '#d1d5db' }};border-radius:8px;background:{{ $selected?->id === $revision->id ? '#eff6ff' : '#ffffff' }};color:#0f172a;cursor:pointer">
                            <div>
                                <div style="font-weight:600">{{ $revision->eventLabel() }} · #{{ $revision->id }}</div>
                                <div class="text-sm">{{ $revision->actor_name ?: 'Hệ thống' }} · {{ $revision->created_at->format('d/m/Y H:i:s') }}</div>
                                @if($revision->changed_fields && !in_array($revision->event, ['baseline', 'created', 'imported']))
                                    <div class="text-sm text-gray-600">{{ implode(', ', array_map([\App\Services\AdminAudit::class, 'fieldLabel'], $revision->changed_fields)) }}</div>
                                @endif
                                @if($revision->restored_from_id)
                                    <div class="text-sm">Từ phiên bản #{{ $revision->restored_from_id }}</div>
                                @endif
                            </div>
                            @if($selected?->id === $revision->id)
                                <span style="font-weight:600;color:#003876">Đang xem</span>
                            @endif
                        </button>
                    @endforeach
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;margin-top:12px">
                    <span class="text-sm">{{ $revisions->currentPage() }}/{{ $revisions->lastPage() }} trang</span>
                    <div style="display:flex;gap:8px">
                        <x-filament::button type="button" color="gray" wire:click="previousPage('historyPage')" :disabled="$revisions->onFirstPage()">Trang trước</x-filament::button>
                        <x-filament::button type="button" color="gray" wire:click="nextPage('historyPage')" :disabled="!$revisions->hasMorePages()">Trang sau</x-filament::button>
                    </div>
                </div>
            @endif
        </x-filament::section>

        <x-filament::section class="tdu-history-compare">
            <x-slot name="heading">So sánh nội dung</x-slot>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:16px">
                <div style="min-width:0">
                    <div style="font-weight:600;margin-bottom:8px">Bài đang lưu · {{ $post->publicationState()->label() }}</div>
                    <iframe title="Nội dung hiện tại" sandbox="" referrerpolicy="no-referrer" srcdoc="{{ $currentDocument }}"
                        style="width:100%;height:620px;border:1px solid #cbd5e1;border-radius:8px;background:#fff"></iframe>
                </div>
                @if($selected)
                    <div style="min-width:0" wire:key="selected-preview-{{ $selected->id }}">
                        <div style="font-weight:600;margin-bottom:8px">Phiên bản #{{ $selected->id }} · {{ $selected->eventLabel() }}</div>
                        <iframe title="Nội dung phiên bản đã chọn" sandbox="" referrerpolicy="no-referrer" srcdoc="{{ $revisionDocument }}"
                            style="width:100%;height:620px;border:1px solid #cbd5e1;border-radius:8px;background:#fff"></iframe>
                    </div>
                @endif
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
