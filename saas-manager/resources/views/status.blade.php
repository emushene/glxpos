@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Provisioning Status</div>

                <div class="card-body">
                    @if ($tenant->provision_status == 'provisioned')
                        <div class="alert alert-success" role="alert">
                            Your POS instance is ready!
                        </div>
                        <a href="{{ $tenant->pos_access_url }}" target="_blank" class="btn btn-primary">Access Your POS</a>
                        @if ($tenant->pos_temporary_password)
                        <p class="mt-3">Your temporary password is: <strong>{{ decrypt($tenant->pos_temporary_password) }}</strong></p>
                        <p>Please login and change your password immediately.</p>
                        @endif
                    @elseif ($tenant->provision_status == 'failed')
                        <div class="alert alert-danger" role="alert">
                            Provisioning failed.
                        </div>
                        <p>We are sorry, but something went wrong during the provisioning of your POS instance. Our team has been notified and will look into it.</p>
                        <p>Error details: {{ $tenant->provision_error }}</p>
                    @else
                        <div class="alert alert-info" role="alert">
                            Your POS is being provisioned...
                        </div>
                        <div class="d-flex align-items-center">
                            <strong>Current status: {{ ucfirst($tenant->provision_status) }}</strong>
                            <div class="spinner-border ms-auto" role="status" aria-hidden="true"></div>
                        </div>
                        <p>This page will automatically refresh every 5 seconds.</p>
                        <meta http-equiv="refresh" content="5">
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
