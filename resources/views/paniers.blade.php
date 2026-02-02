
 @extends('layouts.pagePrincipale')
@section('content')
<link rel="stylesheet" href="{{ asset('css/panier.css') }}">

<h1 class="titre-panier">Shopping Cart</h1>
<div class="all-cart">

        <div class="cart">
            <div class="cart-header">
                <span>produit</span>
                <span>Quantité</span>
                <span>Total</span>
                <span>Action</span>
            </div>

            @foreach($paniers as $prod)
            <div class="cart-item">

                <div class="item-info">
                    <img src="{{asset('storage/photos/'.$prod->image)}}" alt="">
                    <div>
                        <h3>{{ $prod->nom }}</h3>
                        <p class="sub-info">Set : Default</p>
                    </div>
                </div>

                <div class="quantity">
                    <form action="{{route('panier.decrement',$prod->id)}}" method="post">
                        @csrf
                        <button class="qty-btn">−</button>
                    </form>

                    <span class="qty-number">{{ $prod->quantite }}</span>

                    <form action="{{route('panier.increment',$prod->id)}}" method="post">
                        @csrf
                        <button class="qty-btn">+</button>
                    </form>
                </div>

                <div class="price">{{ $prod->prix * $prod->quantite }} </div>

                <div class="remove">
                    <form action="{{ route('panier.suprimer', $prod->panier_id) }}" method="POST">
                        @csrf
                        <button class="delete-btn">🗑</button>
                    </form>
                </div>

            </div>
            @endforeach
        </div>

        <div class="recap">
            <h5>récapitulatif</h5>
            <label for="">code promotion *</label><br>
            <div class="promo">
                <input type="text" name="" id="" placeholder="code promotion"  >
                <a href="">valider</a>
            </div>
            <div class="livraison">
                <p>livraison</p>
                <p>gratuite</p>
            </div>
            <hr>
            <div class="total">
                <p>total</p>
                <p>{{$total}}</p>
            </div>
            <form action="{{route('payement.index')}}" method="GET">
                <button type="submit" >valider mon panier</button>
            </form>
        </div>
</div>
@endsection
