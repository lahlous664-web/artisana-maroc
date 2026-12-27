@extends('layouts.app')
@section('content')
@php($pageTitle = ($artisan->workshop_name ?: $artisan->full_name) . ' — Artisana Maroc')
@php($bannerColor = $artisan->theme_color ?: '#6B2D38')

<div class="profile-banner" @if (!$artisan->banner_url) style="background:{{ $bannerColor }}" @endif>
  @if ($artisan->banner_url)
    <img src="{{ product_image($artisan->banner_url, $artisan->workshop_name ?: $artisan->full_name) }}" alt="" />
  @endif
</div>
<div class="container">
  <div class="profile-head">
    <img class="profile-avatar" src="{{ product_image($artisan->avatar_url, $artisan->full_name) }}" alt="" />
    <div class="profile-title" style="padding-bottom:8px">
      <h1>{{ $artisan->workshop_name ? $artisan->workshop_name . ' — ' . $artisan->full_name : $artisan->full_name }}</h1>
      <div class="spec">{{ $artisan->specialty ?: __('Artisanat marocain') }} · {{ translate_option('cities', $artisan->city) }}, {{ __('Maroc') }}</div>
      @if ($artisan->is_verified)
        <span class="verified mt-1">{!! svg_icon('verified', 17) !!} {{ __('Profil vérifié') }}</span>
      @endif
    </div>
  </div>

  <div class="profile-body">
    <div>
      <div class="card card-pad mb-3">
        <h2 style="font-size:1.4rem">{{ __('À propos de l\'atelier') }}</h2>
        <p class="muted" style="margin:0">{!! nl2br(e($artisan->bio ?: __("Cet artisan n'a pas encore rédigé de description."))) !!}</p>
      </div>

      <h2 style="font-size:1.5rem;margin-bottom:18px">{{ __('Mes créations') }} <span class="muted" style="font-size:1rem">({{ $products->count() }})</span></h2>
      @include('partials.product-grid', ['products' => $products])
    </div>

    <aside class="card card-pad">
      <h3 style="font-size:1.2rem">{{ __('Coordonnées') }}</h3>
      <ul class="info-list mt-2">
        <li><span class="ic">{!! svg_icon('user', 20) !!}</span>
          <div><div class="k">{{ __('Artisan') }}</div><div class="v">{{ $artisan->full_name }}</div></div></li>
        <li><span class="ic">{!! svg_icon('pin', 20) !!}</span>
          <div><div class="k">{{ __('Ville') }}</div><div class="v">{{ translate_option('cities', $artisan->city) }}, {{ __('Maroc') }}</div></div></li>
        <li><span class="ic">{!! svg_icon('phone', 20) !!}</span>
          <div><div class="k">{{ __('Téléphone') }}</div><div class="v">{{ $artisan->phone ?: '—' }}</div></div></li>
        <li><span class="ic">{!! svg_icon('mail', 20) !!}</span>
          <div><div class="k">{{ __('E-mail') }}</div><div class="v">{{ $artisan->email }}</div></div></li>
      </ul>
      <a href="{{ route('explorer', ['q' => $artisan->city]) }}" class="btn btn-primary btn-block mt-3">{!! svg_icon('search', 18) !!} {{ __('Voir les créations de la ville') }}</a>
    </aside>
  </div>
</div>
@endsection