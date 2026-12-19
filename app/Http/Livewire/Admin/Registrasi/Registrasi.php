<?php

namespace App\Http\Livewire\Admin\Registrasi;

use App\Guest;
use App\Table;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use File;

class Registrasi extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $search, $nama, $modal, $detail, $foto, $detail_data, $warna, $teks, $data_id;

    protected $messages = [
        'nama.required' => 'Beri Nama Meja',
        'nama.unique' => 'Ada Meja Dengan Nama Yang Sama',
    ];

    public function render()
    {
        return view('livewire.admin.registrasi.registrasi',
        [
            'tables' => Table::search($this->search)
            ->orderBy('id','asc')
            ->paginate($this->perPage),
            'guests' => Guest::where('table_id',$this->detail)
            ->orderBy('id','desc')
            ->get(),
        ])
        ->extends('layouts.admin')
        ->section('content');
    }

    public function resetInputFields()
    {
        $this->reset(['data_id', 'nama', 'modal','warna','teks']);
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function modal($id)
    {
        if($id == 'tambah') {

            $this->modal = $id;

        } elseif($id == 'tamu') {

            $this->modal = $id;

        } elseif(is_numeric($id)) {
            
            $this->modal = $id;            
            $data = Table::findOrFail($id);
            $this->data_id = $data['id'];
            $this->nama = $data['nama'];
            $this->warna = $data['warna'];
            $this->teks = $data['teks'];
                
        }
    }

    public function detail($id)
    {
        if($id >= 1) {

            $this->detail = $id;
            $this->detail_data = Table::find($id);

        } elseif($id == 0) {

            $this->detail = '';

        }
    }

    // --------------------------------------------- MEJA -------------------------------------------------------

    public function store()
    {
        $this->validate([
            'nama' => 'required|unique:tables',
            'warna' => 'nullable',
            'teks' => 'nullable',
        ]);

        Table::create([
            'nama' => $this->nama,
            'warna' => $this->warna,
            'teks' => $this->teks,
        ]);

        session()->flash('message', 'Meja Telah Ditambahkan.');
        session()->flash('color','success');

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function update()
    {
        $this->validate([
            'nama' => 'required|unique:tables,id',
            'warna' => 'nullable',
            'teks' => 'nullable',
        ]);

        Table::find($this->data_id)->update([
            'nama' => $this->nama,
            'warna' => $this->warna,
            'teks' => $this->teks,
        ]);

        session()->flash('message','Meja Telah Diperbarui.');
        session()->flash('color','warning');

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function delete($id)
    {
        if($id){
            $data = Table::find($id);
            $data->delete();

            session()->flash('message', 'Meja Telah Dihapus.');
            session()->flash('color','danger');  
        }
    }

    // ------------------------------------------------ TAMU --------------------------------------------------------------

    public function store_tamu()
    {
        $this->validate([
            'nama' => 'required',
        ]);

        Guest::create([
            'table_id' => $this->detail,
            'nama' => $this->nama,
        ]);

        session()->flash('message', 'Tamu Telah Ditambahkan.');
        session()->flash('color','success');

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function edit_tamu($id)
    {
        $data = Guest::findOrFail($id);
        $this->data_id = $data['id'];
        $this->nama = $data['nama'];
    }

    public function update_tamu()
    {
        $update = Guest::find($this->data_id);

        if($this->foto){
            File::delete(public_path('storage/'.$update->foto));
            $filepath = $this->foto->store('upload');
            $update->foto = $filepath;
        }

        $update->nama = $this->nama;

        $update->save();

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function delete_tamu($id)
    {
        if($id){
            $data = Guest::find($id);
            $data->delete();

            session()->flash('message', 'Tamu Telah Dihapus.');
            session()->flash('color','danger');  
        }
    }

}
