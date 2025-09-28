<?php

namespace App\Livewire;

use App\Models\Program;
use App\Models\Galeri;
use App\Models\Pengurus;
use App\Models\Jadwal;
use App\Models\Laporan;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        return view('livewire.home', [
            "programs" => Program::all(),
            "galeris" => Galeri::all(),
            "jadwals" => Jadwal::all(),
            "laporans" => Laporan::all(),
            "penguruses" => Pengurus::all(),
        ]);
    }
}
