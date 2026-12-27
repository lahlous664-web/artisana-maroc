@extends('layouts.app')
@section('content')
@php($pageTitle = __('Nouveau mot de passe — Artisana Maroc'))
<div class="auth-wrap"><div class="auth-card">
  <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
  <h2>{{ __('Définir un nouveau mot de passe') }}</h2>
  @if ($errors->any())<div class="toast error" style="position:static;animation:none;margin-bottom:16px">{{ $errors->first() }}</div>@endif
  <form method="post" action="{{ url('/reset-password') }}">
    @csrf
    <input type="hidden" name="email" value="{{ $email ?? '' }}" />
    <div class="field"><label for="password">{{ __('Nouveau mot de passe') }}</label>
      <input class="input" id="password" name="password" type="password" required minlength="8" /></div>
    <div class="field"><label for="password_confirmation">{{ __('Confirmer') }}</label>
      <input class="input" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" /></div>
    <button class="btn btn-primary btn-block btn-lg" type="submit">{{ __('Réinitialiser') }}</button>
  </form>
</div></div>
@endsection
