@extends('layouts.pagePrincipale')
@section('content')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">


    <!-- partie background -->
    <div class="hero">
        <div class="slides">
            <span></span><span></span><span></span>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Découvrez Nos Produits</h1>
            <p>Des offres exceptionnelles et des nouveautés chaque jour. Profitez de nos meilleurs deals !</p>
            <button class="hero-btn">Voir la boutique</button>
        </div>
    </div>

    <!-- affichage des produits -->
    <div class="container">
        <div class="row gy-4 gx-4">

            <section class="about-section">
                <div class="about-container">
                    <div class="about-image">
                        <!-- <img src="https://static.wixstatic.com/media/c837a6_42dd66a436e846648736f4bc9546bf14~mv2.png" alt="À propos de notre boutique"> -->
                         <img src="https://www.itmag-dz.com/wp-content/uploads/2025/01/brouillon-auto.webp" alt="">
                    </div>

                    <div class="about-content">
                        <h2>À propos de notre boutique</h2>
                        <p>
                            Nous sommes une boutique spécialisée dans les produits électroniques de haute qualité.
                            Notre mission est de vous offrir les dernières technologies aux meilleurs prix,
                            avec un service client fiable et une expérience d’achat sécurisée.
                        </p>
                        <p>
                            Smartphones, ordinateurs, accessoires et gadgets innovants : nous sélectionnons
                            soigneusement chaque produit pour garantir performance, durabilité et satisfaction.
                        </p>
                        <a href="#" class="about-btn">En savoir plus</a>
                        </div>
                    </div>
            </section>

            <!-- @foreach($produits as $prod) 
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
                        <img src="{{ $prod->image }}"  alt="Image du produit">
                    </div>
                    <div class="titre-liste">
                        <h5>{{ $prod->nom }}</h5>
                    </div>
                    <div class="prix">
                        <p class="prix-act">{{ $prod->prix }} MAD</p><p class="prix_anc"> {{$prod->ancien_prix}}MAD  </p>
                    </div> 
                </div> 
            @endforeach  -->
        </div>
</div>
    <!-- la partie des catégories -->
    <!-- <div class="catImages1">
        <div class="cat1">
            <p>phones</p>
        </div>
        <div class="cat2">
            <p>camputer</p>
        </div>
    </div> -->
    <!-- <div class="cartImages2">
        <div class="cat3">
            <p>tablette</p>
        </div>
        <div class="cat4">
            <p>clavier</p>
        </div>
    </div> -->

    <div class="allcategory">
        <h1 class="titre-category">all categories</h1>
        <div class="lignecategory1">
            <div class="cart casque">
                <p>casque</p>
                <a href="{{route('shop.affichage')}}" class="cart-btn" >see products</a>
            </div>
            <div class="cart clavier">
                <p>clavier</p>
                <a href="{{route('shop.affichage')}}" class="cart-btn" >see products</a>
            </div>
            <div class="cartlong laptop">
                <p>laptop</p>
                <a href="{{route('shop.affichage')}}" class="cart-btn" >see products</a>
            </div>
        </div>
        <div class="lignecategory2">
             <div class="cartlong phone">
                <p>phone</p>
                <a href="{{route('shop.affichage')}}" class="cart-btn" >see products</a>
            </div>
            <div class="cart souris">
                <p>souris</p>
                <a href="{{route('shop.affichage')}}" class="cart-btn" >see products</a>
            </div>
            <div class="cart tablette">
                <p>tablette</p>
                <a href="{{route('shop.affichage')}}" class="cart-btn" >see products</a>
            </div>
        </div>
    </div>



