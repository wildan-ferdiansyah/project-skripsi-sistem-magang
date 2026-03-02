<?php

namespace App\Livewire;

use App\Models\Unit;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard Admin | E-Magang')]
#[Layout('components.layouts.sidebar-admin.admin-layout')]
class AdminDashboard extends Component
{
    public function render()
    {
        $totalPetugas = User::whereIn('role', ['sekretariat', 'pembimbing', 'lurah'])
                            ->where('is_active', true)
                            ->count();
        
        $totalUnit = Unit::all()->count();
        return view('livewire.admin.admin-dashboard', compact('totalPetugas', 'totalUnit'));
    }
}
