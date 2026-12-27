@extends('layouts.app')
@section('content')
@php($pageTitle = __('Mon compte — Artisana Maroc'))

<div class="container">
  <div class="account-head">
    <img class="avatar" src="{{ product_image($user->avatar_url, $user->full_name) }}" alt="" />
    <div>
      <h1>{{ $user->full_name }}</h1>
      <p>{{ __('Cliente depuis') }} {{ member_since($user->created_at) }}</p>
    </div>
  </div>

  <form method="post" action="{{ route('client.update') }}">
    @csrf
    @method('PUT')
    <div class="account-grid">
      <div>
        <div class="card card-pad mb-3">
          <h3 style="font-size:1.25rem">{{ __('Informations personnelles') }}</h3>
          <div class="form-grid-2">
            <div class="field"><label for="full_name">{{ __('Nom complet') }}</label>
              <input class="input" id="full_name" name="full_name" value="{{ $user->full_name }}" required /></div>
            <div class="field"><label for="phone">{{ __('Téléphone') }}</label>
              <input class="input" id="phone" name="phone" value="{{ $user->phone }}" /></div>
            <div class="field"><label for="email">{{ __('E-mail') }}</label>
              <input class="input" id="email" name="email" type="email" value="{{ $user->email }}" required /></div>
            <div class="field"><label for="city">{{ __('Ville') }}</label>
              <input class="input" id="city" name="city" value="{{ $user->city }}" /></div>
          </div>
          <div class="field mb-0"><label for="bio">{{ __('À propos') }}</label>
            <textarea class="textarea" id="bio" name="bio" placeholder="{{ __('Quelques mots sur vous…') }}">{{ $user->bio }}</textarea></div>
        </div>

        <div class="card card-pad">
          <h3 style="font-size:1.25rem">{{ __('Mes préférences') }}</h3>
          <div class="row between mt-2" style="padding-bottom:16px;border-bottom:1px dashed var(--border)">
            <div>
              <div style="font-weight:600">{{ __('Lettre d\'information') }}</div>
              <div class="muted" style="font-size:.86rem">{{ __('Recevoir les nouveautés et les sélections d\'artisans.') }}</div>
            </div>
            <label class="toggle">
              <input type="checkbox" name="newsletter" id="newsletter" {{ $user->newsletter_opt_in ? 'checked' : '' }} />
              <span class="track"></span>
            </label>
          </div>
          <div class="mt-2">
            <div style="font-weight:600;margin-bottom:10px">{{ __('Catégories favorites') }}</div>
            <div class="chips">
              @foreach ($categories as $category)
                <label class="chip {{ in_array($category, $favorites, true) ? '' : 'off' }}" data-chip>
                  <input type="checkbox" name="favorites[]" value="{{ $category }}" {{ in_array($category, $favorites, true) ? 'checked' : '' }} hidden />
                  {{ translate_option('categories', $category) }}
                </label>
              @endforeach
            </div>
          </div>
        </div>
      </div>

      <aside>
        <div class="cta-card">
          <h3>{{ __('Prêt à trouver votre coup de cœur ?') }}</h3>
          <p>{{ __('Explorez des centaines de créations façonnées à la main.') }}</p>
          <a href="{{ route('explorer') }}" class="btn btn-primary">{!! svg_icon('search', 18) !!} {{ __('Explorer les produits') }}</a>
        </div>

        <div class="card card-pad mt-3">
          <button class="btn btn-primary btn-block" type="submit">{!! svg_icon('check', 18) !!} {{ __('Enregistrer les modifications') }}</button>
          <a href="{{ route('logout') }}" class="btn btn-ghost btn-block mt-2"
             onclick="event.preventDefault();this.closest('div').querySelector('#logout-form').submit();">
            {{ __('Se déconnecter') }}
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="post" style="display:none">@csrf</form>
        </div>
      </aside>
    </div>
  </form>
</div>
@endsection