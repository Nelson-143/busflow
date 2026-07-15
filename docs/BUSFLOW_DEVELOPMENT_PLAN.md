# BusFlow Development Plan

## Product boundary

BusFlow is a multi-tenant operating system for scheduled intercity passenger and
branch-to-branch parcel transport. The first release is operator-owned: each bus
company receives its own branded booking URL. A cross-operator marketplace is
not part of the current scope.

The product principle is: **complexity belongs to BusFlow, not to the customer.**

## Product surfaces

1. **Operator storefront** — search, seat selection, guest booking, payment,
   ticket retrieval, booking management, and operator information.
2. **Parcel tracking** — public, privacy-safe parcel status and collection
   instructions.
3. **Staff workspace** — focused workspaces for ticketing, parcels, boarding,
   dispatch, branches, finance, workshops, and support.
4. **Management workspace** — operations control, reconciliation, performance,
   and profitability.
5. **Application services/API** — shared rules used by the web product now and
   mobile applications or approved integrations later.

## Architecture rules

- Every operator is an isolated tenant.
- Every sales channel uses one booking service and one departure seat inventory.
- A recurring schedule, dated departure, and executed trip are different records.
- A booking and a ticket are different records.
- Seat holds expire and are confirmed atomically to prevent duplicate sales.
- Payment callbacks are idempotent.
- Public statuses translate richer internal states into plain customer language.
- Every financial record retains tenant, branch, channel, actor, and timestamp.
- Every parcel custody transfer is auditable.
- A trip is not complete until it is operationally closed and financially reconciled.
- Controllers, web screens, and future APIs call the same application services.

## Reuse map

### Reuse with limited changes

- Tenants, subscriptions, authentication, users, roles, and permissions
- Vehicles, vehicle documents, GPS, inspections, and vehicle assets
- Drivers, documents, assignments, incidents, and safety checks
- Expenses, advances, approvals, invoices, payments, and Zoho synchronization
- Maintenance, workshop, spare parts, tyres, and purchase orders
- Notifications, audit-oriented status histories, reporting foundations

### Adapt for BusFlow

- `Trip` and `TripStop` into the execution layer beneath schedules/departures
- Customers into passenger, parcel-contact, and later corporate-account concepts
- Consignments, manifests, tracking, and branch handoffs into courier workflows
- Front desk into separate ticket-counter and parcel-desk workspaces
- Driver workspace into driver/crew trip tools
- Dashboards into branch views and the Operations Control Center

### Keep outside the primary BusFlow workflow

- Freight quotation and shipment-order flows
- Customs and border-clearance operations
- Heavy freight waybills and proof-of-delivery semantics
- General warehousing workflows not required by parcel branches or workshops

Existing freight tables should not be destructively removed during early phases.
They can remain isolated while BusFlow replacements are introduced and verified.

## Delivery phases

### Phase 1 — Product foundation

- Centralize BusFlow product identity and operator-brand configuration.
- Replace hard-coded TruckFlow identity in shared layouts incrementally.
- Define role names and navigation for BusFlow workspaces.
- Preserve tenant isolation and existing shared modules.
- Produce the initial schema for branches, routes, stops, schedules, departures,
  seat layouts, and crew.

**Exit:** the application identifies as BusFlow and the foundational schema is
reviewed, tenant-scoped, and migration-safe.

### Phase 2 — Operations foundation

- Branches and boarding/collection points
- Routes and ordered route stops
- Recurring schedules and dated departure generation
- Bus classes, reusable seat layouts, and departure seat inventory
- Crew profiles, crew roles, and conflict-safe assignments
- Departure readiness and lifecycle controls

**Exit:** an operator can prepare a real dated departure with a bus, crew, route,
stops, prices, and sellable seat inventory.

### Phase 3 — Passenger sales

- Fast counter booking
- Guest-first operator storefront
- Timed seat holds and concurrency protection
- Passenger profiles and saved passenger matching
- Booking, payment, and ticket separation
- QR tickets, printing, secure ticket links, and booking retrieval
- Transfers, cancellations, refund requests, and policy enforcement

**Exit:** counter and online bookings safely sell from the same inventory.

### Phase 4 — Boarding and trip execution

- Live passenger manifest
- QR scanning, lookup, check-in, boarding, no-show, and seat-change workflows
- Passenger luggage and tags
- Dispatch readiness, departure, stops, delays, incidents, arrival, and closure
- Mobile-first boarding and crew screens

**Exit:** a booked departure can be executed and operationally closed.

### Phase 5 — Parcel operations

- Parcel receiving, pricing, payment, labels, and public tracking
- Departure assignment, capacity checks, loading scans, and manifests
- Destination custody acceptance, condition checks, notification, and collection
- Sender/receiver history and parcel exceptions

**Exit:** a parcel is traceable through every custody change from origin to release.

### Phase 6 — Finance and reconciliation

- Booking/payment/ticket reconciliation
- Branch daily closing by payment channel
- Trip passenger and parcel revenue, advances, expenses, and profit
- Refund, agent, provider, and deposit reconciliation where enabled
- Approval queues and Zoho Books mappings

**Exit:** branches and trips can be financially reconciled with auditable variances.

### Phase 7 — Control center and growth

- Operations Control Center focused on exceptions and next actions
- Occupancy, punctuality, branch performance, route profit, and fleet readiness
- Operator-owned campaign links and conversion attribution
- Customer retention, useful notifications, and repeat-booking shortcuts
- Operator subdomains and optional custom-domain support

**Exit:** management can run daily operations and measure operator-owned acquisition.

### Phase 8 — Stable integrations and mobile clients

- Versioned, documented API contracts
- Mobile authentication and secure device/session handling
- Passenger application APIs
- Role-specific boarding, parcel, and crew application APIs
- Approved payment, messaging, GPS, accounting, and partner integrations

## Explicitly deferred

- Cross-operator BusFlow marketplace and comparison search
- Native mobile applications
- School, staff, and charter transport workflows
- Shared loyalty across operators
- Advanced AI forecasting and dynamic pricing
- Broad corporate-account functionality unless required by an early operator

## First implementation slice

1. Central product configuration and shared-layout branding.
2. BusFlow workspace/navigation inventory.
3. Branch, route, route-stop, schedule, departure, seat-layout, and crew schema.
4. Operator onboarding path through opening the first departure.
5. Focused feature tests for tenant isolation and assignment conflicts.

