<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form di validazione</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Prova la validazione dei dati</h1>

        @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error}}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('validateForm')}}" method="POST">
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
                <label for="age" class="form-label">Età</label>
                <input type="number" class="form-control" is="age" name="age" value="{{ old('age')}}">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" class="form-control" id="passwordn" name="password">
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Conferma Password:</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
            </div>

            <button type="submit" class="btn btn-primary">Invia</button>
        </form>
    </div>
    
</body>
</html>