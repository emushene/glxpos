@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Landing Page') }}</div>

                <div class="card-body">
                    <h1>Welcome to GalaxyPOS</h1>
                    <p>The best POS solution for your business.</p>
                    <a href="{{ route('plans') }}" class="btn btn-primary">See Subscription Plans</a>
                    <a href="{{ route('register') }}" class="btn btn-secondary">Start Trial</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
