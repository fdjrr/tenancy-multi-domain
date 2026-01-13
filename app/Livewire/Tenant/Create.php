<?php

namespace App\Livewire\Tenant;

use App\Tenant;
use Illuminate\Support\Str;
use Livewire\Component;

class Create extends Component
{
    public Tenant $tenant;

    public $tenant_id;

    public $tenant_name;

    public $tenant_domain;

    public function mount()
    {
        $this->tenant = new Tenant;
    }

    public function save()
    {
        $this->validate([
            'tenant_id' => 'required',
            'tenant_name' => 'required',
            'tenant_domain' => 'required',
        ]);

        $tenant = Tenant::create([
            'id' => Str::lower($this->tenant_id),
            'name' => $this->tenant_name
        ]);

        $tenant->domains()->create([
            'domain' => Str::lower($this->tenant_domain),
        ]);

        return redirect()->route('tenant.edit', $tenant);
    }

    public function render()
    {
        return view('livewire.tenant.form');
    }
}
