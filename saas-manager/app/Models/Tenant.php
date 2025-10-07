<?php

namespace App\Models;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant
{
    use HasDomains;

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'user_id',
        'subdomain',
        'galaxypos_tenant_id',
        'galaxypos_user_id',
        'pos_access_url',
        'pos_temporary_password',
        'provision_status',
        'provision_error',
    ];
    public static function getCustomColumns(): array
    {
        return [
            'id',
            'user_id',
            'subdomain',
        ];
    }
}
