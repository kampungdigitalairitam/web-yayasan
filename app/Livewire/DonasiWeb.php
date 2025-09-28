<?php

namespace App\Livewire;

use App\Models\Donasi;
use Livewire\Component;


use Livewire\Features\SupportFileUploads\WithFileUploads;

class DonasiWeb extends Component
{
    use WithFileUploads;

    public $nama_donatur = '';
    public $hp = '';
    public $pekerjaan = '';
    public $alamat = '';
    public $jenis_donasi = '';
    public $bukti_tf;

    // protected $listeners = ["delete"];

    public function save(){
            $path = $this->bukti_tf->store('bukti_transfer');
            Donasi::create([
                'nama_donatur' => $this->nama_donatur,
                'hp' => $this->hp,
                'alamat' => $this->alamat,
                'pekerjaan' => $this->pekerjaan,
                'paket_waktu' => "-",
                'jenis_donasi' => $this->jenis_donasi,
                'bukti_tf' => $path,
            ]);
            $this->reset();
             session()->flash('success', 'Terimakasih Sudah Melakukan Donasi.');
            // tampilkan alert (misalnya dengan browser event)
        //    $this->dispatch('alert', message: 'Terimakasih Sudah Melakukan Donasi');
            // sleep(3)
            wire:redirect('/donasi');
    }


    public function render()
    {
        return view('livewire.donasi-web');
    }
}
