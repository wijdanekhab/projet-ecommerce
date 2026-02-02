@extends('layouts.pagePrincipale')
@section('content')
<link rel="stylesheet" href="{{ asset('css/compte.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <div class="all-info">
        <div class="profile">
            @if(Auth::user()->image)
                <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="">
            @else
                <img src="https://static.vecteezy.com/system/resources/thumbnails/005/544/718/small/profile-icon-design-free-vector.jpg" alt="">
            @endif
            <div class="profile-actions">
                <form action="{{route('upload')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="image" id="input-file">
                    <label for="input-file" class="modif-profile">modifier profile</label>
                    <button type="submit">enregistrer </button>
                </form>
                <!-- poubelle -->
                    <form action="{{route('deleteImg')}}" method="POST">
                        @csrf
                        <button type="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                            <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                            </svg>
                        </button>
                    </form>
            </div>      

                    <button  class="inlogdec" onclick="scrollToSection('info-section')"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                    </svg><a href="">information personneles</a></button>

                    <button onclick="scrollToSection('password-section')" class="inlogdec"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 0a4 4 0 0 1 4 4v2.05a2.5 2.5 0 0 1 2 2.45v5a2.5 2.5 0 0 1-2.5 2.5h-7A2.5 2.5 0 0 1 2 13.5v-5a2.5 2.5 0 0 1 2-2.45V4a4 4 0 0 1 4-4m0 1a3 3 0 0 0-3 3v2h6V4a3 3 0 0 0-3-3"/>
                    </svg><a href="">login & password</a></button>

                    <button type="submit" class="inlogdec"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                    <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                    </svg><a href="{{ route('login.logout') }}">Se déconnecter</a></button>
                
        </div> 



        <div class="infos">
            <div class="personal-info" id="info-section">
                    @if (session('info_success'))
                        <p style="color:green;">{{ session('info_success') }}</p>
                    @endif
                <h5>information personnel</h5>
                <form action="{{route('changeInfo')}}" method="POST">
                    @csrf
                    <label>nom:</label>
                    <input type="text" name="name" value="{{Auth::user()->name}}">
                    <label>email</label>
                    <input type="email" name="email" value="{{Auth::user()->email}}">
                    <label >age</label>
                    <input type="number" name="age" value="{{Auth::user()->age}}">
                    <label >numero téléphon</label>
                    <input type="number" name="numero" value="{{Auth::user()->phone}}">

                    
                    <select class="form-select" aria-label="Default select example" name="countrie">
                        @foreach($countries as $countrie)
                        <option value="{{$countrie}}"  {{ $user->countrie === $countrie ? 'selected' : '' }}>{{$countrie}}</option>
                        @endforeach
                     </select>

                    <button type="submit">enregistrer infos</button>
                </form>
            </div>



            <div class="personal-info" id="password-section">
                @if ($errors->any())
                    <div style="color:red;">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                @if (session('password_success'))
                    <p style="color:green;">{{ session('password_success') }}</p>
                @endif
                <h5>chnager mot de passe</h5>
                <form action="{{route('change')}}" method="POST">
                @csrf
                    <label>Ancien mot de passe</label>
                    <input type="password" name="anc_password" required><br>
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="nov_password" required><br>
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="nov_password_confirmation" required><br><br>

                    <button type="submit" >Modifier</button>
                </form>

            </div>
        </div>


          

</div>

<script>
function scrollToSection(id) {
    document.getElementById(id).scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
}
</script>

    

@endsection