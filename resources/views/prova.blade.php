<!-- @extends('layouts.app')

@section('content')
<div class="container mt-5">
   <h1>Homepage</h1>

   @if(session('success'))
   <div class="alert alert-success">
       {{ session('success')}}
   </div>
   @endif -->

    <!-- Testo Logout  -->
   <!-- @auth 
   <p>Ciao, {{ auth()->user()->name }}</p>
   
   @if (auth()->user()->profile_image)
    <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="" with="150"> 
   <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Immagine profilo" width="150">

   @endif -->

<!--FORM DI CARICAMENTO DELL'IMMAGINE-->
<!-- <form action="{{ route('upload.image')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <label for="profile-image">Carica la tua immagine:</label>
    <input type="file" name="profile-image" id="profile-image" required>
    <button type="submit">Carica Immagine</button>

</form>



   <form action="{{ route('logoutUser') }}" method="POST" class="d-inline">
       @csrf 
       <button type="submit" class="btn btn-danger">Logout</button>
   </form>
   @else
   <a href="{{ route('login') }}" class="btn btn-primary">Login</a> 
   <a href="{{ route('showRegisterForm') }}" class="btn btn-success">Registrati</a>
    
    
   @endauth
</div>


@endsection

@php
$pageTitle='Homepage';
$metaTitle='Homepage nel meta Title';
@endphp  -->
 