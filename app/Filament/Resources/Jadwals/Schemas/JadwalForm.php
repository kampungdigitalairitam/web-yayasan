<?php

namespace App\Filament\Resources\Jadwals\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class JadwalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kegiatan')
                    ->placeholder('Masukan Nama Kegiatan...')
                    ->required(),
                TextInput::make('pelaksanaan')
                    ->placeholder('Masukan Waktu Pelaksanaan... Exam: Hari Kamis-Sabtu')
                    ->required(),
                TimePicker::make('jam')
                    ->required(),
                Textarea::make('ket')
                    ->placeholder('Masukan Ket Kegiatan...')
                    ->required(),
            ]);
    }
}
