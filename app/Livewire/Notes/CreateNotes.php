<?php

namespace App\Livewire\Notes;

use App\Models\Notes;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateNotes extends Component
{
    public $title;
    public $desc;
    public function save() {
        $this->validate([
            'title'=> 'required',
            'desc'=> 'required'
        ], [
            'title.required' => 'Title Harus Di Isi!',
            'desc.required' => 'Deskripsi Harus Di Isi!',
        ]);

        Notes::create([
            'title' => $this->title,
            'desc' => $this->desc,
            'user_id' => Auth::user()->id
        ]);

        session()->flash('succes', 'Sukses Tambah Note');
        $this->reset();
        return redirect()->route('notes.index');
    }
    
    public function render()
    {
        return view('livewire.notes.create-notes');
    }
}
