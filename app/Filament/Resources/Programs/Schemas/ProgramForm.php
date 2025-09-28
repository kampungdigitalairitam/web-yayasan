<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_program')
                    ->label('Nama Program')
                    ->required(),
                Textarea::make('desk_program')
                    ->label('Deskripsi Program')
                    ->default('-'),
                FileUpload::make('pict_program')
                    ->label('Gambar')
                    ->directory('img_program')
                    ->required(),
            ]);
    }
}
