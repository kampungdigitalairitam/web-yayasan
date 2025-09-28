<?php

namespace App\Filament\Resources\Penguruses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PengurusesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 ImageColumn::make('foto_pengurus')
                    ->label('Foto')
                    ->searchable(),
                TextColumn::make('nama_pengurus')
                    ->label('Nama Pengurus')
                    ->searchable(),
                TextColumn::make('email_pengurus')
                    ->label('Email Pengurus')
                    ->searchable(),
                TextColumn::make('hp_pengurus')
                    ->label('No Hp')
                    ->searchable(),
                TextColumn::make('jabatan_pengurus')
                    ->label('Jabatan')
                    ->searchable(),
                IconColumn::make('is_show')
                    ->label('Ditampilkan/Tidak')
                    ->boolean(),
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
