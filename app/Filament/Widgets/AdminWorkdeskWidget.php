<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class AdminWorkdeskWidget extends Widget
{
    protected static ?int $sort = 1;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.cms-workdesk';
}
