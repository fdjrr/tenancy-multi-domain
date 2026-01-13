<?php

namespace App\Livewire\Tenant;

use App\Tenant;
use Livewire\Component;

class Edit extends Component
{
    public Tenant $tenant;

    public $tenant_id;

    public $tenant_name;

    public function mount(Tenant $tenant)
    {
        $this->tenant = $tenant;
        $this->fill([
            'tenant_id' => $tenant->id,
            'tenant_name' => $tenant->name,
        ]);
    }

    public function save()
    {
        $this->validate([
            'tenant_name' => 'required',
        ]);

        $this->tenant->update([
            'name' => $this->tenant_name
        ]);

        return redirect()->route('tenant.edit', $this->tenant);
    }

    public function render()
    {
        return view('livewire.tenant.form');
    }
}
