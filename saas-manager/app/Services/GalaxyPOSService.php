<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\Tenant;

class GalaxyPOSService
{
    public function provisionTenantAndUser(Tenant $tenant, User $user)
    {
        $tempPassword = \Illuminate\Support\Str::random(12) . '!';

        $response = Http::withToken(config('services.galaxypos.api_token'))
            ->post(config('services.galaxypos.base_url') . '/api/provision-tenant-and-user', [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $tempPassword,
                'subdomain' => $tenant->subdomain,
            ]);

        \Log::info('GalaxyPOS API Response: ' . $response->body());

        if ($response->successful()) {
            $data = $response->json();
            $tenant->update([
                'galaxypos_tenant_id' => $data['galaxypos_tenant_id'],
                'galaxypos_user_id' => $data['galaxypos_user_id'],
                'pos_access_url' => $data['pos_access_url'],
                'pos_temporary_password' => \Illuminate\Support\Facades\Crypt::encryptString($tempPassword),
                'provision_status' => 'provisioned',
            ]);
            return $data;
        }

        $tenant->update([
            'provision_status' => 'failed',
            'provision_error' => $response->body(),
        ]);

        return ['success' => false];
    }
}
