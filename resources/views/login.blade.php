<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Utente</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>
<body>
    <div class="container mt-5">
        <h1>Login Utente</h1>

        @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success">
           {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            <!-- <form action="{{ route('loginUser') }}" method="POST"> -->
            @csrf 

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" is="email" name="email" value="{{ old('email')}}">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" class="form-control" id="passwordn" name="password">
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>

    </div>
    
</body>
</html>