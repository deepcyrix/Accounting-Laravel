@extends('layouts.app')

@section('title', 'Two Factor Authentication')

@section('page-styles')
<style>
    .otp{
    display: block;
    margin: 1em auto;
    border: none;
    padding: 0;
    width: 9.0ch;
    background: repeating-linear-gradient(90deg, rgb(235, 234, 234) 0 , rgb(235, 234, 234) 1ch, transparent 0, transparent 1.5ch) 0 100%/ 10ch 3px repeat;
    font: 4ch poppins, mono, consolas, monospace;
    letter-spacing: 0.5ch;
   }

   .otp:focus{
    outline: none;
    color: dodgerblue;
   }

   .otp-img{
     height: 300px;
     width: 250px;
   }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center mt-3">
        <div class="col-md-4 col-12">
            <div class="card border-0">
                <div class="card-body m-0 p-0 mb-4">
                    <form method="POST" action="{{ route('two-factor.login') }}">
                        @csrf
                        <div class="row bg-azure-lt m-0 p-0">
                            <div class="col-12 m-0 p-0 d-flex justify-content-center">
                                <img src="{{ asset('doi/otp.png') }}" class="otp-img" alt="Card side image">
                            </div>
                        </div>
                        <div class="row mb-3 d-fex justify-content-center">
                            <h3 class="text-center mt-2">{{ __('Please enter your authentication code before continuing.') }}</h3>
                            <div class="col-12">
                                <input id="code" type="code" class="otp @error('code') is-invalid @enderror" name="code" required autocomplete="current-code" maxlength="6">
                                @error('code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 d-flex justify-content-center">
                                <button type="submit" class="btn btn-primary me-1">
                                    {{ __('Submit') }}
                                </button>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-small">
                                    Or try Recovery Code instead
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="modal-small" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <div class="modal-title">{{ __('Please enter your recovery code if you have lost the code for authentication from google.') }}</div>
          

                    <form method="POST" action="{{ route('two-factor.login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="recovery_code" class="col-md-4 col-form-label text-md-end">{{ __('Recovery Code') }}</label>

                            <div class="col-md-6">
                                <input id="recovery_code" type="recovery_code" class="form-control @error('recovery_code') is-invalid @enderror" name="recovery_code" required autocomplete="current-recovery_code">

                                @error('recovery_code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Submit') }}
                                </button>

                            </div>
                        </div>
                    </form>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('page-scripts')
 <script>

 </script>
@endsection