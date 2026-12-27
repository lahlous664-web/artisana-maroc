@extends('layouts.app')
@section('content')
@php($pageTitle = __('Mot de passe oublié — Artisana Maroc'))
<div class="auth-wrap"><div class="auth-card">
  <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
  <h2>{{ __('Mot de passe oublié') }}</h2>
  <p class="sub">{{ __('Entrez votre e-mail pour recevoir un code de réinitialisation.') }}</p>
  @if ($errors->any())<div class="toast error" style="position:static;animation:none;margin-bottom:16px">{{ $errors->first() }}</div>@endif
  @if (session('success'))<div class="toast success" style="position:static;animation:none;margin-bottom:16px">{{ session('success') }}</div>@endif
  <form method="post" action="{{ url('/forgot-password') }}">
    @csrf
    <div class="field"><label for="email">{{ __('Adresse e-mail') }}</label>
      <input class="input" id="email" name="email" type="email" required value="{{ old('email') }}" /></div>
    <button class="btn btn-primary btn-block btn-lg" type="submit">{{ __('Envoyer le code') }}</button>
  </form>
  <p class="auth-alt" style="margin-top:16px"><a href="{{ route('login') }}">{{ __('Retour à la connexion') }}</a></p>
</div></div>
@endsection
