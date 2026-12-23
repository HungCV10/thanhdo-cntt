<x-filament-widgets::widget>
    <div class="tdu-cms-workdesk">
        <div class="tdu-cms-workdesk-heading">
            <div>
                <p class="tdu-cms-workdesk-kicker">Khoa Công nghệ thông tin · Đại học Thành Đô</p>
                <h2>Xin chào, {{ auth()->user()?->name ?? 'Quản trị viên' }}</h2>
                <p class="tdu-cms-workdesk-date">Bàn làm việc ngày {{ now()->format('d/m/Y') }}</p>
            </div>
            <div class="tdu-cms-workdesk-main-actions">
                <x-filament::button tag="a" icon="heroicon-o-arrow-up-tray"
                    :href="\App\Filament\Resources\Posts\PostResource::getUrl('index', ['action' => 'importLecturerArticles'])">
                    Import bài Word
                </x-filament::button>
                <x-filament::button tag="a" color="gray" icon="heroicon-o-plus"
                    :href="\App\Filament\Resources\Posts\PostResource::getUrl('create')">
                    Soạn bài mới
                </x-filament::button>
                <x-filament::button tag="a" color="gray" icon="heroicon-o-arrow-top-right-on-square"
                    :href="route('home')" target="_blank" rel="noopener">
                    Xem website
                </x-filament::button>
            </div>
        </div>
        <div class="tdu-cms-workdesk-links">
            <a href="{{ \App\Filament\Resources\Posts\PostResource::getUrl('index', ['tab' => 'draft']) }}">
                <x-filament::icon icon="heroicon-o-document-text" class="tdu-cms-workdesk-icon" />
                Bản nháp
            </a>
            <a href="{{ \App\Filament\Resources\Events\EventResource::getUrl('create') }}">
                <x-filament::icon icon="heroicon-o-calendar-days" class="tdu-cms-workdesk-icon" />
                Thêm sự kiện
            </a>
            <a href="{{ \App\Filament\Resources\StudentProjects\StudentProjectResource::getUrl('create') }}">
                <x-filament::icon icon="heroicon-o-academic-cap" class="tdu-cms-workdesk-icon" />
                Thêm đồ án
            </a>
            <a href="{{ \App\Filament\Resources\ResearchProjects\ResearchProjectResource::getUrl('create') }}">
                <x-filament::icon icon="heroicon-o-book-open" class="tdu-cms-workdesk-icon" />
                Thêm nghiên cứu
            </a>
            <a href="{{ \App\Filament\Resources\ConsultationRequests\ConsultationRequestResource::getUrl('index') }}">
                <x-filament::icon icon="heroicon-o-envelope" class="tdu-cms-workdesk-icon" />
                Hộp thư liên hệ
            </a>
        </div>
    </div>
</x-filament-widgets::widget>
