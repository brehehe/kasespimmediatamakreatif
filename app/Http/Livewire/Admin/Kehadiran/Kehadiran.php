<?php

namespace App\Http\Livewire\Admin\Kehadiran;

use App\Guest;
use App\Table;
use Livewire\Component;
use Livewire\WithPagination;

class Kehadiran extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $perPage = 10, $search, $detail, $detail_data;

    public function render()
    {
        return view('livewire.admin.kehadiran.kehadiran',
        [
            'guests' => Guest::search(trim($this->search))
            ->orderBy('table_id','asc')
            ->paginate($this->perPage),
        ])
        ->extends('layouts.admin')
        ->section('content');
    }

    public function belumhadir($id)
    {
        Guest::find($id)->update([
            'hadir' => null,
        ]);

        session()->flash('message', 'Telah Dihapus.');
        session()->flash('color','danger');
    }

    public function hadir($id)
    {
        Guest::find($id)->update([
            'hadir' => 'terbaca',
        ]);
    }
}