<!-- MEILLEURE VENTE -->
        <section class="best-seller">
            <h2 class="section-title">Meilleures ventes</h2>

            <div class="best-seller-grid">
                @foreach($produits as $prod)
                    <div class="product-card">
                        <div class="product-image">
                            <img src="{{ asset('storage/photos/'.$prod->image) }}" alt="{{ $prod->nom }}">
                        </div>

                        <div class="product-info">
                            <h5 class="product-title">{{ $prod->nom }}</h5>

                            <div class="product-price">
                                <span class="price-current">{{ $prod->prix }} MAD</span>
                                @if($prod->ancien_prix)
                                    <span class="price-old">{{ $prod->ancien_prix }} MAD</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="see-all">
                <a href="{{route('shop.affichage')}}" class="see-all-btn">Voir tout</a>
            </div>
        </section>


        <!-- AFFICHE DE PROMOTION -->
        <section class="fiche-promo">
            <div class="promo-image">
                <img src="https://static.wixstatic.com/media/c837a6_42dd66a436e846648736f4bc9546bf14~mv2.png" alt="Promotion tablette">
                <div class="promo-badge">
                    Meilleurs<br>prix
                </div>
            </div>

            <div class="promo-content">
                <h4>Économisez jusqu’à<br>
                <span>150 €</span></h4>
                <p class="promo-desc">
                    sur une sélection de <br>
                    tablettes et portables
                </p>
                <p class="promo-note">Offre soumise à conditions</p>

                <a href="#" class="promo-btn">Acheter</a>
            </div>
        </section>


        <!-- livraison -->
         <div class="livraison">
            <div class="content-livraison">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path d="M280 80C266.7 80 256 90.7 256 104C256 117.3 266.7 128 280 128L336.6 128L359.1 176.7L264 248C230.6 222.9 189 208 144 208L88 208C74.7 208 64 218.7 64 232C64 245.3 74.7 256 88 256L144 256C222.5 256 287.2 315.6 295.2 392L269.8 392C258.6 332.8 206.5 288 144 288C73.3 288 16 345.3 16 416C16 486.7 73.3 544 144 544C206.5 544 258.5 499.2 269.8 440L320 440C333.3 440 344 429.3 344 416L344 393.5C344 348.4 369.7 308.1 409.5 285.8L421.6 311.9C389.2 335.1 368.1 373.1 368.1 416C368.1 486.7 425.4 544 496.1 544C566.8 544 624.1 486.7 624.1 416C624.1 345.3 566.8 288 496.1 288C485.4 288 475.1 289.3 465.2 291.8L433.8 224L488 224C501.3 224 512 213.3 512 200L512 152C512 138.7 501.3 128 488 128L434.7 128C427.8 128 421 130.2 415.5 134.4L398.4 147.2L373.8 93.9C369.9 85.4 361.4 80 352 80L280 80zM445.8 364.4L474.2 426C479.8 438 494 443.3 506 437.7C518 432.1 523.3 417.9 517.7 405.9L489.2 344.3C491.4 344.1 493.6 344 495.9 344C535.7 344 567.9 376.2 567.9 416C567.9 455.8 535.7 488 495.9 488C456.1 488 423.9 455.8 423.9 416C423.9 395.8 432.2 377.5 445.7 364.4zM144 488C104.2 488 72 455.8 72 416C72 376.2 104.2 344 144 344C175.3 344 202 364 211.9 392L144 392C130.7 392 120 402.7 120 416C120 429.3 130.7 440 144 440L211.9 440C202 468 175.3 488 144 488z"/></svg>
                <p>livraison à <br/> domocile</p>
            </div>

            <div class="content-livraison">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M434.8 70.1c14.3 10.4 17.5 30.4 7.1 44.7l-256 352c-5.5 7.6-14 12.3-23.4 13.1s-18.5-2.7-25.1-9.3l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l101.5 101.5 234-321.7c10.4-14.3 30.4-17.5 44.7-7.1z"/></svg>                
                <p>livraison gratuite <br/> dès 50 € d’achat</p>
            </div>

            <div class="content-livraison">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path d="M392 176L248 176L210.7 101.5C208.9 97.9 208 93.9 208 89.9C208 75.6 219.6 64 233.9 64L406.1 64C420.4 64 432 75.6 432 89.9C432 93.9 431.1 97.9 429.3 101.5L392 176zM233.6 224L406.4 224L455.1 264.6C521.6 320 560 402 560 488.5C560 536.8 520.8 576 472.5 576L167.4 576C119.2 576 80 536.8 80 488.5C80 402 118.4 320 184.9 264.6L233.6 224zM324 288C313 288 304 297 304 308L304 312C275.2 312.3 252 335.7 252 364.5C252 390.2 270.5 412.1 295.9 416.3L337.6 423.3C343.6 424.3 348 429.5 348 435.6C348 442.5 342.4 448.1 335.5 448.1L280 448C269 448 260 457 260 468C260 479 269 488 280 488L304 488L304 492C304 503 313 512 324 512C335 512 344 503 344 492L344 487.3C369 483.2 388 461.6 388 435.5C388 409.8 369.5 387.9 344.1 383.7L302.4 376.7C296.4 375.7 292 370.5 292 364.4C292 357.5 297.6 351.9 304.5 351.9L352 351.9C363 351.9 372 342.9 372 331.9C372 320.9 363 311.9 352 311.9L344 311.9L344 307.9C344 296.9 335 287.9 324 287.9z"/></svg>               
                <p>Meilleurs prix <br/> garantis</p>
            </div>

            <div class="content-livraison">
               <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path d="M320 64C461.4 64 576 178.6 576 320C576 461.4 461.4 576 320 576C178.6 576 64 461.4 64 320C64 178.6 178.6 64 320 64zM296 184L296 320C296 328 300 335.5 306.7 340L402.7 404C413.7 411.4 428.6 408.4 436 397.3C443.4 386.2 440.4 371.4 429.3 364L344 307.2L344 184C344 170.7 333.3 160 320 160C306.7 160 296 170.7 296 184z"/></svg>   
                <p>Service <br/> disponible 24/7</p>
            </div>
         </div>


        <div class="two-picture">
            <div class="picture1">
                <p class="label">Offres spéciales</p>
                <h3>30 % de <br> réduction</h3>
                <p class="desc">Sur une sélection de smartphones</p>
                <button class="picture-btn">Acheter</button>
            </div>

            <div class="picture2">
                <p class="label">Nouveau</p>
                <h3>Emportez <br> votre musique <br> partout</h3>
                <p class="desc">Meilleures marques de casques</p>
                <button class="picture-btn">Acheter</button>
            </div>
        </div>


    </div>
    </div>
    
     

        
    
    


@endsection
