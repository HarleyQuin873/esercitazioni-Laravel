<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione Utente</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body>
    <div class="container mt-5">
        <h1>Registrazione Utente</h1>

        @if(session('success'))
           <div class="alert alert-success">
               {{ session('success') }}
           </div>
        @endif

        @if($errors->any())
           <div class="alert alert-danger">
              <ul>
                  @foreach($errors->all() as $error)
                     <li>{{ $error }}</li>
                  @endforeach
              </ul>
           </div>
        @endif

        <form action="{{ route('registerUser') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nome:</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name')}}">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" is="email" name="email" value="{{ old('email')}}">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" class="form-control" id="passwordn" name="password">
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Conferma Password:</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
            </div>

            <button type="submit" class="btn btn-primary">Registrati</button>
        </form>
    </div>
</body>
</html>