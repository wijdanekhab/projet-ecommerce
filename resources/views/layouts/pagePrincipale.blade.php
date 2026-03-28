<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>@yield('title', 'Gestion Produits')</title>
    <link rel="stylesheet" href="{{ asset('css/pagePrincipale.css') }}">

</head> 
<body>
    <nav class="navbar-custom">
    <div class="nav-left">
        <a class="logo" href="{{ url('/') }}">MyProducts</a>

        <button class="hamburger" id="hamburgerBtn">
            <i class="fa fa-bars"></i>
        </button>


        <a href="{{route('shop.affichage')}}">Shop</a>

<div class="nav-categories">
    <button class="cat-btn" id="catBtn">
        Catégories
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
            fill="currentColor" viewBox="0 0 16 16">
            <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
        </svg>
    </button>

    <div class="dropdown-menu" id="catDropdown">
        <a href="{{ route('product.filterCat', ['filterCat' => 2]) }}">Téléphones</a>
        <a href="{{ route('product.filterCat', ['filterCat' => 3]) }}">PC portable</a>
        <a href="{{ route('product.filterCat', ['filterCat' => 4]) }}">Tablette</a>
        <a href="{{ route('product.filterCat', ['filterCat' => 7]) }}">Casques</a>
        <a href="{{ route('product.filterCat', ['filterCat' => 6]) }}">Clavier</a>
        <a href="{{ route('product.filterCat', ['filterCat' => 5]) }}">Souris</a>
    </div>
</div>




        <a href="{{route('contact.index')}}">Contact Us</a>
    </div>

    <div class="nav-right">

        <form action="{{route('product.search')}}" method="GET" class="search-box">
            <input type="search" name="q" placeholder="Search...">
            <button type="submit"><i class="fa fa-search"></i></button>
        </form>
      <!-- @auth -->
        <a href="{{route('panier.index')}}" class="icon-btn">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>{{$countPaniers}}</span>
        </a>
      <!-- @endauth -->

        @auth
        <div class="nav-user">
            @if(!empty(Auth::user()->image))

            
                <img src="{{ asset('storage/' . Auth::user()->image) }}" 
                    class="rounded-circle" width="35" height="35"
                    style="object-fit: cover; cursor:pointer;" 
                    id="user-btn-img">

                <div class="dropdown-menu" id="userDropdown">
                    <li><a href="{{ route('compte') }}">Mon compte</a></li>
                    <li><a href="{{ route('login.logout') }}">Se déconnecter</a></li>
                </div>
            @else
                <button class="user-btn" id="user-btn-noimg">
                    <span class="user-lettre">{{ strtoupper(substr(Auth::user()->email,0,1)) }}</span>
                    <span class="user-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            fill="currentColor" viewBox="0 0 16 16">
                            <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
                        </svg>
                    </span>
                </button>

                <div class="dropdown-menu" id="dropdown-noimg">
                    
                        <li><a href="{{ route('compte') }}">Mon compte</a></li>
                        <li><a href="{{ route('login.logout') }}">Se déconnecter</a></li>
                    
                </div>
            @endif
        </div>

        @endauth


      @guest
        <a href="{{ route('login.form') }}">
              <button class="btn-login">Connexion</button>
          </a> 
      @endguest
          
    </div>
</nav>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const btnImg = document.getElementById('user-btn-img');
    const menuImg = document.getElementById('userDropdown');
    const btnNoImg = document.getElementById('user-btn-noimg');
    const menuNoImg = document.getElementById('dropdown-noimg');

    if (btnImg) {
        btnImg.addEventListener("click", () => {
            menuImg.style.display = menuImg.style.display === "flex" ? "none" : "flex";
        });
    }

    if (btnNoImg) {
    btnNoImg.addEventListener("click", () => {
        menuNoImg.style.display =
            menuNoImg.style.display === "flex" ? "none" : "flex";
    });
}

    document.addEventListener("click", (e) => {
        if (menuImg && !btnImg.contains(e.target) && !menuImg.contains(e.target)) {
            menuImg.style.display = "none";
        }
          if (menuNoImg && !btnNoImg.contains(e.target) && !menuNoImg.contains(e.target)) {
        menuNoImg.style.display = "none";
    }
    });

});
</script>





<script>
  const catMenu = document.getElementById('categories-menu');
  catMenu.addEventListener('click', () => {
      catMenu.classList.toggle('open');
  });

document.addEventListener('click', (e) => {
    if (!catMenu.contains(e.target)) {
        catMenu.classList.remove('open');
    }
});

</script>
<script>
const catBtn = document.getElementById('catBtn');
const catDropdown = document.getElementById('catDropdown');

catBtn.addEventListener('click', () => {
    catBtn.parentElement.classList.toggle('open');
});

document.addEventListener('click', (e) => {
    if (!catBtn.parentElement.contains(e.target)) {
        catBtn.parentElement.classList.remove('open');
    }
});
</script>

     <section>
        @yield('content')
    </section>
   
    
    <footer class="footer">
  <div class="footer-container">

    <div class="footer-section">
      <h3>MyProducts</h3>
      <p>Votre boutique moderne pour découvrir des produits uniques.</p>
    </div>

    <div class="footer-section">
      <h4>Navigation</h4>
      <ul>
        <li><a href="/">home</a></li>
        <li><a href="/shop">shop</a></li>
        <li><a href="/contact">Contact Us</a></li>
      </ul>
    </div>

    <div class="footer-section">
      <h4>Support</h4>
      <ul>
        <li><a href="/conditions">Conditions d'utilisation</a></li>
        <li><a href="/privacy">Politique de confidentialité</a></li>
        <li><a href="/help">Centre d’aide</a></li>
      </ul>
    </div>

    <div class="footer-section">
      <h4>Suivez-nous</h4>
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-pinterest"></i></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 MyProducts — Tous droits réservés.</p>
  </div>
</footer>


<script>
const hamburger = document.getElementById("hamburgerBtn");
const navbar = document.querySelector(".navbar-custom");

hamburger.addEventListener("click", () => {
    navbar.classList.toggle("nav-open");
});
</script>

</body>
</html>