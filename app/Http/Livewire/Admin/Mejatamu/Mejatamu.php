<?php

namespace App\Http\Livewire\Admin\Mejatamu;

use App\Guest;
use App\Table;
use Livewire\Component;
use Livewire\WithPagination;

class Mejatamu extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $perPage = 10, $search;

    public function render()
    {
        return view('livewire.admin.mejatamu.mejatamu',
        [
            'guests' => Guest::search(trim($this->search))
            ->orderBy('table_id','asc')
            ->paginate($this->perPage),
        ])
        ->extends('layouts.admin')
        ->section('content');
    }

    public function hadir($id)
    {
        Table::find($id)->update([
            'datang' => 'sudah',
        ]);
    }

    public function tamuhadir($id)
    {
        Guest::find($id)->update([
            'hadir' => 'hadir',
        ]);
    }

    public function tamubelumhadir($id)
    {
        Guest::find($id)->update([
            'hadir' => null,
        ]);
    }
}
