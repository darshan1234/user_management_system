@extends('layouts.app')

@section('title', 'Two Factor Authentication')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card p-4" style="width: 350px; background-color: rgba(255,255,255,0.95);">
        <h4 class="mb-3 text-center">Two Factor Authentication</h4>

        <p class="text-center">Scan this QR code with your Google Authenticator app:</p>

        <!-- <div class="text-center mb-3">
            <img src="{{ $QR_Image }}" alt="2FA QR Code">
        </div> -->
        <!-- <div class="text-center mb-3">
    <img src="data:image/svg+xml;utf8,{{ urlencode($QR_Image) }}" alt="2FA QR Code">
</div> -->
<div class="text-center mb-3">
    {!! $QR_Image !!}
</div>



        <form method="POST" action="{{ route('2fa.verify') }}">
            @csrf
            <div class="mb-3">
                <label>One-Time Password</label>
                <input type="text" maxlength="6" name="one_time_password" class="form-control" placeholder="Enter OTP">
                @error('one_time_password') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Verify</button>
        </form>
    </div>
</div>
@endsection
