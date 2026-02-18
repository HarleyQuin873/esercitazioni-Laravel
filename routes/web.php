<?php
use App\Http\Controllers\ProvaController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ValidationController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Models\User;
use App\Http\Middleware\AddCustomHeader;
use App\Jobs\SimpleJob;




Route::get('/', function () {
    $posts = Post::with('user')->get(); // recupera tutti i post con info dell'utente
    return view('home', [
        'pageTitle'=>'Homepage 777',
        'metaTitle'=> 'Homepage nel meta title',
        'posts' => $posts
    ]);
})->name('home')->middleware(AddCustomHeader::class . ':abbiamoquasifinito');


// Route::get('/', function () {
//     $job =  new SimpleJob('Marina è brava.');
//     $job->handle();

//     SimpleJob::dispatch('sono un job dispatch');

//     // return view('home', [
//     //     'pageTitle' => 'Homepage',
//     //     'metaTitle' => 'Homepage nel meta title'
//     // ]);
//     return view('home', [
//         'pageTitle'=>'Homepage 777',
//         'metaTitle'=> 'Homepage nel meta title'
//     ]);
// })->name('home')->middleware(AddCustomHeader::class . ':abbiamoquasifinito');


Route::get('/about', function () {
    return view('about', [
        'pageTitle' => 'About',
        'metaTitle' => 'About nel meta title'
    ]);
})->middleware('auth'); //->middleware(AddCustomHeader::class);

Route::get('/esempio', function () {
    $items = ["Item 1", "Item 2", "Item 3"];
    $title = "Esempio di Blade ";
    $numbers = [1,2,3,4,5];
    $emptyArray = [777,888,333,222,111,444,555,999];
    $someValue = 888;

    return view('esempio', compact('items', 'title', 'numbers', 'emptyArray', 'someValue'));

});

Route::get('/posts', function(){
    //recupera tutti i post
    // $posts = Post::all();

    // //mostra tutti i post
    // return view('posts.index', ['posts' =>$posts]);

   // $user = User::factory()->count(10)->create();
    // "name"=>"edoardo prova"
    //$user = Post::factory()->create();
    //$post = Post::factory()->count(10)->create();
    $posts = Post::all();
    return $posts;
})->name('posts.index');

Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');

// Route::get('/posts/delete/{id}', function($id){
//  //recupera ed elimina i post con l'id specificato
//  $post = Post::find($id);

//  if($post){
//     $post->delete();
//     $message = "Il post con ID $id è stato eliminato.";
//  } else {
//     $message = "Il post con ID $id non è stato trovato.";
//  }

//  //mostra un messaggio di conferma dell'eliminazione.
//  return view('posts.delete', ['message'->$message]);
// })->name('posts.delete');

// Route::get('/esempio');
Route::get('/prova', [ProvaController::class, 'provaFunction']);
Route::post('/prova', [ProvaController::class, 'provaData']);

// Route::post('/submit-form', function () {
//     //Logica per gestire il form inviato
//     return "Form inviato!";        
// });

// Route::put('/update-item', function () {
//     //Logica per l'aggiornamento
//     return "Elemento aggiornato!";        
// });

// Route::patch('/update-item', function () {
//     //Logica per l'aggiornamento parziale
//     return "Elemento parzialmente aggiornato";        
// });

// Route::delete('/delete-item', function () {
//     //Logica per l'eliminazione
//     return "Elemento eliminato";        
// });

// Route::match(['get', 'post'], '/prova2',function () {
//     //Logica per l'eliminazione
//     return "Questa route risponde sia a get che a post";        
// });


// Route::any('/prova',function () {
//     //Logica per l'eliminazione
//     return "Questa route risponde a qualsiasi metodo http";        
// });

// Route::prefix('admin')->group(function(){
//     Route::get('/users', function(){
//         return "Gestione utenti";
//     });

//     Route::get('/settings', function(){
//         return "Impostazioni di amministrazione";
//     });
// });

// Route::get('/profile', [ProfileController::class, 'show'])->name('profile');


// Route::get('/post/{id}', function($id){
//     $post = Post::findOrFail($id);
//     return view('posts.show', ['post' => $post]);
// })->where('id', '[0-9]+')->name('posts.show');

// Route::put('/post/{id}', function(Request $request, $id){
//     $post = Post::findOrFail($id);

//     $post->title = $request->input('title');
//     $post->content = $request->input('content');
//     $post->save();

//     return redirect()->route('posts.show', ['id' => $post->id])->with('success', 'Post aggiornato con successo');
// })->name('post.update');

//alternativa
Route::get('/post/{post}',   [ProvaController::class , 'show'])->where('post', '[0-9]+')->name('posts.show');

Route::put('/post/{post}', [ProvaController::class , 'aggiorna'])->name('post.update');

Route::delete('/posts/{id}',[ProvaController::class , 'delete'])->name('post.delete');

Route::post('/form', [ValidationController::class, 'validateForm'])->name('validateForm');

Route::post('/upload-image', [UserController::class, 'uploadImage'])->name('upload.image');

//Route per la registrazione
Route::get('/register', [UserController::class, 'showRegistrationForm'])->name('showRegisterForm');
Route::post('/register', [UserController::class, 'register'])->name('registerUser');

//Route per il login
Route::get('/login', [UserController::class, 'showLoginForm'])->name('login'); //->name('showLoginForm');
Route::post('/login', [UserController::class, 'login'])->name('loginUser');

//Route per il logout
Route::post('/logout', [UserController::class, 'logout'])->name('logoutUser');

// Route::middleware()
