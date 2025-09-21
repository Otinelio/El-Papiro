@extends('layouts.user')

@section('titre')
    Favoris | El-Papiro
@endsection

@section('favoris')
    active
@endsection

@section('beta')
    {{ $totalProduitPanier > 0 ? 'badge' : '' }}
@endsection

@section('alpha')
    {{ $totalProduitPanier > 0 ? $totalProduitPanier : null }}
@endsection

@section('main')
    <main>
        <section id="boutique1" class="mb-5 pb-5">
            <div class="banner ">
                <div class="banner-over pt-lg-3 pb-lg-2 px-lg-0 px-2">
                    <div class="banner-texte container pt-5 my-5">
                        <div class="row">
                            <h1 class="text-center fw-bold">Favoris</h1>
                            <p class="fs-4">
                                <a href="{{ route('user.index') }}" style="color: var(--color-jaune);">Accueil</a>
                                <span style="color: #3d3838;">/</span>
                                <span>Favoris</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="favoris">
            <div class="container">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="row mb-3">
                    @if(isset($totalProduitFavoris) && $totalProduitFavoris > 0)
                        <div class="col-12 mb-3">
                            <form action="{{ route('favoris.clear') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">Vider mes favoris</button>
                            </form>
                        </div>
                    @endif
                </div>

                {{-- <div class="row py-5 px-lg-0 px-2 gy-5">
                    @forelse($items as $favori)
                    @php $item = $favori->produit; @endphp
                    <a href="{{ route('user.detailboutique', $item->slug) }}" class="col-lg-3 col-md-4 col-6 favaff">
                        <div class="card h-100">
                            <div class="image-container">
                                <img src="{{ asset('assets/produits/' . $item->image) }}" alt="" class="card-img-top">

                                <div class="price">{{ number_format($item->prix) }} FCFA</div>
                            </div>

                            <style>
                                .favorite {
                                    cursor: pointer;
                                    display: inline-flex;
                                    align-items: center;
                                }

                                .favorite input {
                                    display: none;
                                    /* on cache le vrai checkbox */
                                }

                                .favorite svg {
                                    width: 28px;
                                    height: 28px;
                                    fill: #333 !important;
                                    /* couleur par défaut */
                                    transition: fill 0.3s ease, transform 0.2s ease;
                                }

                                .favorite input:checked+svg {
                                    fill: #e74c3c !important;
                                    /* rouge quand coché */
                                    transform: scale(1.2);
                                }
                            </style>
                            <form method="POST" action="{{ route('favoris.toggle', $item->id) }}" style="display:inline">
                                @csrf
                                <label class="favorite">
                                    <input type="checkbox" onchange="this.form.submit()" {{ in_array($item->id, $favorisIds
                                    ?? []) ? 'checked' : '' }}>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path
                                            d="M12 20a1 1 0 0 1-.437-.1C11.214 19.73 3 15.671 3 9a5 5 0 0 1 8.535-3.536l.465.465.465-.465A5 5 0 0 1 21 9c0 6.646-8.212 10.728-8.562 10.9A1 1 0 0 1 12 20z">
                                        </path>
                                    </svg>
                                </label>
                            </form>

                            <div class="content">
                                <div class="brand">{{ $item->name }}</div>
                                <div class="product-name">{{ $item->categorie->name }}</div>
                                <p class=""><span>{{ $item->description }}</span> <a
                                        href="{{ route('user.detailboutique', $item->slug) }}">Détails</a></p>

                            </div>

                            <div class="button-container mt-auto">
                                <button class="buy-button button" form="buy-form-{{ $item->id }}">Buy
                                    Now</button>
                                <form id="buy-form-{{ $item->id }}"
                                    action="{{ route('panier.add', ['produit' => $item->id]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="produit_id" value="{{ $item->id }}">
                                    <input type="hidden" name="quantite" value="1" min="1">
                                    <input type="hidden" name="redirect_to" value="panier">
                                </form>
                                <form action="{{ route('panier.add', ['produit' => $item->id]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="produit_id" value="{{ $item->id }}">
                                    <input type="hidden" name="quantite" value="1" min="1">
                                    <button type="submit" class="cart-button button">
                                        <i class="bi bi-cart-plus-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </div>



                    </a>
                    @empty
                    <div class="col-12">
                        <p>Aucun produit en favoris.</p>
                    </div>
                    @endforelse
                </div> --}}



            </div>
        </section>
        <section id="selection">

            <div class="container pb-5 carousel-container">
                <div class="row px-lg-0 px-2 gy-5">

                    @forelse($items as $favori)
                        @php $item = $favori->produit; @endphp
                        <a href="{{ route('user.detailboutique', $item->slug) }}"
                            class="col-lg-2 col-md-4 col-6 text-decoration-none">
                            <div class="card h-100">
                                <div class="image-container">
                                    <img src="{{ asset('assets/produits/' . $item->image) }}" alt="" class="card-img-top">

                                    <div class="price">{{ number_format($item->prix) }} FCFA</div>
                                </div>

                                <style>
                                    .favorite {
                                        cursor: pointer;
                                        display: inline-flex;
                                        align-items: center;
                                    }

                                    .favorite input {
                                        display: none;
                                        /* on cache le vrai checkbox */
                                    }

                                    .favorite svg {
                                        width: 28px;
                                        height: 28px;
                                        fill: #333 !important;
                                        /* couleur par défaut */
                                        transition: fill 0.3s ease, transform 0.2s ease;
                                    }

                                    .favorite input:checked+svg {
                                        fill: #e74c3c !important;
                                        /* rouge quand coché */
                                        transform: scale(1.2);
                                    }
                                </style>
                                <form method="POST" action="{{ route('favoris.toggle', $item->id) }}" style="display:inline">
                                @csrf
                                <label class="favorite">
                                    <input type="checkbox" onchange="this.form.submit()" {{ in_array($item->id, $favorisIds
                                    ?? []) ? 'checked' : '' }}>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path
                                            d="M12 20a1 1 0 0 1-.437-.1C11.214 19.73 3 15.671 3 9a5 5 0 0 1 8.535-3.536l.465.465.465-.465A5 5 0 0 1 21 9c0 6.646-8.212 10.728-8.562 10.9A1 1 0 0 1 12 20z">
                                        </path>
                                    </svg>
                                </label>
                            </form>

                                <div class="content">
                                    <div class="brand">{{ $item->name }}</div>
                                    <div class="product-name">{{ $item->categorie->name }}</div>
                                    {{-- <p class=""><span>{{ $item->description }}</span> <a
                                            href="{{ route('user.detailboutique', $item->slug) }}">Détails</a></p> --}}

                                </div>

                                <div class="button-container mt-auto">
                                    <button class="buy-button button" form="buy-form-{{ $item->id }}">Acheter</button>
                                    <form id="buy-form-{{ $item->id }}"
                                        action="{{ route('panier.add', ['produit' => $item->id]) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="produit_id" value="{{ $item->id }}">
                                        <input type="hidden" name="quantite" value="1" min="1">
                                        <input type="hidden" name="redirect_to" value="panier">
                                    </form>
                                    <form action="{{ route('panier.add', ['produit' => $item->id]) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="produit_id" value="{{ $item->id }}">
                                        <input type="hidden" name="quantite" value="1" min="1">
                                        <button type="submit" class="cart-button button">
                                            <i class="bi bi-cart-plus-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>



                        </a>
                    @empty
                        <div class="col-12">
                            <p>Aucun produit en favoris.</p>
                        </div>
                    @endforelse

                </div>


            </div>
        </section>
    </main>

@endsection