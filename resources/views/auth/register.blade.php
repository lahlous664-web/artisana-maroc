@extends('layouts.app')
@section('content')
@php($pageTitle = __('Créer un compte — Artisana Maroc'))

<div class="auth-wrap">
  <div class="auth-card">
    <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
    <h2>{{ __('Créer votre compte') }}</h2>
    <p class="sub">{{ __('Rejoignez l\'art du fait main') }}</p>

    @if ($errors->any())
      <div class="toast error" style="position:static;animation:none;margin-bottom:16px">{{ $errors->first() }}</div>
    @endif

    <div class="role-toggle" id="role-toggle" role="tablist" aria-label="{{ __('Type de compte') }}">
      <button type="button" data-role="client" class="{{ ($role ?? 'client') !== 'vendeur' ? 'active' : '' }}">{!! svg_icon('user', 22) !!}{{ __('Client') }}<small>{{ __('Découvrir les créations') }}</small></button>
      <button type="button" data-role="vendeur" class="{{ ($role ?? 'client') === 'vendeur' ? 'active' : '' }}">{!! svg_icon('store', 22) !!}{{ __('Vendeur') }}<small>{{ __('Présenter mon atelier') }}</small></button>
    </div>

    <form method="post" action="{{ url('/register') }}">
      @csrf
      <input type="hidden" name="role" id="role-input" value="{{ $role ?? 'client' }}" />
      <div class="field"><label for="full_name">{{ __('Nom complet') }}</label>
        <input class="input" id="full_name" name="full_name" required placeholder="{{ __('Votre nom') }}" value="{{ old('full_name') }}" /></div>
      <div class="field"><label for="email">{{ __('Adresse e-mail') }}</label>
        <input class="input" id="email" name="email" type="email" required placeholder="{{ __('vous@exemple.com') }}" value="{{ old('email') }}" /></div>
      <div class="field"><label for="password">{{ __('Mot de passe') }}</label>
        <input class="input" id="password" name="password" type="password" required minlength="8" placeholder="{{ __('8 caractères minimum') }}" /></div>
      <div class="field"><label for="password_confirmation">{{ __('Confirmer le mot de passe') }}</label>
        <input class="input" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" placeholder="{{ __('Répétez le mot de passe') }}" /></div>
      <div class="field"><label for="city">{{ __('Ville') }}</label>
        <input class="input" id="city" name="city" placeholder="Fès" value="{{ old('city') }}" /></div>
      <button class="btn btn-primary btn-block btn-lg" type="submit">{{ __('Créer mon compte') }}</button>
    </form>

    <p class="auth-alt">{{ __('Déjà inscrit ?') }} <a href="{{ route('login') }}">{{ __('Se connecter') }}</a></p>
  </div>
</div>
@endsection