<div class="bg-neutral-primary-soft block w-full p-6 border border-default rounded-base shadow-xs">
    <form wire:submit.prevent="save">
        <div class="mb-5">
            <label for="tenant_id" class="block mb-2.5 text-sm font-medium text-heading">ID Tenant</label>
            <input type="text" id="tenant_id" wire:model="tenant_id"
                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                placeholder="cpu" />
            @error('id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>
        <div class="mb-5">
            <label for="tenant_name" class="block mb-2.5 text-sm font-medium text-heading">Tenant Name</label>
            <input type="text" id="tenant_name" wire:model="tenant_name"
                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                placeholder="Capella Patria Utama" />
            @error('tenant_name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>
        @if ($tenant->id)
            <div class="mb-5">
                <label for="tenant_domains" class="block mb-2.5 text-sm font-medium text-heading">Tenant Domains</label>
                <ul class="w-48 text-sm font-medium text-heading bg-neutral-primary-soft border border-default rounded-base">
                    @forelse ($tenant->domains as $domain)
                        <li class="w-full px-4 py-2 border-b border-default rounded-t-lg">{{ $domain->domain }}</li>
                    @empty
                    @endforelse
                </ul>
            </div>
        @else
        <div class="mb-5">
            <label for="tenant_domain" class="block mb-2.5 text-sm font-medium text-heading">Domain</label>
            <input type="text" id="tenant_domain" wire:model="tenant_domain"
            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
            placeholder="cpu.tenancy.test" />
            @error('tenant_domain') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
        </div>
        @endif
        <button type="submit"
            class="bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Submit</button>
    </form>

</div>