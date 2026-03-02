<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;


#[Title('Landing | E-Magang')]
#[Layout('components.layouts.landing.landing')]
class Landing extends Component
{
    public function render()
    {
        return view('livewire.landing.landing');
    }
}
