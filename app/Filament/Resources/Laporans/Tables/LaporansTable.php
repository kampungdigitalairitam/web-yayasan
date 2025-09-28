<?php

namespace App\Filament\Resources\Laporans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LaporansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul_laporan')
                    ->label('Judul Laporan')
                    ->searchable(),
                TextColumn::make('ket_laporan')
                    ->label('Keterangan')
                    ->searchable(),
                TextColumn::make('file')
                    ->label('File PDF')
                    ->url(fn ($record) => asset('storage/' . $record->file), true)
                    ->formatStateUsing(fn () => 'Preview PDF')
                    ->color('success')
                    ->badge(),
                // TextColumn::make('file')
                //     ->label('File PDF')
                //     ->url(fn ($record) => route('storage', ['file' => $record->file]), true)
                //     ->formatStateUsing(fn () => 'Preview PDF')
                //     ->color('success')
                //     ->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
