<?php

namespace App\Filament\Resources\Galeris\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GaleriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('ctg_galeri')
                    ->options([
                        'kegiatan santri' => 'Kegiatan Santri',
                        'kajian' => 'Kajian',
                        'prestasi' => 'Prestasi',
                        'santunan' => 'Santunan',
                        'acara khusus' => 'Acara Khusus'
                    ])
                    ->label('Categori Galeri')
                    ->required(),
                FileUpload::make('pict_galeri')
                    ->multiple()
                    ->directory('img_galeri')
                    ->label('Gambar')
                    ->required(),
            ]);
    }
}
