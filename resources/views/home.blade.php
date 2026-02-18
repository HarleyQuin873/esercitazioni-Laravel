@extends('layouts.app')

@section('content')
<div class="container mt-5">
   <h1>Homepage</h1>

   {{-- Messaggi di successo --}}
   @if(session('success'))
       <div class="alert alert-success">
           {{ session('success') }}
       </div>
   @endif

   {{-- Se l'utente è loggato --}}
   @auth
       <p>Ciao, {{ auth()->user()->name }}</p>

       {{-- Mostra immagine profilo se presente --}}
       @if(auth()->user()->profile_image)
           <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Immagine profilo" width="150">
       @endif

       {{-- Form caricamento immagine --}}
       <form action="{{ route('upload.image') }}" method="POST" enctype="multipart/form-data" class="mt-3 mb-3">
           @csrf
           <label for="profile-image">Carica la tua immagine:</label>
           <input type="file" name="profile-image" id="profile-image" required>
           <button type="submit" class="btn btn-primary btn-sm">Carica Immagine</button>
       </form>

       {{-- Logout --}}
       <form action="{{ route('logoutUser') }}" method="POST" class="d-inline">
           @csrf 
           <button type="submit" class="btn btn-danger btn-sm">Logout</button>
       </form>

   @else
       {{-- Se l'utente non è loggato --}}
       <a href="{{ route('login') }}" class="btn btn-primary">Login</a> 
       <a href="{{ route('showRegisterForm') }}" class="btn btn-success">Registrati</a>
   @endauth

   {{-- Lista dei post --}}
   <h2 class="mt-5">Ultimi Post</h2>

   @if(isset($posts) && $posts->count() > 0)
       @foreach($posts as $post)
           <div class="card mb-3 p-3">
               <h4>{{ $post->title }}</h4>
               <p>{{ $post->content }}</p>
               <small>Creato da: {{ $post->user->name ?? 'Sconosciuto' }}</small>
           </div>
       @endforeach
   @else
       <p>Nessun post disponibile.</p>
   @endif

</div>
@endsection

@php
$pageTitle = 'Homepage';
$metaTitle = 'Homepage nel meta Title';
@endphp
































