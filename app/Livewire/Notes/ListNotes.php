<?php

namespace App\Livewire\Notes;

use Livewire\Component;
use App\Models\Notes;

class ListNotes extends Component
{
    public $notes;

    public function mount()
    {
        $this->notes = Notes::orderBy('created_at', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.notes.list-notes', [
            'notes' => $this->notes
        ]);
    }
}
