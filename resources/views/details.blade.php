@extends('layouts.pagePrincipale')
@section('content')
<link rel="stylesheet" href="{{ asset('css/details.css') }}">

<div class="back-title">
<h1>detaille de produit</h1>
</div>
<div class="allDetails">
    <div class="left">
    <div class="gallery-image">
        <div class="gallery">
            @foreach($produits->photos as $photo)
                <img 
                    src="{{ asset('storage/photos/'.$photo->photo) }}"
                    class="thumb"
                    onclick="changeImg(this)"
                >
            @endforeach
        </div>

        <div class="image-principal">
            <img 
                src="{{ asset('storage/photos/'.$produits->image) }}"
                id="mainImage"
                alt="Produit"
            >
        </div>

    </div>

</div>



    <div class="right">
        <a href="{{ url('/') }}"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-short" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5" class="svg_back"/>
            </svg>retour à la liste des produits</a>
            <br><hr>
        <p class="nom">{{$produits->nom }}</p>
        <div class="classement"><p>⭐⭐⭐⭐⭐</p> <p class="num">4/5</p></div>
        <p class="desc">description {{$produits->description}}</p>
        <h6>Caractéristiques spéciales</h6>
            <div class="caracteristique">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" class="svg_check" aria-hidden="true">
                    <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                </svg>
                <p>Résistance à l’eau / poussière (IP67 / IP68)</p>
            </div>
            <div class="caracteristique">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" class="svg_check" aria-hidden="true">
                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                </svg>
                <p>Charge rapide</p>
            </div>
            <br>

        <div class="qte">
            <form action="{{route('detail.decrement',$produits->id)}}" method="post">
                @csrf
                <button class="moins">-1</button>
            </form>
            <div>
                <div class="num">{{$quantite}}</div>
            </div>
            <form action="{{route('detail.increment',$produits->id)}}" method="post">
                @csrf
                <button class="plus">+1</button>
            </form>
        </div>
        <br>
        <div class="price_panier">
            <div class="argent"><p class="prix"> {{ $produits->prix }} MAD</p>
            <p class="ancprix">{{ $produits->ancien_prix }} MAD</p>
            </div>
           <form method="POST" action="{{ route('panier.ajouter', $produits->id) }}">
                @csrf
                <input type="hidden" name="quantite" value="{{ $quantite }}">
                <button class="panier">Ajouter au panier</button>
            </form>

        </div>
    </div>
</div>
    <div class="all_articles">
        <h3>Articles similaires</h3>
        <svg id="scrollRight" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
        </svg>
    </div>
    <br>
    <div class="articles" id="articlesContainer">
        @foreach($similaires as $item)
        <div class="item">
            <img src="{{ asset('storage/photos/'.$item->image) }}">
            <h5>{{ $item->nom }}</h5>
            <p>{{ $item->prix }} MAD</p>
            <a href="{{ url('/details/'.$item->id) }}">voire détail</a>
        </div>
        @endforeach
    </div>

    <div class="title_comment">
        <h3>Avis clients</h3>
        <svg id="scrollComment" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
        </svg>
    </div>
    <div class="all_comment" id="all_comment">
        @foreach($comments as $com)
        <div class="card">
                   <div class="card-header">
                        <div class="avatar">
                            <img src="{{ asset('storage/' . $com->image) }}" alt="">
                        </div>

                        <div class="stars">
                            {{ str_repeat('★', $com->note) }}
                            <span>{{ $com->note }}/5</span>
                        </div>
                    </div>

                    <h4 class="username">{{ $com->name }}</h4>
                    <p class="comment-text">{{ $com->contenu }}</p>
        </div>
        @endforeach
    </div>
 <!-- Bouton ouvrir modal -->
            <button class="open-modal-btn" id="openModal">
                + Ajouter un commentaire
            </button>

            <!-- MODAL COMMENTAIRE GLOBAL -->
<div class="comment-modal-overlay" id="commentModal">
    <div class="comment-modal">
        <span class="comment-close" id="closeModal">&times;</span>

        <h3>Ajouter un avis</h3>

        <form id="commentForm" method="POST" action="{{ route('comment.ajouter', $produits->id) }}">
            @csrf
            <label>Note</label>
            <select name="note">
                <option value="5">★★★★★</option>
                <option value="4">★★★★</option>
                <option value="3">★★★</option>
                <option value="2">★★</option>
                <option value="1">★</option>
            </select>

            <label>Commentaire</label>
            <textarea name="text" placeholder="Écrire votre avis..."></textarea>

            <button type="submit" class="submit-btn">Envoyer</button>
        </form>
    </div>
</div>




    <script>
        document.getElementById("scrollRight").addEventListener("click", function () {
            const container = document.getElementById("articlesContainer");
            container.scrollLeft += 300;  
        });

        document.getElementById('scrollComment').addEventListener('click',function(){
            const scrol=document.getElementById('all_comment');
            scrol.scrollLeft +=300;
        });
    </script>
    <script>
        function changeImg(element){
            const mainImage=document.getElementById('mainImage');
            mainImage.src=element.src;
        }
    </script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('commentModal');
    const closeModal = document.getElementById('closeModal');

    document.getElementById('openModal').addEventListener('click', () => {
        modal.style.display = 'flex';
    });

    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

});
</script>




    
@endsection