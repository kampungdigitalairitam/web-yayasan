<?php

namespace App\Filament\Resources\Penguruses\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SelectColumn;

class PengurusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_pengurus')
                    ->label('Nama Lengkap')
                    ->required(),
                TextInput::make('email_pengurus')
                    ->label('Email')
                    ->default('contoh@gmail.com')
                    ->email(),
                TextInput::make('hp_pengurus')
                    ->default('-')
                    ->label('No HP'),
                Select::make('jabatan_pengurus')
                    ->label('Jabatan')
                    ->options([
                        "pembina" => "Pembina",
                        "pengawas" => "Pengawas",
                        "ketua" => "Ketua",
                        "sekretaris" => "Sekretaris",
                        "bendahara" => "Bendahara"
                    ])
                    ->required(),
                FileUpload::make('foto_pengurus')
                    ->label('Foto Pengurus')
                    ->directory('Foto Pengurus')
                    ->image()
                    ->imageEditor()
                    ->circleCropper()
                    ->required(),
                Toggle::make('is_show')
                    ->required(),
            ]);
    }
}
