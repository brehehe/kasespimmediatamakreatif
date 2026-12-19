<?php

namespace App\Http\Livewire\Admin\Admin;

use App\Guest;
use App\Table;
use Livewire\Component;

class Admin extends Component
{
    public function render()
    {
        return view('livewire.admin.admin.admin',
        [
            'tables' => Table::get(),
            'guests' => Guest::get(),
        ])
        ->extends('layouts.admin')
        ->section('content');
    }
}
