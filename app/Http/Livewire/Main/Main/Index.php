<?php

namespace App\Http\Livewire\Main\Main;

use App\Guest;
use App\Table;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $search;

    public function render()
    {
        return view('livewire.main.main.index',
        [
            'tables' => Table::has('tamu')
            ->search(trim($this->search))
            ->orderBy('id','desc')
            ->paginate($this->perPage),
        ])
        ->extends('layouts.app')
        ->section('content');
    }
}
