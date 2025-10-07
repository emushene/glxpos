# GalaxyPOS SaaS Manager - Integration Plan

## Goal
Seamlessly integrate the SaaS Manager (this project) with the core GalaxyPOS application, enabling automatic provisioning of multi-tenant POS instances and user accounts upon client registration, and providing clients with direct access.

---

## Phase 1: Core GalaxyPOS Application Multi-Tenancy Setup

### Objective
Configure the core GalaxyPOS application to support a "central codebase, separate database per tenant" multi-tenancy model.

### Steps
1. **Choose and Implement a Multi-Tenancy Package**
   - Recommendation: Utilize a robust Laravel multi-tenancy package like `stancl/tenancy`.
   - Action: Install and configure `stancl/tenancy` in the core GalaxyPOS application.

2. **Tenant Identification Strategy**
   - Use **subdomains** (e.g., `client1.galaxypos.com`).
   - Requirement: Wildcard DNS setup and server configuration.

3. **Tenant Storage (Landlord Database)**
   - Maintain a central landlord database.
   - Store mapping of `galaxypos_tenant_id` (from SaaS Manager) to tenant DB name and config.

4. **Database Provisioning Logic**
   - Create DB per tenant.
   - Run migrations and seed default data.
   - Store tenant DB details in landlord DB.

5. **Dynamic Database Switching**
   - Multi-tenancy package handles automatic DB switching based on subdomain.

6. **Tenant-Aware Commands**
   - Ensure artisan commands (e.g., `migrate`, `seed`) can run for all/specific tenants.

7. **API Endpoint for Provisioning**
   - `POST /api/provision-tenant-and-user`
   - Receive tenant & user details, provision DB, create tenant record, create user, return identifiers and access URL.

---

## Phase 2: Integration from SaaS Manager

### Objective
Orchestrate provisioning and provide clients access to GalaxyPOS.

### Steps
1. **Update `GalaxyPOSService`**
   - Implement `provisionTenantAndUser(Tenant $tenant, User $user)`.
   - Call GalaxyPOS API to provision tenant & user.
   - Store `galaxypos_tenant_id`, `galaxypos_user_id`, `pos_access_url`.

2. **Update `RegisteredUserController@store`**
   - After creating local User/Tenant, call service.
   - Handle errors robustly.

3. **Update `DashboardController@index`**
   - Retrieve `pos_access_url` and temporary password.
   - Pass to dashboard view.

4. **Update `dashboard.blade.php`**
   - Show access link + temporary password instructions.

---

## Phase 3: Environment & Testing

1. **.env (SaaS Manager)**
   - Add:
     ```
     GALAXYPOS_BASE_URL=https://api.galaxypos.internal
     GALAXYPOS_API_TOKEN=secure-token
     ```

2. **Error Handling**
   - Log API failures, mark tenant as `failed`, notify admin.

3. **Testing**
   - Feature tests for end-to-end provisioning.
   - Unit tests for `GalaxyPOSService`.

---

## Example: Landlord Provisioning Endpoint

```php
Route::post('/api/provision-tenant-and-user', [ProvisionController::class, 'store'])
     ->middleware('auth:sanctum');
```

```php
class ProvisionController extends Controller {
    public function store(Request $request) {
        $request->validate([...]);

        DB::beginTransaction();
        try {
            // Create tenant record
            $tenant = Tenant::create([...]);

            // Provision tenant DB
            Tenancy::create($tenant->subdomain);
            Artisan::call('tenants:migrate', [...]);

            // Create tenant user
            Tenancy::runFor($tenant, function () use ($request, &$user) {
                $user = User::create([...]);
            });

            DB::commit();
            return response()->json([
                'success' => true,
                'galaxypos_tenant_id' => $tenant->id,
                'galaxypos_user_id' => $user->id,
                'pos_access_url' => "https://{$tenant->subdomain}.galaxypos.com/login",
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false], 500);
        }
    }
}
```

---

## Example: SaaS Manager Service

```php
class GalaxyPOSService {
    public function provisionTenantAndUser(Tenant $tenant, User $user) {
        $tempPassword = Str::random(12) . '!';
        $payload = [...];
        $response = Http::withToken(config('services.galaxypos.api_token'))
            ->post(config('services.galaxypos.base_url').'/api/provision-tenant-and-user', $payload);

        if ($response->successful()) {
            $data = $response->json();
            $tenant->update([...]);
            return $data;
        }
        return ['success' => false];
    }
}
```

---

## Example: Dashboard View

```blade
@if ($tenant->pos_access_url)
  <a href="{{ $tenant->pos_access_url }}" target="_blank">Open POS</a>
  <p>Temporary password: {{ decrypt($tenant->pos_temporary_password) }}</p>
@else
  <p>Your POS is being provisioned...</p>
@endif
```

---

## Database Additions (SaaS Manager)

```php
Schema::table('tenants', function (Blueprint $table) {
    $table->string('subdomain')->unique();
    $table->string('galaxypos_tenant_id')->nullable();
    $table->string('galaxypos_user_id')->nullable();
    $table->string('pos_access_url')->nullable();
    $table->text('pos_temporary_password')->nullable();
    $table->enum('provision_status', ['pending','provisioning','provisioned','failed'])->default('pending');
    $table->text('provision_error')->nullable();
});
```

---

## Testing

```php
Http::fake([
  '*/provision-tenant-and-user' => Http::response([
    'success' => true,
    'galaxypos_tenant_id' => 'tenant_123',
    'galaxypos_user_id' => 'user_456',
    'pos_access_url' => 'https://acme.galaxypos.com/login'
  ], 201),
]);
```

---

## Security & Ops Notes
- Use HTTPS + API token or mTLS.
- Encrypt temporary passwords (`Crypt::encryptString()`).
- Use short-lived tokens or enforce password reset.
- Monitor provisioning jobs and errors.
- Set up backups for tenant DBs.
- Implement retry with exponential backoff.

---

## Email Template (to client)

```
Subject: Your GalaxyPOS instance is ready

Hi {{ $user->name }},

Your POS instance is ready:

URL: {{ $tenant->pos_access_url }}
Email: {{ $user->email }}
Temporary Password: {{ $temporary_password }}

Please sign in and change your password immediately.

Thanks,
GalaxyPOS Team
```

---
