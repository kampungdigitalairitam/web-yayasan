<?php

namespace App\Filament\Resources\Donasis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DonasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_donatur')
                    ->required(),
                TextInput::make('hp')
                    ->required(),
                Textarea::make('alamat')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('pekerjaan')
                    ->required(),
                TextInput::make('jenis_donasi')
                    ->required(),
                TextInput::make('paket_waktu')
                    ->required(),
                TextInput::make('bukti_tf')
                    ->required(),
            ]);
    }
}
