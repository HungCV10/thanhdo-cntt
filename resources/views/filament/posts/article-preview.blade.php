<div style="display:grid;gap:12px" x-data="{
    mode: 'desktop',
    available: 1024,
    observer: null,
    get width() { return this.mode === 'desktop' ? 1024 : 390 },
    get scale() { return Math.min(1, this.available / this.width) },
    init() {
        this.observer = new ResizeObserver(entries => { this.available = entries[0].contentRect.width })
        this.observer.observe(this.$refs.viewport)
    },
    destroy() { this.observer?.disconnect() }
}">
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px">
        <div style="display:grid;gap:4px">
            <div style="font-weight:600;font-size:1rem">Xem trước bài viết</div>
            <div class="text-sm" style="font-weight:500">{{ $publicationState }}</div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kiểm tra bố cục bài trên cả hai kích thước trước khi đăng.</p>
        </div>
        <div role="group" aria-label="Kích thước xem trước" style="display:flex;gap:8px;flex-wrap:wrap">
            <x-filament::button type="button" color="gray" style="min-height:44px" x-on:click="mode = 'desktop'" x-bind:aria-pressed="mode === 'desktop'">
                Desktop · 1024px
            </x-filament::button>
            <x-filament::button type="button" color="gray" style="min-height:44px" x-on:click="mode = 'mobile'" x-bind:aria-pressed="mode === 'mobile'">
                Mobile · 390px
            </x-filament::button>
        </div>
    </div>
    <p class="text-sm text-gray-500 dark:text-gray-400" aria-live="polite" x-text="mode === 'desktop' ? 'Đang xem Desktop' : 'Đang xem Mobile'"></p>
    <div x-ref="viewport" style="width:100%;overflow:hidden;background:#e2e8f0;border:1px solid #cbd5e1;border-radius:12px;padding:0;">
        <div style="position:relative;margin-inline:auto;" x-bind:style="{width: (width * scale) + 'px', height: (820 * scale) + 'px'}">
            <iframe
                wire:key="article-preview-{{ hash('sha256', $document) }}"
                title="Nội dung bài viết xem trước"
                sandbox=""
                referrerpolicy="no-referrer"
                srcdoc="{{ $document }}"
                style="display:block;border:0;max-width:none;background:white;transform-origin:top left;height:820px;"
                x-bind:style="{width: width + 'px', transform: 'scale(' + scale + ')'}"
            ></iframe>
        </div>
    </div>
</div>
