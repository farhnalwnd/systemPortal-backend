<?php

namespace App\Filament\Resources\MenuMgts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MenuMgtsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('menu_name')->label('Menu Management')->searchable()->sortable(),
                TextColumn::make('modul_mgt.modul_name')->label('Module')->searchable()->sortable(),
                TextColumn::make('content_mgt.content_name')->label('Content')->searchable()->sortable(),
                TextColumn::make('display_order')->label('Display Order')->sortable(),
                TextColumn::make('menu_level')->label('Menu Level')->sortable(),
                TextColumn::make('is_active')->label('Is Active')->boolean()->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
