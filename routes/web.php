<?php

use App\Http\Controllers\CustomerController;
use app\Http\Controllers\Dashboards\CategoryController; //
use App\Http\Controllers\Dashboards\CompanyOwnerDashboardController;
use App\Http\Controllers\Dashboards\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Order\DueOrderController;
use App\Http\Controllers\Order\OrderCompleteController;
use App\Http\Controllers\Order\OrderPendingController;
use App\Http\Controllers\Order\OrderController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Product\ProductExportController;
use App\Http\Controllers\Product\ProductImportController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Purchase\PurchaseController;
use App\Http\Controllers\Quotation\QuotationController;
use App\Http\Controllers\Supplier\SupplierController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinAssistController;
use app\Http\Controllers\DebtsController;  //
use App\Http\Controllers\GamificationController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\TrackingAuthController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\BudgetCategoryController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\AdsGeneratorController;
use App\Http\Controllers\ProfileCurrencyController;
use App\Http\Controllers\WebsiteLeadController;
use App\Http\Controllers\Company\Owner\VehicleController as OwnerVehicleController;
use App\Http\Controllers\Company\Owner\DriverController as OwnerDriverController;
use App\Http\Controllers\Company\Owner\CustomerController as OwnerCustomerController;
use App\Http\Controllers\Company\Owner\AssetController as OwnerAssetController;
use App\Http\Controllers\Company\Owner\MaintenanceController as OwnerMaintenanceController;
use App\Http\Controllers\Company\Owner\OperationsController as OwnerOperationsController;
use App\Http\Controllers\Company\Owner\TeamController as OwnerTeamController;
use App\Http\Controllers\Company\Owner\WorkshopController as OwnerWorkshopController;
use App\Http\Controllers\Company\Owner\BusFlowSetupController;
use App\Http\Controllers\Company\Owner\BookingManagementController;
use App\Http\Controllers\Company\Owner\BookingSettingsController;
use App\Http\Controllers\OperatorBookingController;
use App\Http\Controllers\Company\Dispatcher\DispatcherController;
use App\Http\Controllers\Company\Driver\DriverPortalController;
use App\Http\Controllers\Company\FrontDesk\FrontDeskController;
use App\Http\Controllers\Company\FrontDesk\UnclaimedPackageController;
use App\Http\Controllers\Company\Warehouse\WarehouseController;
use App\Http\Controllers\Company\Finance\FinanceDashboardController;
use App\Http\Controllers\Company\Finance\FinanceOperationsController;
use App\Http\Controllers\Company\Finance\FinancePrintController;
use App\Http\Controllers\Company\PrintTemplateController;
use App\Http\Controllers\Company\BooksController;
use App\Http\Controllers\Company\CustomerPortalController;
use App\Http\Controllers\LiabilityController;
use App\Models\SubscriptionPlan;
use App\Livewire\CreateOrder;
use App\Livewire\ShelfProducts;
use App\Livewire\LocationSetup;
use App\Livewire\Locations;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('php/', function () {
    return phpinfo();
});
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('role.dashboard');
    }
    return view('front.about_master');
})->name('about_master.route');

Route::get('/book/{slug}', [OperatorBookingController::class, 'show'])->name('operator.booking.show');

