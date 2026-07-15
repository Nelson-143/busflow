{{-- This file is used for menu items by any Backpack v6 theme --}}
<x-backpack::menu-item title="Dashboard" icon="la la-home" :link="backpack_url('dashboard')" />
<x-backpack::menu-item title="Tenants" icon="la la-building" :link="backpack_url('tenants')" />
<x-backpack::menu-item title="Users" icon="la la-users" :link="backpack_url('custom-users')" />
<x-backpack::menu-item title="Leads" icon="la la-address-book" :link="backpack_url('website-leads')" />
<x-backpack::menu-item title="Plans" icon="la la-tags" :link="backpack_url('plans')" />
<x-backpack::menu-item title="Subscriptions" icon="la la-credit-card" :link="backpack_url('subscription-payments')" />
<x-backpack::menu-dropdown title="System Health" icon="la la-server">
    <x-backpack::menu-dropdown-item title="Overview" icon="la la-heartbeat" :link="backpack_url('system-health')" />
    <x-backpack::menu-dropdown-item title="Redis Monitor" icon="la la-database" :link="backpack_url('system-health/redis')" />
    <x-backpack::menu-dropdown-item title="Queue Monitor" icon="la la-stream" :link="url('/horizon')" />
    <x-backpack::menu-dropdown-item title="Failed Jobs" icon="la la-exclamation-triangle" :link="backpack_url('system-health/failed-jobs')" />
    <x-backpack::menu-dropdown-item title="Cleanup Policies" icon="la la-broom" :link="backpack_url('system-health/cleanup')" />
    <x-backpack::menu-dropdown-item title="DB Index Health" icon="la la-search" :link="backpack_url('system-health/index-health')" />
</x-backpack::menu-dropdown>

<li class="nav-item">
    <form method="POST" action="{{ backpack_url('toggle-maintenance') }}">
        @csrf
        <button type="submit" class="nav-link border-0 bg-transparent">
            <i class="la la-tools"></i>
            @if(file_exists(storage_path('framework/down')))
                <span class="text-success">Activate App</span>
            @else
                <span class="text-danger">Maintenance Mode</span>
            @endif
        </button>
    </form>
</li>
