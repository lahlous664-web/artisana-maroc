@extends('layouts.app')
@section('content')
@php($pageTitle = __('Vérification — Artisana Maroc'))
<div class="auth-wrap"><div class="auth-card">
  <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
  <h2>{{ __('Entrez le code de vérification') }}</h2>
  @if ($errors->any())<div class="toast error" style="position:static;animation:none;margin-bottom:16px">{{ $errors->first() }}</div>@endif
  @if (session('success'))<div class="toast success" style="position:static;animation:none;margin-bottom:16px">{{ session('success') }}</div>@endif
  <form method="post" action="{{ url('/verify-reset-otp') }}">
    @csrf
    <div class="field"><label for="email">{{ __('E-mail') }}</label>
      <input class="input" id="email" name="email" type="email" required value="{{ old('email', $email ?? '') }}" /></div>
    <div class="field"><label for="otp">{{ __('Code OTP') }}</label>
      <input class="input" id="otp" name="otp" type="text" required maxlength="6" pattern="[0-9]{6}" placeholder="000000" /></div>
    <button class="btn btn-primary btn-block btn-lg" type="submit">{{ __('Vérifier') }}</button>
  </form>
</div></div>
@endsection
