<?php

namespace App\Http\Controllers\Admin;

use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use App\Models\Admin;

class AdminCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup()
    {
        CRUD::setModel(Admin::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/admin');
        CRUD::setEntityNameStrings('admin', 'admins');
        
        // Add fields
        CRUD::addFields([
            [
                'name'  => 'name',
                'label' => "Name",
                'type'  => 'text',
            ],
            [
                'name'  => 'email',
                'label' => "Email",
                'type'  => 'email',
            ],
            [
                'name'  => 'password',
                'label' => "Password",
                'type'  => 'password',
            ],
            [
                'name'  => 'is_superadmin',
                'label' => "Super Admin",
                'type'  => 'checkbox',
            ]
        ]);
        
        // Add columns
        CRUD::addColumns([
            [
                'name'  => 'name',
                'label' => "Name",
            ],
            [
                'name'  => 'email',
                'label' => "Email",
            ],
            [
                'name'  => 'is_superadmin',
                'label' => "Super Admin",
                'type'  => 'boolean',
            ],
            [
                'name'  => 'last_login',
                'label' => "Last Login",
                'type'  => 'datetime',
            ]
        ]);
    }
    
    protected function setupCreateOperation()
    {
        CRUD::setValidation([
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6',
        ]);
    }
    
    protected function setupUpdateOperation()
    {
        CRUD::setValidation([
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|unique:admins,email,'.CRUD::getCurrentEntryId(),
            'password' => 'nullable|min:6',
        ]);

        CRUD::field('password')->hint('Leave empty to keep current password');
    }
}
