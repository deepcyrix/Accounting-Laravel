{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Verify Your Email Address') }}</div>

                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif

                    {{ __('Before proceeding, please check your email for a verification link.') }}
                    {{ __('If you did not receive the email') }},
                    <form class="d-inline" method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('click here to request another') }}</button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}

@extends('_layouts.auth')

@section('title', 'Verify Email')

@section('content')
<div class="page page-center">
  <div class="container-narrow">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card border-0">
          <div class="card-body">
            <div class="text-center">
              <img src="{{ asset('doi/assets/illustrations/verify-email3.png') }}" width="250">
            </div>
            <h2 class="text-center mt-2">{{ __('Verify Your Email Address') }}</h2>
            
            @if (session('resent'))
                <div class="alert alert-success" role="alert">
                    {{ __('A fresh verification link has been sent to your email address.') }}
                </div>
            @endif
            
            <div class="text-center mx-2">
            {{ __('Before proceeding, please check your email for a verification link.') }}
            {{ __('If you did not receive the email') }},
            <form class="d-inline" method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('click here to request another') }}</button>.
            </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

