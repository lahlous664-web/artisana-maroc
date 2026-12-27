@extends('layouts.app')
@section('content')
@php($pageTitle = __('Centre d\'assistance — Espace vendeur'))

<div class="seller-layout">
  @include('partials.seller-nav', ['active' => 'assistance'])
  <div class="seller-main">
    <h1>{{ __('Centre d\'assistance') }}</h1>
    <p class="welcome-sub">{{ __('Les réponses aux questions les plus fréquentes.') }}</p>

    <div class="card card-pad" style="max-width:780px">
      @foreach ($faqs as $i => $faq)
        <details {{ $i === 0 ? 'open' : '' }} style="padding:14px 0;border-bottom:1px solid var(--border)">
          <summary style="font-weight:600;cursor:pointer">{{ $faq[0] }}</summary>
          <p class="muted" style="margin:10px 0 0">{{ $faq[1] }}</p>
        </details>
      @endforeach
    </div>

    <div class="tip-card mt-3" style="max-width:780px">
      <h3>{!! svg_icon('mail', 18) !!} {{ __('Besoin d\'aide supplémentaire ?') }}</h3>
      <p style="margin:0;color:var(--ink-soft);font-size:.92rem">{!! __('Écrivez-nous à :a, nous répondons sous 24h.', ['a' => '<a href="mailto:bonjour@artisana.ma">bonjour@artisana.ma</a>']) !!}</p>
    </div>
  </div>
</div>
@endsection