@extends('layouts.app')
@section('content')
@php($pageTitle = __('Connexion — Artisana Maroc'))

<div class="auth-wrap">
  <div class="auth-card">
    <div class="brand"><span class="brand-mark">A</span><span>Artisana <small>Maroc</small></span></div>
    <h2>{{ __('Bienvenue sur Artisana') }}</h2>
    <p class="sub">{{ __('Connectez-vous à votre espace') }}</p>

    <div class="role-toggle" id="role-toggle" role="tablist" aria-label="{{ __('Type de compte') }}">
      <button type="button" data-role="client" class="active" role="tab" aria-selected="true">
        {!! svg_icon('user', 22) !!}{{ __('Client') }}<small>{{ __('Découvrir les créations') }}</small>
      </button>
      <button type="button" data-role="vendeur" role="tab" aria-selected="false">
        {!! svg_icon('store', 22) !!}{{ __('Vendeur') }}<small>{{ __('Présenter mon atelier') }}</small>
      </button>
    </div>

    @if ($errors->any())
      <div class="toast error" style="position:static;animation:none;margin-bottom:16px">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ url('/login') }}">
      @csrf
      <div class="field">
        <label for="email">{{ __('Adresse e-mail') }}</label>
        <div class="input-icon">
          <span class="icon">{!! svg_icon('mail', 18) !!}</span>
          <input class="input" id="email" name="email" type="email" required placeholder="{{ __('vous@exemple.com') }}" autocomplete="email" value="{{ old('email') }}" />
        </div>
      </div>
      <div class="field">
        <label for="password">{{ __('Mot de passe') }}</label>
        <div class="input-icon">
          <span class="icon">{!! svg_icon('box', 18) !!}</span>
          <input class="input" id="password" name="password" type="password" required placeholder="••••••••" autocomplete="current-password" />
        </div>
      </div>
      <a href="{{ route('password.request') }}" class="auth-forgot">{{ __('Mot de passe oublié ?') }}</a>
      <button class="btn btn-primary btn-block btn-lg" type="submit">{{ __('Se connecter') }}</button>
    </form>

    <p class="auth-alt">{{ __('Pas encore de compte ?') }} <a href="{{ route('register') }}">{{ __('Créer un compte') }}</a></p>

    <p class="auth-alt" style="font-size:.78rem;margin-top:14px">
      {{ __('Comptes de démo (mot de passe') }} <strong>demo1234</strong>) :
      <a href="#" data-demo="bouchra.mallouk@example.com">{{ __('cliente') }}</a> ·
      <a href="#" data-demo="youssef.atelier@example.com">{{ __('vendeur') }}</a>
    </p>
  </div>
</div>
@endsection