Route::get('/track/verify', [TrackingAuthController::class, 'showVerifyForm'])->name('tracking.verify.form');
Route::post('/track/request-otp', [TrackingAuthController::class, 'requestOtp'])->middleware('throttle:tracking-otp')->name('tracking.otp.request');
Route::post('/track/verify', [TrackingAuthController::class, 'verifyOtp'])->middleware('throttle:tracking-verify')->name('tracking.otp.verify');
Route::get('/track/result/waybill/{tracking_number}', [TrackingAuthController::class, 'showWaybill'])->name('tracking.waybill');
Route::get('/track/result/shipment/{order_number}', [TrackingAuthController::class, 'showShipment'])->name('tracking.shipment');
Route::get('/track/{identifier?}', [TrackingAuthController::class, 'showForm'])->name('tracking.form');
Route::post('/website-leads', [WebsiteLeadController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('website-leads.store');


Route::middleware(['auth','verified','active.user','subscription.operational'])->group(function () {

    Route::get('dashboard/', function () {
        $user = Auth::user();

        if ($user?->role === 'super_admin') {
            return redirect()->route('backpack.dashboard');
        }

        $user?->loadMissing('teamProfile', 'roles');

        $hasTeamProfile = $user ? (bool) $user->teamProfile : false;

        if ($hasTeamProfile) {
            $permittedDashboard = match (true) {
                $user->hasPermission('access_owner_workspace') => 'company.dashboard',
                $user->hasAnyPermission(['access_dispatch_workspace', 'view_trips', 'assign_trips']) => 'dispatcher.dashboard',
                $user->hasAnyPermission(['access_front_desk_workspace', 'create_waybills', 'scan_barcodes']) => 'front-desk.dashboard',
                $user->hasAnyPermission(['access_finance_workspace', 'view_financial_reports', 'generate_invoices', 'record_payments']) => 'accountant.dashboard',
                $user->hasAnyPermission(['access_reports', 'view_operational_reports', 'view_financial_reports', 'view_tco_reports']) => 'reports.index',
                default => null,
            };

            if ($permittedDashboard) {
                return redirect()->route($permittedDashboard);
            }
        }

        return redirect()->route(match ($user?->role) {
            'company_admin' => 'company.dashboard',
            'dispatcher' => 'dispatcher.dashboard',
            'front_desk_clerk' => 'front-desk.dashboard',
            'warehouse_manager', 'loader' => 'warehouse.dashboard',
            'mechanic' => 'owner.maintenance.index',
            'customs_agent' => 'customs.dashboard',
            'accountant' => 'accountant.dashboard',
            'driver' => 'driver.dashboard',
            'b2b_client', 'b2c_customer', 'customer' => 'customer.portal',
            default => 'company.dashboard',
        });
    })->name('role.dashboard');

    Route::get('owner/dashboard', CompanyOwnerDashboardController::class)->middleware('company.access:owner')->name('company.dashboard');
    Route::get('/sales-data', [DashboardController::class, 'getSalesData']);

    Route::get('/app', function () {
        return redirect()->route('role.dashboard');
    })->name('tenant.dashboard');

    Route::prefix('owner')->name('owner.')->middleware('company.access:owner')->group(function () {
        Route::get('booking', [BookingManagementController::class, 'index'])->name('booking.index');
        Route::put('settings/booking-channel', [BookingSettingsController::class, 'updateChannel'])->name('settings.booking-channel.update');
        Route::post('settings/ticket-template', [BookingSettingsController::class, 'updateTicketTemplate'])->name('settings.ticket-template.update');
        Route::post('settings/busflow-options', [PrintTemplateController::class, 'updateBusflowOptions'])->name('settings.busflow-options.update');
        Route::get('busflow-setup', [BusFlowSetupController::class, 'index'])->name('busflow-setup.index');
        Route::post('busflow-setup/branches', [BusFlowSetupController::class, 'storeBranch'])->name('busflow-setup.branches.store');
        Route::post('busflow-setup/routes', [BusFlowSetupController::class, 'storeRoute'])->name('busflow-setup.routes.store');
        Route::post('busflow-setup/seat-layouts', [BusFlowSetupController::class, 'storeSeatLayout'])->name('busflow-setup.layouts.store');
        Route::post('busflow-setup/buses', [BusFlowSetupController::class, 'storeBusProfile'])->name('busflow-setup.buses.store');
        Route::post('busflow-setup/schedules', [BusFlowSetupController::class, 'storeSchedule'])->name('busflow-setup.schedules.store');
        Route::post('busflow-setup/departures', [BusFlowSetupController::class, 'generateDeparture'])->name('busflow-setup.departures.generate');
        Route::patch('busflow-setup/departures/{departure}/status', [BusFlowSetupController::class, 'updateDepartureStatus'])->name('busflow-setup.departures.status');
        Route::post('busflow-setup/crew', [BusFlowSetupController::class, 'storeCrewMember'])->name('busflow-setup.crew.store');
        Route::post('busflow-setup/departures/{departure}/crew', [BusFlowSetupController::class, 'assignCrew'])->name('busflow-setup.departures.crew.store');
        Route::resource('vehicles', OwnerVehicleController::class);
        Route::post('vehicles/{vehicle}/documents', [OwnerVehicleController::class, 'storeDocument'])->name('vehicles.documents.store');
        Route::resource('drivers', OwnerDriverController::class);
        Route::post('drivers/{driver}/assign-vehicle', [OwnerDriverController::class, 'assignVehicle'])->name('drivers.assign-vehicle');
        Route::post('drivers/{driver}/unassign-vehicle', [OwnerDriverController::class, 'unassignVehicle'])->name('drivers.unassign-vehicle');
        Route::post('drivers/{driver}/status', [OwnerDriverController::class, 'changeStatus'])->name('drivers.status');
        Route::post('drivers/{driver}/pwa', [OwnerDriverController::class, 'updatePwa'])->name('drivers.pwa');
        Route::post('drivers/{driver}/resend-invitation', [OwnerDriverController::class, 'resendInvitation'])->name('drivers.resend-invitation');
        Route::post('drivers/{driver}/documents', [OwnerDriverController::class, 'uploadDocument'])->name('drivers.documents.store');
        Route::resource('customers', OwnerCustomerController::class);
        Route::post('customers/{customer}/hold', [OwnerCustomerController::class, 'hold'])->name('customers.hold');
        Route::post('customers/{customer}/release-hold', [OwnerCustomerController::class, 'releaseHold'])->name('customers.release-hold');
        Route::post('customers/{customer}/rate-cards', [OwnerCustomerController::class, 'storeRateCard'])->name('customers.rate-cards.store');
        Route::get('assets', [OwnerAssetController::class, 'index'])->name('assets.index');
        Route::get('assets/{asset}', [OwnerAssetController::class, 'show'])->name('assets.show');
        Route::post('assets/{asset}/events', [OwnerAssetController::class, 'recordEvent'])->name('assets.events.store');
        Route::resource('maintenance', OwnerMaintenanceController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('maintenance/{maintenance}/print', [OwnerMaintenanceController::class, 'print'])->name('maintenance.print');
        Route::post('maintenance/{maintenance}/start', [OwnerMaintenanceController::class, 'start'])->name('maintenance.start');
        Route::post('maintenance/{maintenance}/job-card-names', [OwnerMaintenanceController::class, 'updateJobCardNames'])->name('maintenance.job-card-names.update');
        Route::post('maintenance/{maintenance}/complete', [OwnerMaintenanceController::class, 'complete'])->name('maintenance.complete');
        Route::post('maintenance/{maintenance}/cancel', [OwnerMaintenanceController::class, 'cancel'])->name('maintenance.cancel');
        Route::post('maintenance/{maintenance}/inspection', [OwnerMaintenanceController::class, 'storeInspection'])->name('maintenance.inspection.store');
        Route::post('maintenance/{maintenance}/defects', [OwnerMaintenanceController::class, 'storeDefect'])->name('maintenance.defects.store');
        Route::post('maintenance/{maintenance}/defects/{defect}/resolve', [OwnerMaintenanceController::class, 'resolveDefect'])->name('maintenance.defects.resolve');
        Route::post('maintenance/{maintenance}/labour', [OwnerMaintenanceController::class, 'storeLabour'])->name('maintenance.labour.store');
        Route::post('maintenance/{maintenance}/approve', [OwnerMaintenanceController::class, 'approve'])->name('maintenance.approve');
        Route::delete('maintenance/{maintenance}', [OwnerMaintenanceController::class, 'destroy'])->name('maintenance.destroy');
        Route::get('workshop', [OwnerWorkshopController::class, 'index'])->name('workshop.index');
        Route::post('workshop/parts', [OwnerWorkshopController::class, 'storePart'])->name('workshop.parts.store');
        Route::post('workshop/purchase-orders', [OwnerWorkshopController::class, 'storePurchaseOrder'])->name('workshop.purchase-orders.store');
        Route::put('workshop/purchase-orders/{purchaseOrder}', [OwnerWorkshopController::class, 'updatePurchaseOrder'])->name('workshop.purchase-orders.update');
        Route::post('workshop/purchase-orders/{purchaseOrder}/approve', [OwnerWorkshopController::class, 'approvePurchaseOrder'])->name('workshop.purchase-orders.approve');
        Route::post('workshop/purchase-orders/{purchaseOrder}/cancel', [OwnerWorkshopController::class, 'cancelPurchaseOrder'])->name('workshop.purchase-orders.cancel');
        Route::delete('workshop/purchase-orders/{purchaseOrder}', [OwnerWorkshopController::class, 'destroyPurchaseOrder'])->name('workshop.purchase-orders.destroy');
        Route::post('workshop/purchase-orders/{purchaseOrder}/receive', [OwnerWorkshopController::class, 'receivePurchaseOrder'])->name('workshop.purchase-orders.receive');
        Route::get('workshop/purchase-orders/{purchaseOrder}/print', [OwnerWorkshopController::class, 'printPurchaseOrder'])->name('workshop.purchase-orders.print');
        Route::post('workshop/requests', [OwnerWorkshopController::class, 'requestPart'])->name('workshop.requests.store');
        Route::post('workshop/requests/{workshopRequest}/approve', [OwnerWorkshopController::class, 'approveRequest'])->name('workshop.requests.approve');
        Route::post('workshop/requests/{workshopRequest}/reject', [OwnerWorkshopController::class, 'rejectRequest'])->name('workshop.requests.reject');
        Route::post('workshop/install', [OwnerWorkshopController::class, 'install'])->name('workshop.install');
        Route::get('/shipments', [OwnerOperationsController::class, 'shipments'])->name('shipments.index');
        Route::get('/trips', [OwnerOperationsController::class, 'trips'])->name('trips.index');
        Route::get('/finance', FinanceDashboardController::class)->name('finance.index');
        Route::get('/expenses', [FinanceOperationsController::class, 'expenses'])->name('expenses.index');
        Route::get('/expenses/create', [FinanceOperationsController::class, 'createExpense'])->name('expenses.create');
        Route::post('/expenses', [FinanceOperationsController::class, 'storeExpense'])->name('expenses.store');
        Route::get('/expenses/{expense}/edit', [FinanceOperationsController::class, 'editExpense'])->name('expenses.edit');
        Route::put('/expenses/{expense}', [FinanceOperationsController::class, 'updateExpense'])->name('expenses.update');
        Route::delete('/expenses/{expense}', [FinanceOperationsController::class, 'destroyExpense'])->name('expenses.destroy');
        Route::get('/expenses/{expense}', [FinanceOperationsController::class, 'showExpense'])->name('expenses.show');
        Route::get('/tracking', [OwnerOperationsController::class, 'tracking'])->name('tracking.index');
        Route::get('/warehouses', [WarehouseController::class, 'dashboard'])->name('warehouses.index');
        Route::get('/inventory', [WarehouseController::class, 'dashboard'])->name('inventory.index');
        Route::view('/customs', 'company.owner.module', ['title' => 'Customs'])->name('customs.index');
        Route::view('/documents', 'company.owner.module', ['title' => 'Documents'])->name('documents.index');
        Route::view('/proof-of-delivery', 'company.owner.module', ['title' => 'Proof of Delivery'])->name('proof-of-delivery.index');
        Route::view('/rates', 'company.owner.module', ['title' => 'Rate Cards'])->name('rates.index');
        Route::view('/fuel-prices', 'company.owner.module', ['title' => 'Fuel Prices'])->name('fuel-prices.index');
        Route::view('/notifications', 'company.owner.module', ['title' => 'Notifications'])->name('notifications.index');
        Route::resource('team', OwnerTeamController::class)->parameters(['team' => 'team'])->except(['destroy']);
        Route::post('team/{team}/access', [OwnerTeamController::class, 'access'])->name('team.access');
        Route::post('team/{team}/resend-invitation', [OwnerTeamController::class, 'resendInvitation'])->name('team.resend-invitation');
        Route::get('/settings', [PrintTemplateController::class, 'edit'])->name('settings.index');
        Route::post('/settings/print-template', [PrintTemplateController::class, 'update'])->name('settings.print-template.update');
        Route::post('/settings/finance', [PrintTemplateController::class, 'updateFinance'])->name('settings.finance.update');
        Route::post('/settings/zoho-books', [BooksController::class, 'updateSettings'])->name('settings.zoho-books.update');
        Route::post('/settings/public-tracking', [PrintTemplateController::class, 'updatePublicTracking'])->name('settings.public-tracking.update');
        Route::post('/settings/unclaimed-policy', [PrintTemplateController::class, 'updateUnclaimedPolicy'])->name('settings.unclaimed-policy.update');
        Route::post('/settings/operating-stations', [PrintTemplateController::class, 'updateOperatingStations'])->name('settings.operating-stations.update');
        Route::post('/settings/routes', [PrintTemplateController::class, 'updateRoutes'])->name('settings.routes.update');
        Route::post('/settings/maintenance-checklists', [PrintTemplateController::class, 'updateMaintenanceChecklists'])->name('settings.maintenance-checklists.update');
        Route::post('/settings/tenant-reset', [PrintTemplateController::class, 'requestTenantReset'])->name('settings.tenant-reset.request');
        Route::get('/settings/tenant-reset/{token}', [PrintTemplateController::class, 'confirmTenantReset'])->name('settings.tenant-reset.confirm');
        Route::get('/settings/print-template/preview/{document?}', [PrintTemplateController::class, 'preview'])
            ->whereIn('document', ['invoice', 'thermal', 'grn', 'label'])
            ->name('settings.print-template.preview');
    });

    Route::get('/books', [BooksController::class, 'index'])->name('books.index');
    Route::get('/books/sync', [BooksController::class, 'syncIndex'])->name('books.sync.index');
    Route::post('/books/sync', [BooksController::class, 'sync'])->name('books.sync');
    Route::get('/books/zoho/connect', [BooksController::class, 'connect'])->name('books.zoho.connect');
    Route::get('/books/zoho/callback', [BooksController::class, 'callback'])->name('books.zoho.callback');

    Route::prefix('dispatch')->name('dispatcher.')->middleware('company.access:dispatch')->group(function () {
        Route::get('/', [DispatcherController::class, 'dashboard'])->name('dashboard');
        Route::get('shipments', [DispatcherController::class, 'shipments'])->name('shipments.index');
        Route::get('shipments/create', [DispatcherController::class, 'createShipment'])->name('shipments.create');
        Route::post('shipments', [DispatcherController::class, 'storeShipment'])->name('shipments.store');
        Route::get('shipments/{shipment}', [DispatcherController::class, 'showShipment'])->name('shipments.show');
        Route::post('shipments/{shipment}/quote', [DispatcherController::class, 'sendQuote'])->name('shipments.quote');
        Route::post('shipments/{shipment}/accept-quote', [DispatcherController::class, 'acceptQuote'])->name('shipments.accept-quote');
        Route::post('shipments/{shipment}/decline-quote', [DispatcherController::class, 'declineQuote'])->name('shipments.decline-quote');
        Route::get('shipments/{shipment}/quote/{document}', [DispatcherController::class, 'printQuote'])->whereIn('document', ['quotation', 'proforma'])->name('shipments.quote.print');
        Route::post('shipments/{shipment}/assign-trip', [DispatcherController::class, 'assignTrip'])->name('shipments.assign-trip');
        Route::get('trips', [DispatcherController::class, 'trips'])->name('trips.index');
        Route::get('trips/reposition/create', [DispatcherController::class, 'createRepositionTrip'])->name('trips.reposition.create');
        Route::post('trips/reposition', [DispatcherController::class, 'storeRepositionTrip'])->name('trips.reposition.store');
        Route::get('trips/{trip}', [DispatcherController::class, 'showTrip'])->name('trips.show');
        Route::post('trips/{trip}/stops', [DispatcherController::class, 'storeTripStop'])->name('trips.stops.store');
        Route::post('trips/{trip}/stops/{stop}/status', [DispatcherController::class, 'updateTripStopStatus'])->name('trips.stops.status');
        Route::post('trips/{trip}/reschedule', [DispatcherController::class, 'rescheduleTrip'])->name('trips.reschedule');
        Route::post('trips/{trip}/status', [DispatcherController::class, 'updateTripStatus'])->name('trips.status');
        Route::post('trips/{trip}/reassign', [DispatcherController::class, 'reassignTrip'])->name('trips.reassign');
        Route::post('trips/{trip}/exceptions', [DispatcherController::class, 'recordException'])->name('trips.exceptions.store');
        Route::post('incidents/{incident}/repair', [DispatcherController::class, 'repairIncident'])->name('incidents.repair');
        Route::post('incidents/{incident}/transfer', [DispatcherController::class, 'transferIncident'])->name('incidents.transfer');
        Route::post('incidents/{incident}/terminate', [DispatcherController::class, 'terminateIncident'])->name('incidents.terminate');
        Route::get('manifests', [DispatcherController::class, 'manifests'])->name('manifests.index');
        Route::post('manifests/{manifest}/shipments', [DispatcherController::class, 'attachManifestShipment'])->name('manifests.shipments.store');
        Route::post('manifests/{manifest}/dispatch', [DispatcherController::class, 'dispatchManifest'])->name('manifests.dispatch');
        Route::post('sos/{alert}/acknowledge', [DispatcherController::class, 'acknowledgeSos'])->name('sos.acknowledge');
        Route::post('sos/{alert}/resolve', [DispatcherController::class, 'resolveSos'])->name('sos.resolve');
        Route::get('tracking', [DispatcherController::class, 'tracking'])->name('tracking.index');
        Route::get('expenses', [DispatcherController::class, 'expenses'])->name('expenses.index');
        Route::get('expenses/create', [FinanceOperationsController::class, 'createExpense'])->name('expenses.create');
        Route::post('expenses', [FinanceOperationsController::class, 'storeExpense'])->name('expenses.store');
        Route::get('expenses/{expense}/edit', [FinanceOperationsController::class, 'editExpense'])->name('expenses.edit');
        Route::put('expenses/{expense}', [FinanceOperationsController::class, 'updateExpense'])->name('expenses.update');
        Route::delete('expenses/{expense}', [FinanceOperationsController::class, 'destroyExpense'])->name('expenses.destroy');
        Route::get('expenses/{expense}', [FinanceOperationsController::class, 'showExpense'])->name('expenses.show');
        Route::post('expenses/{expense}/approve', [DispatcherController::class, 'approveExpense'])->name('expenses.approve');
        Route::post('expenses/{expense}/reject', [DispatcherController::class, 'rejectExpense'])->name('expenses.reject');
        Route::post('expenses/{expense}/flag', [DispatcherController::class, 'flagExpense'])->name('expenses.flag');
        Route::get('maintenance', [DispatcherController::class, 'maintenance'])->name('maintenance.index');
        Route::post('maintenance', [DispatcherController::class, 'scheduleMaintenance'])->name('maintenance.store');
        Route::get('reports', [DispatcherController::class, 'reports'])->name('reports.index');
    });

    Route::prefix('front-desk')->name('front-desk.')->middleware('company.access:front_desk')->group(function () {
        Route::get('/', [FrontDeskController::class, 'dashboard'])->name('dashboard');
        Route::get('waybills', [FrontDeskController::class, 'waybills'])->name('waybills.index');
        Route::get('waybills/create', [FrontDeskController::class, 'createWaybill'])->name('waybills.create');
        Route::post('waybills', [FrontDeskController::class, 'storeWaybill'])->name('waybills.store');
        Route::get('waybills/{waybill}', [FrontDeskController::class, 'showWaybill'])->name('waybills.show');
        Route::get('waybills/{waybill}/edit', [FrontDeskController::class, 'editWaybill'])->name('waybills.edit');
        Route::put('waybills/{waybill}', [FrontDeskController::class, 'updateWaybill'])->name('waybills.update');
        Route::post('waybills/{waybill}/arrive', [FrontDeskController::class, 'markArrived'])->name('waybills.arrive');
        Route::post('waybills/{waybill}/collection-otp', [FrontDeskController::class, 'reissueCollectionOtp'])->name('waybills.collection-otp');
        Route::get('waybills/{waybill}/print/{mode}', [FrontDeskController::class, 'printWaybill'])->whereIn('mode', ['receipt', 'label', 'grn'])->name('waybills.print');
        Route::get('pickups', [FrontDeskController::class, 'pickups'])->name('pickups.index');
        Route::get('pickups/{waybill}', [FrontDeskController::class, 'pickup'])->name('pickups.show');
        Route::post('pickups/{waybill}/complete', [FrontDeskController::class, 'completePickup'])->name('pickups.complete');
        Route::get('unclaimed', [UnclaimedPackageController::class, 'index'])->name('unclaimed.index');
        Route::post('unclaimed/{waybill}/mark', [UnclaimedPackageController::class, 'markUnclaimed'])->name('unclaimed.mark');
        Route::post('unclaimed/{waybill}/remind', [UnclaimedPackageController::class, 'remind'])->name('unclaimed.remind');
        Route::post('unclaimed/{waybill}/extend', [UnclaimedPackageController::class, 'extendDeadline'])->name('unclaimed.extend');
        Route::post('unclaimed/{waybill}/fees', [UnclaimedPackageController::class, 'applyStorageFee'])->name('unclaimed.fees');
        Route::post('unclaimed/{waybill}/fees/waive', [UnclaimedPackageController::class, 'waiveStorageFees'])->name('unclaimed.fees.waive');
        Route::post('unclaimed/{waybill}/return', [UnclaimedPackageController::class, 'initiateReturn'])->name('unclaimed.return');
        Route::post('unclaimed/{waybill}/returned', [UnclaimedPackageController::class, 'markReturned'])->name('unclaimed.returned');
        Route::post('unclaimed/{waybill}/abandon', [UnclaimedPackageController::class, 'markAbandoned'])->name('unclaimed.abandon');
        Route::get('manifests', [FrontDeskController::class, 'manifests'])->name('manifests.index');
        Route::get('manifests/create', [FrontDeskController::class, 'createManifest'])->name('manifests.create');
        Route::post('manifests', [FrontDeskController::class, 'storeManifest'])->name('manifests.store');
        Route::get('manifests/{manifest}', [FrontDeskController::class, 'showManifest'])->name('manifests.show');
        Route::post('manifests/{manifest}/assignment', [FrontDeskController::class, 'updateManifestAssignment'])->name('manifests.assignment');
        Route::post('manifests/{manifest}/scan', [FrontDeskController::class, 'scanManifest'])->name('manifests.scan');
        Route::post('manifests/{manifest}/close', [FrontDeskController::class, 'closeManifest'])->name('manifests.close');
        Route::get('search', [FrontDeskController::class, 'search'])->name('search');
        Route::get('reports', [FrontDeskController::class, 'reports'])->name('reports');
        Route::post('reports/cash-drawer', [FrontDeskController::class, 'reconcileCash'])->name('cash-drawer.store');
    });

    Route::prefix('warehouse')->name('warehouse.')->group(function () {
        Route::get('/', [WarehouseController::class, 'dashboard'])->name('dashboard');
        Route::post('warehouses', [WarehouseController::class, 'storeWarehouse'])->name('warehouses.store');
        Route::post('warehouses/{warehouse}/zones', [WarehouseController::class, 'storeZone'])->name('zones.store');
        Route::post('warehouses/{warehouse}/locations', [WarehouseController::class, 'storeLocation'])->name('locations.store');
        Route::post('warehouses/{warehouse}/inventory', [WarehouseController::class, 'storeInventory'])->name('inventory.store');
        Route::post('warehouses/{warehouse}/cycle-counts', [WarehouseController::class, 'storeCycleCount'])->name('cycle-counts.store');
        Route::post('inventory/{inventoryItem}/transfer', [WarehouseController::class, 'transferInventory'])->name('inventory.transfer');
        Route::post('inventory/{inventoryItem}/loaded', [WarehouseController::class, 'markLoaded'])->name('inventory.loaded');
        Route::post('inventory/{inventoryItem}/write-offs', [WarehouseController::class, 'requestWriteOff'])->name('write-offs.request');
        Route::post('cycle-counts/{cycleCount}/start', [WarehouseController::class, 'startCycleCount'])->name('cycle-counts.start');
        Route::post('cycle-counts/{cycleCount}/record', [WarehouseController::class, 'recordCycleCount'])->name('cycle-counts.record');
        Route::post('write-offs/{writeOffRequest}/approve', [WarehouseController::class, 'approveWriteOff'])->name('write-offs.approve');
        Route::post('write-offs/{writeOffRequest}/reject', [WarehouseController::class, 'rejectWriteOff'])->name('write-offs.reject');
        Route::post('write-offs/{writeOffRequest}/process', [WarehouseController::class, 'processWriteOff'])->name('write-offs.process');
        Route::post('zones/{zone}/cold-log', [WarehouseController::class, 'recordColdLog'])->name('cold-log.store');
    });

    Route::get('/customs', function () {
        return view('dashboards.truckflow', ['title' => 'Customs Dashboard']);
    })->name('customs.dashboard');

    Route::prefix('finance')->middleware('company.access:finance')->group(function () {
        Route::get('/', FinanceDashboardController::class)->name('accountant.dashboard');
        Route::name('finance.')->group(function () {
            Route::get('quotations', [FinanceOperationsController::class, 'quotations'])->name('quotations.index');
            Route::get('quotations/{shipment}/print/{document}', [FinanceOperationsController::class, 'printQuotation'])->whereIn('document', ['quotation', 'proforma'])->name('quotations.print');
            Route::get('invoices', [FinanceOperationsController::class, 'invoices'])->name('invoices.index');
            Route::get('invoices/create', [FinanceOperationsController::class, 'createInvoice'])->name('invoices.create');
            Route::post('invoices', [FinanceOperationsController::class, 'storeInvoice'])->name('invoices.store');
            Route::get('invoices/{invoice}', [FinanceOperationsController::class, 'showInvoice'])->name('invoices.show');
            Route::post('invoices/{invoice}/send', [FinanceOperationsController::class, 'sendInvoice'])->name('invoices.send');
            Route::get('invoices/{invoice}/print/{mode?}', [FinancePrintController::class, 'invoice'])->whereIn('mode', ['full', 'thermal'])->name('invoices.print');
            Route::get('payments', [FinanceOperationsController::class, 'payments'])->name('payments.index');
            Route::post('payments', [FinanceOperationsController::class, 'storePayment'])->name('payments.store');
            Route::get('expenses', [FinanceOperationsController::class, 'expenses'])->name('expenses.index');
            Route::get('expenses/create', [FinanceOperationsController::class, 'createExpense'])->name('expenses.create');
            Route::post('expenses', [FinanceOperationsController::class, 'storeExpense'])->name('expenses.store');
            Route::get('expenses/{expense}/edit', [FinanceOperationsController::class, 'editExpense'])->name('expenses.edit');
            Route::put('expenses/{expense}', [FinanceOperationsController::class, 'updateExpense'])->name('expenses.update');
            Route::delete('expenses/{expense}', [FinanceOperationsController::class, 'destroyExpense'])->name('expenses.destroy');
            Route::get('expenses/{expense}', [FinanceOperationsController::class, 'showExpense'])->name('expenses.show');
            Route::post('expenses/{expense}/approve', [FinanceOperationsController::class, 'approveExpense'])->name('expenses.approve');
            Route::post('expenses/{expense}/reimburse', [FinanceOperationsController::class, 'reimburseExpense'])->name('expenses.reimburse');
            Route::post('expenses/{expense}/reject', [FinanceOperationsController::class, 'rejectExpense'])->name('expenses.reject');
            Route::post('expenses/{expense}/escalate', [FinanceOperationsController::class, 'escalateExpense'])->name('expenses.escalate');
            Route::get('expenses/{expense}/print/{mode?}', [FinancePrintController::class, 'expense'])->whereIn('mode', ['full', 'thermal'])->name('expenses.print');
            Route::get('advances', [FinanceOperationsController::class, 'advances'])->name('advances.index');
            Route::post('advances/{advance}/reconcile', [FinanceOperationsController::class, 'reconcileAdvance'])->name('advances.reconcile');
            Route::get('reports', [FinanceOperationsController::class, 'reports'])->name('reports.index');
        });
    });

    Route::prefix('driver')->name('driver.')->group(function () {
        Route::get('/', [DriverPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('profile', [DriverPortalController::class, 'profile'])->name('profile');
        Route::get('expenses/create', [DriverPortalController::class, 'createExpense'])->name('expenses.create');
        Route::post('expenses', [DriverPortalController::class, 'storeExpense'])->name('expenses.store');
        Route::get('trips', [DriverPortalController::class, 'trips'])->name('trips.index');
        Route::get('trips/{trip}', [DriverPortalController::class, 'showTrip'])->name('trips.show');
        Route::post('trips/{trip}/stops/{stop}/status', [DriverPortalController::class, 'updateTripStopStatus'])->name('trips.stops.status');
        Route::post('trips/{trip}/pre-trip-inspection', [DriverPortalController::class, 'submitPreTripInspection'])->name('trips.pre-trip-inspection');
        Route::post('trips/{trip}/start', [DriverPortalController::class, 'startTrip'])->name('trips.start');
        Route::post('trips/{trip}/location', [DriverPortalController::class, 'updateLocation'])->name('trips.location');
        Route::post('trips/{trip}/arrived', [DriverPortalController::class, 'markArrived'])->name('trips.arrived');
        Route::post('trips/{trip}/expenses', [DriverPortalController::class, 'logExpense'])->name('trips.expenses.store');
        Route::post('trips/{trip}/sos', [DriverPortalController::class, 'sendSos'])->name('trips.sos');
        Route::post('trips/{trip}/b2b-delivery', [DriverPortalController::class, 'completeB2BDelivery'])->name('trips.b2b-delivery');
        Route::post('trips/{trip}/branch-drop-off', [DriverPortalController::class, 'completeBranchDropOff'])->name('trips.branch-drop-off');
        Route::post('trips/{trip}/end', [DriverPortalController::class, 'endTrip'])->name('trips.end');
    });

    Route::prefix('client')->name('customer.')->group(function () {
        Route::get('/', [CustomerPortalController::class, 'dashboard'])->name('portal');
        Route::get('shipments', [CustomerPortalController::class, 'shipments'])->name('shipments.index');
        Route::get('shipments/create', [CustomerPortalController::class, 'createShipment'])->name('shipments.create');
        Route::post('shipments', [CustomerPortalController::class, 'storeShipment'])->name('shipments.store');
        Route::get('shipments/{shipment}', [CustomerPortalController::class, 'showShipment'])->name('shipments.show');
        Route::post('shipments/{shipment}/accept-quote', [CustomerPortalController::class, 'acceptQuote'])->name('shipments.accept-quote');
        Route::post('invoices/{invoice}/payments', [CustomerPortalController::class, 'storePayment'])->name('payments.store');
    });

    // User Management
//     Route::resource('/users', UserController::class); //->except(['show']);
    Route::put('/user/change-password/{username}', [UserController::class, 'updatePassword'])->name('users.updatePassword');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::get('/profile/store-settings', fn () => redirect()->route('owner.settings.index'))->name('profile.store.settings');
    Route::post('/profile/store-settings', fn () => redirect()->route('owner.settings.index'))->name('profile.store.settings.store');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('/quotations', QuotationController::class);
    Route::resource('/customers', CustomerController::class);
    Route::resource('/suppliers', SupplierController::class);
    Route::resource('/categories', CategoryController::class);
    Route::resource('/units', UnitController::class);

    // Route Products
Route::middleware(['auth', 'active.user', 'account.access'])->group(function () {

    Route::resource('/products', ProductController::class);
      Route::get('/import', [ProductImportController::class, 'create'])->name('products.import');
    Route::post('/import/preview', [ProductImportController::class, 'preview'])->name('products.import.preview');
    Route::post('/products/import/preview', [ProductImportController::class, 'preview'])->name('products.import.preview');
    Route::post('/import/store', [ProductImportController::class, 'store'])->name('products.import.store');

    // Export routes
    Route::get('/export', [ProductExportController::class, 'index'])->name('products.export');
    Route::post('/export/process', [ProductExportController::class, 'export'])->name('products.export.process');
    Route::get('/export/template', [ProductExportController::class, 'downloadTemplate'])->name('products.export.template');
});
// Product Import/Export Routes
// Route::prefix('products')->group(function () {
//     // Import routes

// });
    // Route POS
        //for theshelf products
        Route::get('shelf-products', ShelfProducts::class)->name('shelf-products.index');
        //pos
        Route::get('/pos', CreateOrder::class)->middleware(['auth', 'active.user'])->name('pos.index');

        Route::get('/invoices/create', [InvoiceController::class, 'create'])->middleware(['auth', 'active.user'])->name('invoices.create');
        Route::post('/orders', [OrderController::class, 'store'])->middleware(['auth', 'active.user'])->name('orders.store');
        Route::post('/pos/store-debt', [OrderController::class, 'storeDebt'])->middleware(['auth', 'active.user'])->name('pos.storeDebt');
        Route::get('/orders', [OrderController::class, 'index'])->middleware(['auth', 'active.user'])->name('orders.index');

    //Route::post('/pos/invoice', [PosController::class, 'createInvoice'])->name('pos.createInvoice');
    //Route::post('/invoice/create', [InvoiceController::class, 'create'])->name('invoice.create');
    ;

    // for the product locations know how many products in the location
    Route::get('/location-setup', LocationSetup::class)->name('location-setup');
    // for the setting the product locations
    Route::get('/locations', Locations::class)->name('locations.index');

Route::resource('orders', OrderController::class);
Route::resource('debts', DebtsController::class);


      // Route Orders
      Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
      Route::get('/orders/pending', OrderPendingController::class)->name('orders.pending');
      Route::get('/orders/complete', [OrderCompleteController::class, 'update'])->name('orders.complete');
      Route::post('/orders/{uuid}/approve', [OrderController::class, 'approve'])->name('orders.approve');
    // web.php
    Route::post('/set-active-customer', [OrderController::class, 'setActiveCustomer'])->name('setActiveCustomer');

    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    //Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');

    // SHOW ORDERRoute::get('/orders/pending', OrderPendingController::class)->name('orders.pending');
    Route::get('/orders/complete', OrderCompleteController::class)->name('orders.complete');
    Route::get('/orders/{order}', [PosController::class, 'showOrder'])->name('orders.show');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/update/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('/orders/cancel/{order}', [OrderController::class, 'cancel'])->name('orders.cancel');


    // TODO: Remove from OrderController
    Route::get('/orders/details/{order_id}/download', [OrderController::class, 'downloadInvoice'])->name('order.downloadInvoice');
    Route::get('/orders/customer/{customerId}/details', [OrderController::class, 'getCustomerOrderDetails'])
    ->name('orders.customer.details');
    Route::get('/orders/customer/{customerId}', [OrderController::class, 'getCustomerOrders']);
    // routes for oders
    Route::get('/orders/customer/{customerId}/details', [OrderController::class, 'getCustomerOrderDetails'])
    ->name('orders.customer.details');

    Route::get('/pos/get-cart-content', [OrderController::class, 'getCartContent'])->name('pos.getCartContent');
    Route::post('/cart/add/{productId}', [OrderController::class, 'addToCart'])
    ->name('cart.add');
    //from Ajax but for oders
    Route::post('add-to-cart/{product}', [OrderController::class, 'addCartItem'])->name('addCartItem');
    Route::post('update-cart-item/{rowId}', [OrderController::class, 'updateCartItem'])->name('updateCartItem');
    Route::delete('delete-cart-item/{rowId}', [OrderController::class, 'deleteCartItem'])->name('deleteCartItem');

    // AJAX routes for inline creation
Route::post('/categories/store-ajax', [CategoryController::class, 'storeAjax'])->name('categories.store.ajax');
Route::post('/suppliers/store-ajax', [SupplierController::class, 'storeAjax'])->name('suppliers.store.ajax');
Route::post('/units/store-ajax', [UnitController::class, 'storeAjax'])->name('units.store.ajax');


    // DUES
    Route::get('due/orders/', [DueOrderController::class, 'index'])->name('due.index');
    Route::get('due/order/view/{order}', [DueOrderController::class, 'show'])->name('due.show');
    Route::get('due/order/edit/{order}', [DueOrderController::class, 'edit'])->name('due.edit');
    Route::put('due/order/update/{order}', [DueOrderController::class, 'update'])->name('due.update');

    // Route Purchases
    Route::get('/purchases/approved', [PurchaseController::class, 'approvedPurchases'])->name('purchases.approvedPurchases');
    Route::get('/purchases/report', [PurchaseController::class, 'purchaseReport'])->name('purchases.purchaseReport');
    Route::get('/purchases/report/export', [PurchaseController::class, 'getPurchaseReport'])->name('purchases.getPurchaseReport');
    Route::post('/purchases/report/export', [PurchaseController::class, 'exportPurchaseReport'])->name('purchases.exportPurchaseReport');

    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');

    Route::get('/purchases/show/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');
    Route::get('/purchases/{purchase}/edit', [PurchaseController::class, 'edit'])->name('purchases.edit');
    Route::put('/purchases/{purchase}/update', [PurchaseController::class, 'update'])->name('purchases.update');

    Route::get('/suppliers/info/{uuid}', [SupplierController::class, 'getSupplierDetails'])->name('suppliers.details');


    Route::post('/purchases/{uuid}/approve', [PurchaseController::class, 'approve'])->name('purchases.approve');

    Route::delete('/purchases/delete/{purchase}', [PurchaseController::class, 'destroy'])->name('purchases.delete');

    // Route Quotations
    // Route::get('/quotations/{quotation}/edit', [QuotationController::class, 'edit'])->name('quotations.edit');
    Route::post('/quotations/complete/{quotation}', [QuotationController::class, 'update'])->name('quotations.update');
    Route::delete('/quotations/delete/{quotation}', [QuotationController::class, 'destroy'])->name('quotations.delete');
});




// Route::post('/handle-payment', [PosController::class, 'handlePayment'])->name('invoices.create');

    //Route Finassist

Route::get('/finassist', [FinAssistController::class, 'index'])->name('finassist');
Route::post('/finassist/query', [FinAssistController::class, 'handleQuery'])->name('finassist.query');

// routes/web.php
Route::get('/debts', [DebtsController::class, 'index'])->name('debts.index');
Route::post('/debts', [DebtsController::class, 'store'])->name('debts.store');
Route::get('/debts/{uuid}/edit', [DebtsController::class, 'edit'])->name('debts.edit');
Route::put('/debts/{uuid}', [DebtsController::class, 'update'])->name('debts.update');
Route::delete('/debts/{uuid}', [DebtsController::class, 'destroy'])->name('debts.destroy');
Route::post('/debts/pay', [DebtsController::class, 'pay'])->name('debts.pay');
Route::get('/debts/{uuid}/payments', [DebtsController::class, 'showPaymentHistory'])->name('debts.history');

Route::patch('/orders/{uuid}/mark-as-paid', [OrderController::class, 'markAsPaid'])->name('orders.mark-as-paid');
//route to game
Route::prefix('gamification')->middleware(['auth', 'active.user', 'subscription.operational'])->group(function () {
    Route::get('/RsmPlay', [GamificationController::class, 'index'])->name('gamification.board');
    Route::post('/missions/{id}/complete', [GamificationController::class, 'completeMission'])->name('gamification.mission.complete');
    Route::post('/rewards/{id}/redeem', [GamificationController::class, 'redeemReward'])->name('gamification.reward.redeem');
});

// Stock Transfer
Route::middleware(['auth', 'active.user', 'subscription.operational'])->group(function () {
    Route::get('/stock/transfer', [StockController::class, 'transfer'])->name('stock.transfer');
    Route::post('/stock/transfer', [StockController::class, 'transferStock'])->name('stock.transfer.post');
    Route::delete('/stock-transfers/{id}', [StockController::class, 'destroy'])->name('stock.transfer.delete');
    Route::delete('/stock-damaged/{id}', [StockController::class, 'destroyDamaged'])->name('stock.damaged.delete');
    Route::get('/stock/damaged', [StockController::class, 'showDamagedForm'])->name('stock.damaged');
    Route::post('/stock/damaged', [StockController::class, 'recordDamaged'])->name('stock.damaged.post');
});

//  Route for Expense and Budget
Route::middleware(['auth', 'active.user', 'subscription.operational'])->group(function () {
    Route::resource('expenses', ExpenseController::class);
    Route::resource('budgets', BudgetController::class);
});

// Routes to report
Route::middleware(['auth', 'active.user', 'subscription.operational', 'company.access:reports'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::post('/reports/generate-daily', [ReportController::class, 'generateDailyReport'])->name('reports.generate-daily');
    Route::patch('/recommendations/{id}/read', [ReportController::class, 'markRecommendationRead'])->name('recommendations.read');
    Route::post('/reports/calculate-balance-sheet', [ReportController::class, 'calculateBalanceSheet'])->name('reports.calculateBalanceSheet');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPDF'])->name('reports.export.pdf');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/{focus}', [ReportController::class, 'show'])
        ->whereIn('focus', ['executive', 'vehicle', 'trip', 'fuel', 'maintenance', 'cargo', 'driver'])
        ->name('reports.show');
});
//routes for branch
Route::middleware(['auth', 'active.user', 'subscription.operational'])->group(function () {
    Route::resource('branches', BranchController::class);
});

//route for terms&policy
Route::get('Terms&Policy', function () {
    return view('terms&policy.index');   // The  team   page
})->name('index.route');

//route  to verify email
// Group routes with shared middleware
// Route::middleware(['auth', 'throttle:6,1'])->group(function () {
//     // Verification notice page
//     Route::get('auth/email/verify', [EmailVerificationController::class, 'showVerificationForm'])
//         ->name('verification.notice');

//     // Resend verification email
//     Route::post('auth/email/verification-notification', [EmailVerificationController::class, 'sendVerification'])
//         ->name('verification.send');
// });

// // Route for token-based email verification (no authentication required)
// Route::get('auth/email/verify/{token}', [EmailVerificationController::class, 'verify'])
//     ->middleware(['guest', 'throttle:6,1']) // Ensure unauthenticated users only
//     ->name('verification.verify');
// see the supplier in the dashboard
Route::get('/purchases-by-supplier', [PurchaseController::class, 'getPurchasesBySupplier'])->name('purchases.bySupplier');
Route::get('/purchases-by-category', [PurchaseController::class, 'getPurchasesByCategory'])->name('purchases.byCategory');
//for notifications
use App\Http\Controllers\NotificationController;
Route::middleware(['auth', 'active.user', 'subscription.operational'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.markRead');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
});
//for expence cartegories
Route::post('/expense-categories', [ExpenseCategoryController::class, 'store'])
    ->middleware(['auth', 'active.user', 'subscription.operational'])
    ->name('expense-categories.store');

//for expence cartegories
Route::post('/budget-categories', [BudgetCategoryController::class, 'store'])
    ->middleware(['auth', 'active.user', 'subscription.operational'])
    ->name('budget-categories.store');

//translate


Route::post('/translate', [TranslationController::class, 'translate'])->name('translate');

Route::middleware(['auth', 'active.user', 'subscription.operational'])->group(function () {
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('/subscriptions/payments/{payment}/invoice', [SubscriptionController::class, 'invoice'])->name('subscriptions.payments.invoice');
    Route::get('/subscriptions/{subscriptionId}/pay', [SubscriptionController::class, 'pay'])->name('subscriptions.pay');
    Route::post('/subscriptions/{subscriptionId}/process-payment', [SubscriptionController::class, 'processPayment'])->name('subscriptions.process-payment');
});

//language


// Language switcher route
Route::get('/change-locale/{locale}', [LocaleController::class, 'change'])->name('change-locale');



Route::middleware(['auth', 'active.user', 'subscription.operational'])->group(function () {
    Route::get('/ads-generator', [AdsGeneratorController::class, 'index'])->name('ads.generator');
    Route::post('/ads-generator/upload', [AdsGeneratorController::class, 'generateAd'])->name('ads.generator.upload');


});



 // Profile currency update route - fix the route to point to the correct controller
 Route::post('/profile/currency/update', [ProfileCurrencyController::class, 'currencyUpdate'])
 ->name('profile.currency.update');

// Route to manage liabilities

Route::middleware(['auth', 'active.user', 'subscription.operational'])->group(function () {
    // Liability Management
    Route::get('/liabilities', [LiabilityController::class, 'index'])->name('liabilities.index');
    Route::post('/liabilities', [LiabilityController::class, 'store'])->name('liabilities.store');
    Route::delete('/liabilities/{liability}', [LiabilityController::class, 'destroy'])->name('liabilities.destroy');
    Route::post('/liabilities/{liability}/pay', [LiabilityController::class, 'makePayment'])->name('liabilities.pay');
    Route::get('/liabilities/{liability}/history', [LiabilityController::class, 'paymentHistory'])->name('liabilities.history');
    Route::delete('/liabilities/{liability}', [LiabilityController::class, 'destroy'])->name('liabilities.destroy');
    Route::post('/liabilities/consolidate', [LiabilityController::class, 'consolidateDebts'])->name('liabilities.consolidate');

    // Loan Calculator
    Route::get('/loan-calculator', [LiabilityController::class, 'loanCalculator'])->name('loan.calculator');
    Route::post('/calculate-loan', [LiabilityController::class, 'calculateLoan'])->name('calculate.loan');
});


//-------------THE ROUTES TO THE Roman Website place ,WELCOMES ----------------



Route::get('/About', function () {
    return view('front.habout');       // The About  page
})->name('habout.route');

Route::get('/Contact', function () {
    return view('front.contact');       // The Contact  page
})->name('contact.route');

Route::get('/Pricing', function () {
    return view('front.price', [
        'plans' => SubscriptionPlan::query()
            ->where('is_active', true)
            ->whereIn('key', ['flow_start', 'flow_scale', 'flow_core', 'flow_custom'])
            ->orderByRaw("FIELD(`key`, 'flow_start', 'flow_scale', 'flow_core', 'flow_custom')")
            ->get(),
    ]);       // The pricing   page
})->name('price.route');

Route::get('/Features', function () {
    return view('front.service');   // The services  page
})->name('service.route');

Route::get('/FAQ', function () {
    return view('front.faq');   // The FAQ page
})->name('faq.route');

Route::get('/Blog', function () {
    return view('front.blog');   // The blog page
})->name('blog.route');

Route::get('/Team', function () {
    return view('front.team');   // The  team   page
})->name('team.route');


// the payments portal
/*
Route::get('/Payments', function () {
    return view('paymentsportal.payments');   // The  payments page
})->name('payments.route'); */


require __DIR__.'/auth.php';

Route::get('test/', function (){
    return view('test');
});
