@extends('layouts.app')
@section('content')
@php($pageTitle = __('Vérification OTP — Artisana Maroc'))

<div class="auth-wrap">
  <div class="auth-card">
    <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
    <h2>{{ __('Vérification de votre e-mail') }}</h2>
    <p class="sub">{{ __('Entrez le code à 6 chiffres envoyé à votre adresse e-mail.') }}</p>

    @if ($errors->any())
      <div class="toast error" style="position:static;animation:none;margin-bottom:16px">{{ $errors->first() }}</div>
    @endif
    @if (session('success'))
      <div class="toast success" style="position:static;animation:none;margin-bottom:16px">{{ session('success') }}</div>
    @endif

    <form method="post" action="{{ url('/verify-otp') }}">
      @csrf
      <div class="field">
        <label for="email">{{ __('Adresse e-mail') }}</label>
        <input class="input" id="email" name="email" type="email" required value="{{ old('email', $email ?? '') }}" />
      </div>
      <div class="field">
        <label for="otp">{{ __('Code OTP (6 chiffres)') }}</label>
        <input class="input" id="otp" name="otp" type="text" required maxlength="6" pattern="[0-9]{6}" placeholder="000000" autocomplete="one-time-code" />
      </div>
      <button class="btn btn-primary btn-block btn-lg" type="submit">{{ __('Vérifier') }}</button>
    </form>

    <form method="post" action="{{ url('/resend-otp') }}" style="margin-top:12px">
      @csrf
      <input type="hidden" name="email" value="{{ old('email', $email ?? '') }}" />
      <button class="btn btn-ghost btn-block" type="submit">{{ __('Renvoyer le code') }}</button>
    </form>

    <p class="auth-alt" style="margin-top:16px"><a href="{{ route('login') }}">{{ __('Retour à la connexion') }}</a></p>
  </div>
</div>
@endsection
