<?php

namespace App\Filament\Resources\Laporans\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LaporanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul_laporan')
                    ->label('Judul Laporan')
                    ->required(),
                Textarea::make('ket_laporan')
                    ->label('Keterangan')
                    ->required(),
                FileUpload::make('file')
                    ->label('File Pdf')
                    ->acceptedFileTypes(['application/pdf'])
                    ->preserveFilenames()
                    ->directory('laporan')
                    ->required(),
            ]);
    }
}
