@extends('layouts.app')
@section('content')
@php($pageTitle = __('Mes produits — Espace vendeur'))

<div class="seller-layout">
  @include('partials.seller-nav', ['active' => 'produits'])
  <div class="seller-main">
    <div class="row between wrap mb-2">
      <div>
        <h1 class="mb-0">{{ __('Mes produits') }}</h1>
        <p class="welcome-sub mb-0" style="margin-top:6px">{{ __('Gérez vos créations publiées.') }}</p>
      </div>
      <a href="{{ route('seller.create') }}" class="btn btn-primary">{!! svg_icon('plus', 18) !!} {{ __('Ajouter un produit') }}</a>
    </div>

    <div class="toolbar">
      <form class="nav-search" method="get" action="{{ route('seller.products') }}">
        @if ($cat !== '')
          <input type="hidden" name="cat" value="{{ $cat }}" />
        @endif
        <span class="icon">{!! svg_icon('search', 18) !!}</span>
        <input type="search" name="q" placeholder="{{ __('Rechercher un produit…') }}" value="{{ $q }}" />
        <button class="btn btn-primary btn-sm" type="submit">{{ __('Rechercher') }}</button>
      </form>
      <form method="get" action="{{ route('seller.products') }}">
        @if ($q !== '')
          <input type="hidden" name="q" value="{{ $q }}" />
        @endif
        <select class="select" name="cat" onchange="this.form.submit()" style="max-width:200px">
          <option value="">{{ __('Toutes les catégories') }}</option>
          @foreach ($categories as $category)
            <option value="{{ $category }}" {{ $cat === $category ? 'selected' : '' }}>{{ translate_option('categories', $category) }}</option>
          @endforeach
        </select>
      </form>
    </div>

    <div class="table-card">
      <div class="table-scroll">
        <table class="data">
          <thead><tr><th>{{ __('Produit') }}</th><th>{{ __('Catégorie') }}</th><th>{{ __('Prix') }}</th><th>{{ __('Statut') }}</th><th>{{ __('Actions') }}</th></tr></thead>
          <tbody>
            @forelse ($products as $product)
              <tr>
                <td><div class="prod-cell">
                  <img src="{{ product_image($product->image_url, $product->title) }}" alt="" />
                  <span>{{ $product->title }}</span>
                </div></td>
                <td>{{ translate_option('categories', $product->category->name ?? '—') }}</td>
                <td>{{ money($product->price_mad) }}</td>
                <td><span class="badge {{ $product->status === 'publié' ? 'badge-success' : 'badge-muted' }}">{{ translate_option('statuses', $product->status) }}</span></td>
                <td><div class="row-actions">
                  <a href="{{ route('seller.edit', $product) }}" class="btn btn-outline btn-sm">{!! svg_icon('edit', 15) !!} {{ __('Modifier') }}</a>
                  <form method="post" action="{{ route('seller.destroy', $product) }}"
                        onsubmit="return confirm('{{ __('Supprimer définitivement ce produit ?') }}')" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" type="submit">{!! svg_icon('trash', 15) !!} {{ __('Supprimer') }}</button>
                  </form>
                </div></td>
              </tr>
            @empty
              <tr><td colspan="5"><div class="empty" style="padding:40px 10px"><h3>{{ __('Aucun produit') }}</h3><p>{{ __('Ajoutez votre première création.') }}</p></div></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if ($products->hasPages())
        <div class="pagination">{{ $products->links() }}</div>
      @endif
    </div>
  </div>
</div>
@endsection