<?php

namespace App\Filament\Resources\ModulMgts;

use App\Filament\Resources\ModulMgts\Pages\CreateModulMgt;
use App\Filament\Resources\ModulMgts\Pages\EditModulMgt;
use App\Filament\Resources\ModulMgts\Pages\ListModulMgts;
use App\Filament\Resources\ModulMgts\Schemas\ModulMgtForm;
use App\Filament\Resources\ModulMgts\Tables\ModulMgtsTable;
use App\Models\modul_mgt;
use App\Models\ModulMgt;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ModulMgtResource extends Resource
{
    protected static ?string $model = modul_mgt::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'modul_mgt';

    public static function form(Schema $schema): Schema
    {
        return ModulMgtForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ModulMgtsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListModulMgts::route('/'),
            'create' => CreateModulMgt::route('/create'),
            'edit' => EditModulMgt::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
