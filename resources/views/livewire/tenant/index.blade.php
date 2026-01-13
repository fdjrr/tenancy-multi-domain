<div>
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">
                        ID Tenant
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Tenant Name
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tenants as $tenant)
                <tr class="bg-neutral-primary border-b border-default">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{ $tenant->id }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $tenant->name }}
                    </td>
                </tr>
                @empty
                <tr class="bg-neutral-primary border-b border-default">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        No Data
                    </th>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>