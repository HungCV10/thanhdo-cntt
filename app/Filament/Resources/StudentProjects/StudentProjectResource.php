<?php

namespace App\Filament\Resources\StudentProjects;

use App\Filament\Resources\StudentProjects\Pages\CreateStudentProject;
use App\Filament\Resources\StudentProjects\Pages\EditStudentProject;
use App\Filament\Resources\StudentProjects\Pages\ListStudentProjects;
use App\Filament\Resources\StudentProjects\Schemas\StudentProjectForm;
use App\Filament\Resources\StudentProjects\Tables\StudentProjectsTable;
use App\Models\StudentProject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StudentProjectResource extends Resource
{
    protected static ?string $model = StudentProject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCodeBracket;

    protected static string|UnitEnum|null $navigationGroup = 'Học thuật & Nghiên cứu';

    protected static ?string $navigationLabel = 'Đồ án Sinh viên';

    protected static ?string $modelLabel = 'Đồ án sinh viên';

    protected static ?string $pluralModelLabel = 'Đồ án Sinh viên (KHDL & HTTT)';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return StudentProjectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentProjectsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudentProjects::route('/'),
            'create' => CreateStudentProject::route('/create'),
            'edit' => EditStudentProject::route('/{record}/edit'),
        ];
    }
}
