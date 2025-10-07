@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (Auth::user()->tenant->pos_access_url)
                        <a href="{{ Auth::user()->tenant->pos_access_url }}" target="_blank">Open POS</a>
                        <p>Temporary password: {{ \Illuminate\Support\Facades\Crypt::decryptString(Auth::user()->tenant->pos_temporary_password) }}</p>
                    @else
                        <p>Your POS is being provisioned. <a href="{{ route('status') }}">Check the status</a>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
