@extends('layouts.pagePrincipale')
@section('content')
<h1>liste des produits</h1>
    <div class="container py-5">
        <div class="row gy-4 gx-4">
            @foreach($produits as $prod)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex">
                    <div class="card w-100 shadow-sm">
                        <img src="{{ $prod->id_image }}" class="card-img-top" alt="Image du produit">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $prod->nom }}</h5>
                            <p class="card-text fw-bold text-primary">{{ $prod->prix }} MAD</p>
                            <a href="{{route('details', ['id' => $prod->id])}}" class="btn btn-outline-primary btn-sm">Afficher détails</a>
                            <form action="{{ route('favoris.suprimer', $prod->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-danger btn-sm">Retirer au favoris</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
@endsection



