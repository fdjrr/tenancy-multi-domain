<?php

namespace App\Livewire\Tenant;

use App\Tenant;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $tenants = Tenant::all();

        return view('livewire.tenant.index', [
            'tenants' => $tenants
        ]);
    }
}
