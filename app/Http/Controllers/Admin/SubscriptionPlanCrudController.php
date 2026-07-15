<?php

namespace App\Http\Controllers\Admin;

use App\Models\SubscriptionPlan;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\View\View;

class SubscriptionPlanCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup(): void
    {
        CRUD::setModel(SubscriptionPlan::class);
        CRUD::setRoute(config('backpack.base.route_prefix').'/subscription-plan');
        CRUD::setEntityNameStrings('subscription plan', 'subscription plans');
    }

    public function index()
    {
        return redirect(backpack_url('plans'));
    }

    public function plainIndex(): View
    {
        $this->ensureCorePlansExist();

        return view('admin.subscription-plans.index', [
            'title' => 'Subscription Plans',
            'plans' => SubscriptionPlan::query()
                ->orderByRaw("FIELD(`key`, 'flow_start', 'flow_scale', 'flow_core', 'flow_custom')")
                ->get(),
        ]);
    }

    protected function setupListOperation(): void
    {
        $this->ensureCorePlansExist();

        CRUD::column('key')->label('Key');
        CRUD::column('name')->label('Plan');
        CRUD::column('monthly_price')->label('Monthly Price')->type('number')->prefix('TZS ');
        CRUD::column('annual_price')->label('Annual Price')->type('number')->prefix('TZS ');
        CRUD::column('user_limit')->label('Users')->type('number');
        CRUD::column('vehicle_limit')->label('Vehicles')->type('number');
        CRUD::column('is_active')->label('Active')->type('boolean');
    }

    protected function setupShowOperation(): void
    {
        $this->setupListOperation();
        CRUD::addColumn(['name' => 'description', 'label' => 'Description']);
        CRUD::addColumn(['name' => 'features', 'label' => 'Features', 'type' => 'json']);
    }

    protected function setupCreateOperation(): void
    {
        CRUD::setValidation([
            'key' => ['required', 'string', 'max:50', 'unique:subscription_plans,key'],
            'name' => ['required', 'string', 'max:255'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'annual_price' => ['required', 'numeric', 'min:0'],
            'user_limit' => ['nullable', 'integer', 'min:1'],
            'vehicle_limit' => ['nullable', 'integer', 'min:1'],
            'features' => ['nullable', 'json'],
        ]);

        $this->setupFields();
    }

    protected function setupUpdateOperation(): void
    {
        CRUD::setValidation([
            'key' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'annual_price' => ['required', 'numeric', 'min:0'],
            'user_limit' => ['nullable', 'integer', 'min:1'],
            'vehicle_limit' => ['nullable', 'integer', 'min:1'],
            'features' => ['nullable', 'json'],
        ]);

        $this->setupFields();
    }

    private function setupFields(): void
    {
        $entry = $this->crud->getCurrentEntry();

        CRUD::field('key')->label('Plan Key')->hint('Use flow_start, flow_scale, flow_core, or flow_custom to match tenant assignment.');
        CRUD::field('name')->label('Plan Name');
        CRUD::field('description')->type('textarea')->label('Description');
        CRUD::field('monthly_price')->type('number')->attributes(['step' => '0.01'])->label('Monthly Price');
        CRUD::field('annual_price')->type('number')->attributes(['step' => '0.01'])->label('Annual Price');
        CRUD::field('user_limit')->type('number')->label('User Limit')->hint('Leave blank for unlimited.');
        CRUD::field('vehicle_limit')->type('number')->label('Vehicle Limit')->hint('Leave blank for unlimited.');
        CRUD::addField([
            'name' => 'features',
            'type' => 'textarea',
            'label' => 'Features JSON',
            'value' => old('features', $entry ? json_encode($entry->features ?? [], JSON_PRETTY_PRINT) : null),
            'hint' => 'Example: ["front_desk", "dispatch", "finance"]',
        ]);
        CRUD::field('is_active')->type('checkbox')->label('Active')->default(true);
    }

    private function ensureCorePlansExist(): void
    {
        foreach ($this->corePlans() as $plan) {
            SubscriptionPlan::firstOrCreate(['key' => $plan['key']], $plan);
        }
    }

    private function corePlans(): array
    {
        return [
            [
                'key' => 'flow_start',
                'name' => 'Flow Start',
                'description' => 'Small fleet operations with core TruckFlow workflows.',
                'monthly_price' => 49000,
                'annual_price' => 490000,
                'user_limit' => 8,
                'vehicle_limit' => 5,
                'features' => ['dashboard', 'front_desk', 'dispatch', 'driver_portal', 'basic_finance'],
                'is_active' => true,
            ],
            [
                'key' => 'flow_scale',
                'name' => 'Flow Scale',
                'description' => 'Growing logistics teams with richer operations and reporting.',
                'monthly_price' => 149000,
                'annual_price' => 1490000,
                'user_limit' => 30,
                'vehicle_limit' => 25,
                'features' => ['dashboard', 'front_desk', 'dispatch', 'driver_portal', 'finance', 'warehouse', 'reports'],
                'is_active' => true,
            ],
            [
                'key' => 'flow_core',
                'name' => 'Flow Core',
                'description' => 'Large fleet and multi-branch operations.',
                'monthly_price' => 399000,
                'annual_price' => 3990000,
                'user_limit' => null,
                'vehicle_limit' => null,
                'features' => ['*'],
                'is_active' => true,
            ],
            [
                'key' => 'flow_custom',
                'name' => 'Flow Custom',
                'description' => 'Tenant-specific pricing and limits mapped from a tenant account.',
                'monthly_price' => 0,
                'annual_price' => 0,
                'user_limit' => null,
                'vehicle_limit' => null,
                'features' => ['custom'],
                'is_active' => true,
            ],
        ];
    }
}
