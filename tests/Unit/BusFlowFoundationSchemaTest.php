<?php

namespace Tests\Unit;

use App\Mail\UserInvitationMail;
use App\Mail\VerifyEmail;
use App\Models\BusProfile;
use App\Models\BusSchedule;
use App\Models\SeatLayout;
use App\Models\TransportRoute;
use App\Models\User;
use App\Services\BusFlow\DepartureGenerationService;
use DomainException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\CreatesApplication;

class BusFlowFoundationSchemaTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id')->primary();
        });
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
        });
        Schema::create('vehicles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->softDeletes();
        });
        Schema::create('drivers', function (Blueprint $table) {
            $table->uuid('id')->primary();
        });
        Schema::create('trips', function (Blueprint $table) {
            $table->uuid('id')->primary();
        });

        $migration = require database_path('migrations/2026_07_14_160000_create_busflow_operations_foundation.php');
        $migration->up();
        $storefrontMigration = require database_path('migrations/2026_07_14_180000_create_operator_storefronts_table.php');
        $storefrontMigration->up();
        $ticketTemplateMigration = require database_path('migrations/2026_07_15_090000_create_ticket_templates_table.php');
        $ticketTemplateMigration->up();
    }

    public function test_it_creates_the_busflow_operational_foundation(): void
    {
        foreach ([
            'branches',
            'transport_routes',
            'route_stops',
            'seat_layouts',
            'seat_layout_seats',
            'bus_profiles',
            'bus_schedules',
            'departures',
            'departure_seats',
            'crew_members',
            'departure_crew_assignments',
            'operator_storefronts',
            'ticket_templates',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Expected {$table} to exist.");
            $this->assertTrue(Schema::hasColumn($table, 'tenant_id'), "Expected {$table} to be tenant scoped.");
        }
    }

    public function test_departures_keep_schedule_execution_and_inventory_separate(): void
    {
        $this->assertTrue(Schema::hasColumns('departures', [
            'bus_schedule_id',
            'service_date',
            'bus_profile_id',
            'seat_layout_id',
            'trip_id',
            'status',
        ]));

        $this->assertTrue(Schema::hasColumns('departure_seats', [
            'departure_id',
            'seat_number',
            'status',
            'held_until',
            'held_by_session_id',
        ]));
    }

    public function test_operator_scoped_business_keys_are_unique(): void
    {
        $tenantId = '00000000-0000-0000-0000-000000000001';
        DB::table('tenants')->insert(['id' => $tenantId]);

        DB::table('branches')->insert([
            'id' => '00000000-0000-0000-0000-000000000002',
            'tenant_id' => $tenantId,
            'code' => 'DAR',
            'name' => 'Dar es Salaam',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        DB::table('branches')->insert([
            'id' => '00000000-0000-0000-0000-000000000003',
            'tenant_id' => $tenantId,
            'code' => 'DAR',
            'name' => 'Duplicate Dar es Salaam',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_it_generates_one_departure_and_snapshots_sellable_seats(): void
    {
        $tenantId = '10000000-0000-0000-0000-000000000001';
        $vehicleId = '10000000-0000-0000-0000-000000000002';
        DB::table('tenants')->insert(['id' => $tenantId]);
        DB::table('vehicles')->insert(['id' => $vehicleId]);

        $route = TransportRoute::create([
            'tenant_id' => $tenantId,
            'code' => 'DAR-MWZ',
            'name' => 'Dar es Salaam to Mwanza',
        ]);
        $layout = SeatLayout::create([
            'tenant_id' => $tenantId,
            'name' => 'Two seat test layout',
            'row_count' => 1,
            'column_count' => 2,
            'seat_count' => 2,
        ]);
        $layout->seats()->createMany([
            ['tenant_id' => $tenantId, 'seat_number' => '1A', 'row' => 1, 'column' => 1],
            ['tenant_id' => $tenantId, 'seat_number' => '1B', 'row' => 1, 'column' => 2],
        ]);
        $bus = BusProfile::create([
            'tenant_id' => $tenantId,
            'vehicle_id' => $vehicleId,
            'default_seat_layout_id' => $layout->id,
            'service_class' => 'luxury',
            'passenger_capacity' => 2,
            'cargo_capacity_kg' => 500,
        ]);
        $schedule = BusSchedule::create([
            'tenant_id' => $tenantId,
            'transport_route_id' => $route->id,
            'code' => 'DM0800',
            'name' => 'Morning service',
            'departure_time' => '08:00:00',
            'expected_duration_minutes' => 720,
            'service_class' => 'luxury',
            'operating_days' => ['monday'],
            'effective_from' => '2026-07-01',
            'base_fare' => 45000,
        ]);

        $service = app(DepartureGenerationService::class);
        $departure = $service->generate($schedule, '2026-07-20', $bus);
        $sameDeparture = $service->generate($schedule, '2026-07-20', $bus);

        $this->assertTrue($departure->is($sameDeparture));
        $this->assertSame('DM0800-20260720', $departure->departure_number);
        $this->assertSame(2, $departure->seats->count());
        $this->assertSame(['1A', '1B'], $departure->seats->pluck('seat_number')->sort()->values()->all());
        $this->assertSame(['available'], $departure->seats->pluck('status')->unique()->values()->all());
        $this->assertSame('2026-07-20 08:00:00', $departure->scheduled_departure_at->format('Y-m-d H:i:s'));
        $this->assertSame('2026-07-20 20:00:00', $departure->scheduled_arrival_at->format('Y-m-d H:i:s'));
    }

    public function test_it_rejects_a_date_outside_the_schedule_operating_days(): void
    {
        $tenantId = '20000000-0000-0000-0000-000000000001';
        $vehicleId = '20000000-0000-0000-0000-000000000002';
        DB::table('tenants')->insert(['id' => $tenantId]);
        DB::table('vehicles')->insert(['id' => $vehicleId]);

        $route = TransportRoute::create(['tenant_id' => $tenantId, 'code' => 'DAR-ARU', 'name' => 'Dar to Arusha']);
        $layout = SeatLayout::create(['tenant_id' => $tenantId, 'name' => 'Single seat', 'row_count' => 1, 'column_count' => 1, 'seat_count' => 1]);
        $layout->seats()->create(['tenant_id' => $tenantId, 'seat_number' => '1', 'row' => 1, 'column' => 1]);
        $bus = BusProfile::create(['tenant_id' => $tenantId, 'vehicle_id' => $vehicleId, 'default_seat_layout_id' => $layout->id, 'passenger_capacity' => 1]);
        $schedule = BusSchedule::create(['tenant_id' => $tenantId, 'transport_route_id' => $route->id, 'code' => 'DA0600', 'name' => 'Weekday service', 'departure_time' => '06:00:00', 'operating_days' => ['monday'], 'effective_from' => '2026-07-01']);

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('does not operate');

        app(DepartureGenerationService::class)->generate($schedule, '2026-07-21', $bus);
    }

    public function test_authentication_emails_use_the_busflow_identity(): void
    {
        $verification = (new VerifyEmail('https://example.test/verify'))->build();
        $invitation = (new UserInvitationMail(new User(['name' => 'Asha']), 'https://example.test/invite'))->build();

        $this->assertSame('Verify your BusFlow email', $verification->subject);
        $this->assertSame('You are invited to BusFlow', $invitation->subject);
        $this->assertStringContainsString('BusFlow', $verification->render());
        $this->assertStringContainsString('BusFlow', $invitation->render());
        $this->assertStringNotContainsString('TruckFlow', $verification->render());
        $this->assertStringNotContainsString('TruckFlow', $invitation->render());
    }
}
