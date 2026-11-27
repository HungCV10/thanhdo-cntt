@if ($paginator->total() > 0)
    <nav role="navigation" aria-label="Phân trang danh sách" class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white px-5 py-3.5 rounded border border-slate-200 shadow-sm">
        {{-- Thông tin số lượng bản ghi đang hiển thị --}}
        <div class="text-xs sm:text-sm text-slate-600">
            Hiển thị từ
            <span class="font-bold text-[#003876]">{{ $paginator->firstItem() ?? 1 }}</span>
            đến
            <span class="font-bold text-[#003876]">{{ $paginator->lastItem() ?? $paginator->count() }}</span>
            trong tổng số
            <span class="font-bold text-[#f37021]">{{ $paginator->total() }}</span>
            mục
            <span class="text-slate-400 ml-1">(Trang {{ $paginator->currentPage() }}/{{ max(1, $paginator->lastPage()) }})</span>
        </div>

        {{-- Các nút chuyển trang --}}
        <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
            {{-- Nút Trang trước --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 rounded cursor-not-allowed select-none">
                    <i class="fa-solid fa-angle-left text-[10px]"></i> Trước
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-[#003876] bg-white border border-slate-300 rounded hover:border-[#f37021] hover:text-[#f37021] transition-colors">
                    <i class="fa-solid fa-angle-left text-[10px]"></i> Trước
                </a>
            @endif

            {{-- Danh sách số trang --}}
            @if (isset($elements) && is_array($elements))
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="px-2.5 py-1.5 text-xs font-semibold text-slate-400 select-none">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex items-center justify-center min-w-[2rem] px-3 py-1.5 text-xs font-bold text-white bg-[#003876] border border-[#003876] rounded shadow-sm">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Đến trang {{ $page }}" class="inline-flex items-center justify-center min-w-[2rem] px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded hover:border-[#f37021] hover:text-[#f37021] transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @else
                <span aria-current="page" class="inline-flex items-center justify-center min-w-[2rem] px-3 py-1.5 text-xs font-bold text-white bg-[#003876] border border-[#003876] rounded shadow-sm">
                    {{ $paginator->currentPage() }}
                </span>
            @endif

            {{-- Nút Trang tiếp theo --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-[#003876] bg-white border border-slate-300 rounded hover:border-[#f37021] hover:text-[#f37021] transition-colors">
                    Sau <i class="fa-solid fa-angle-right text-[10px]"></i>
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-slate-400 bg-slate-50 border border-slate-200 rounded cursor-not-allowed select-none">
                    Sau <i class="fa-solid fa-angle-right text-[10px]"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
