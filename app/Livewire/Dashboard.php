<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\Car;
use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Dashboard extends Component
{
    public function render()
    {
        $stats = [];

        if (auth()->user()->can('user.view')) {
            $stats['user'] = User::query()->count();
        }

        if (auth()->user()->can('role.view')) {
            $stats['roles'] = Role::query()->count();
        }

        if (auth()->user()->can('car.view')) {
            $stats['cars'] = Car::query()->count();
        }

        if (auth()->user()->can('brand.view')) {
            $stats['brands'] = Brand::query()->count();
        }

        return view('livewire.dashboard', ['stats' => $stats]);
    }
}
