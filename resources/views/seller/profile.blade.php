@extends('layouts.app')
@section('content')
@php($pageTitle = __('Mon profil — Espace vendeur'))

<div class="seller-layout">
  @include('partials.seller-nav', ['active' => 'profil'])
  <div class="seller-main">
    <h1>{{ __('Mon profil') }}</h1>
    <p class="welcome-sub">{{ __('Ces informations apparaissent sur votre page publique.') }}</p>

    @if ($errors->any())
      <div class="card card-pad mb-3" style="border-color:#E7C9CD;background:#FDF3F4">
        <ul style="margin:0;padding-left:18px;color:var(--danger)">
          @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
      </div>
    @endif

    <form class="card card-pad" method="post" action="{{ route('seller.profile.update') }}" enctype="multipart/form-data" style="max-width:760px">
      @csrf
      @method('PUT')

      <div class="row mb-3" style="align-items:flex-start;gap:20px;flex-wrap:wrap">
        <div>
          <img id="avatar-preview" src="{{ product_image($user->avatar_url, $user->full_name) }}" alt="" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid var(--border)" />
          <div class="field" style="margin-top:8px;margin-bottom:0">
            <label class="btn btn-outline btn-sm" for="avatar" style="display:inline-block;cursor:pointer">{!! svg_icon('upload', 15) !!} {{ __('Avatar') }}</label>
            <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp" hidden />
          </div>
        </div>
        <div style="flex:1;min-width:220px">
          <label style="font-weight:600;font-size:.9rem;display:block;margin-bottom:7px">{{ __('Bannière de couverture') }}</label>
          <div id="banner-preview" style="height:110px;border-radius:12px;overflow:hidden;border:1px solid var(--border);background:{{ $user->theme_color ?: '#6B2D38' }};background-size:cover;background-position:center">
            @if ($user->banner_url)
              <img src="{{ product_image($user->banner_url, $user->workshop_name ?: $user->full_name) }}" alt="" style="width:100%;height:100%;object-fit:cover" />
            @endif
          </div>
          <div class="row mt-1" style="gap:10px;flex-wrap:wrap">
            <label class="btn btn-outline btn-sm" for="banner" style="display:inline-block;cursor:pointer">{!! svg_icon('upload', 15) !!} {{ __('Bannière') }}</label>
            <input type="file" id="banner" name="banner" accept="image/jpeg,image/png,image/webp" hidden />
            <label class="row" style="gap:8px;align-items:center;font-size:.85rem;color:var(--ink-soft)">
              {{ __('Couleur') }}
              <input type="color" id="theme_color" name="theme_color" value="{{ $user->theme_color ?: '#6B2D38' }}" style="width:44px;height:32px;border:1px solid var(--border-strong);border-radius:8px;background:var(--white);cursor:pointer" />
            </label>
          </div>
        </div>
      </div>

      <div class="field"><label for="workshop_name">{{ __('Nom de l\'atelier') }}</label>
        <input class="input" id="workshop_name" name="workshop_name" placeholder="{{ __('Atelier de cuir — Youssef') }}" value="{{ old('workshop_name', $user->workshop_name) }}" /></div>

      <div class="form-grid-2">
        <div class="field"><label for="specialty">{{ __('Spécialité') }}</label>
          <input class="input" id="specialty" name="specialty" placeholder="{{ __('Maroquinerie artisanale') }}" value="{{ old('specialty', $user->specialty) }}" /></div>
        <div class="field"><label for="city">{{ __('Ville') }}</label>
          <input class="input" id="city" name="city" placeholder="{{ __('Fès') }}" value="{{ old('city', $user->city) }}" /></div>
      </div>

      <div class="form-grid-2">
        <div class="field"><label for="full_name">{{ __('Nom complet') }}</label>
          <input class="input" id="full_name" name="full_name" value="{{ old('full_name', $user->full_name) }}" required /></div>
        <div class="field"><label for="phone">{{ __('Téléphone') }}</label>
          <input class="input" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" /></div>
      </div>

      <div class="field"><label for="email">{{ __('E-mail') }}</label>
        <input class="input" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required /></div>

      <div class="field"><label for="bio">{{ __('À propos de l\'atelier') }}</label>
        <textarea class="textarea" id="bio" name="bio">{{ old('bio', $user->bio) }}</textarea></div>

      <div class="row">
        <button class="btn btn-primary" type="submit">{!! svg_icon('check', 18) !!} {{ __('Enregistrer') }}</button>
        <a href="{{ route('artisan.show', $user) }}" target="_blank" rel="noopener" class="btn btn-outline">{{ __('Voir ma page publique') }}</a>
      </div>
    </form>
  </div>
</div>
@endsection