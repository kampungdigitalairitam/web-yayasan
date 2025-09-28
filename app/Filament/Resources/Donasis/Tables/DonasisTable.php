<?php

namespace App\Filament\Resources\Donasis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DonasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_donatur')
                    ->label('Nama Donatur')
                    ->searchable(),
                TextColumn::make('hp')
                    ->label('No Hp')
                    ->searchable(),
                TextColumn::make('pekerjaan')
                    ->label('Pekerjaan')
                    ->searchable(),
                TextColumn::make('jenis_donasi')
                     ->label('Jenis Donasi')
                    ->searchable(),
                // TextColumn::make('paket_waktu')
                //     ->label('Paket Waktu')
                //     ->searchable(),
                ImageColumn::make('bukti_tf')
                    ->label('Bukti Transfer')
                    ->searchable()
                    ->square() // optional, biar kotak
                    ->size(60) // ukuran thumbnail
                    ->url(fn ($record) => asset('storage/' . $record->bukti_tf), true), // link ke gambar asli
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
                // EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }
}
