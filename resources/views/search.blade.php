@extends('layouts.pagePrincipale')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/search.css') }}">
<!-- <div class="row">
        @foreach($produits as $prod)
            <div class="col-3">
                <div class="card p-2">
                    <img src="{{ asset('storage/photos/'.$prod->image) }}" class="card-img-top">
                    <h5>{{ $prod->nom }}</h5>
                    <p>{{ $prod->prix }} MAD</p>
                </div>
            </div>
        @endforeach
    </div> -->


                <div class="all-liste">
            @foreach($produits as $prod) 
                  <div class="liste">
                    @auth
                    <div class="icon">
                        <a href="{{route('details', ['id' => $prod->id])}}"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                            </svg></a>
                            <form action="{{ route('panier.ajouter', $prod->id) }}" method="POST">
                                @csrf
                                <button> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                                    <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                                    </svg> 
                                </button>
                            </form><hr>
                    </div>
                    @endauth 
                    <div class="img-list">
                        <img src="{{ asset('storage/photos/'.$prod->image) }}"  alt="Image du produit">
                    </div>
                    <div class="titre-liste">
                        <h5>{{ $prod->nom }}</h5>
                    </div>
                    <div class="prix">
                        <p class="prix-act">{{ $prod->prix }} MAD</p><p class="prix_anc"> {{$prod->ancien_prix}}MAD  </p>
                    </div> 
                </div> 
            @endforeach 
            </div>

@endsection
