<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // public function show(Post $post){
    //     // $post = Post::findOrFail($id);
    //     return view('posts.show', ['post' => $post]);
    // }

    // public function aggiorna(Request $request, $id){
    //     $post = Post::findOrFail($id);

    //     $post->title = $request->input('title');
    //     $post->content = $request->input('content');
    //     $post->save();

    //     return redirect()->route('posts.show', ['id' => $post->id])->with('success', 'Post aggiornato con successo');
    // }

    // public function delete($id){

    //     $post = Post::findOrFail($id);
    //     $post->delete();
    //     return redirect()->route('posts.index')->with('success', 'Post eliminato con successo');
    // }

    // public function create(){
    //     //crea un niuovo post con i dati fittizi
    //     $post = Post::create([
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ]);

    //     //mostra un messaggio di conferma con l'id del post creato
    //     return view('posts.create', ['post' => $post]);
    // }







//     public function getallposts(){
//         //recupera tutti i post
//         // $posts = Post::all();

//         // //mostra tutti i post
//         // return view('posts.index', ['posts' =>$posts]);

//     // $user = User::factory()->count(10)->create();
//         // "name"=>"edoardo prova"
//         //$user = Post::factory()->create();
//         //$post = Post::factory()->count(10)->create();
//         $posts = Post::all();
//         return $posts;
// }











//API REST
   public function index(){
      return response()->json(Post::all(), 200);
   }

   public function show($id){
      
    $post = Post::find($id);

    if($post){
        return response()->json($post, 200);
    } else {
        return response()->json(['message'=> 'Post not found'], 404);
    }
     
   }

   // PER INSERIRE UN ELEMENTO
   public function store(Request $request){

        //questa è la validazione dei campi che andiamo a passare
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'user_id' => 'required|exists:users,id',
        ]);

        //se tutto funziona, andiamo a creare il nostro post e lo salviamo
        $post = Post::create([ 
            'title'=>$request->title,
            'content'=>$request->content,
            'user_id'=>$request->user_id
        ]);

        //il post appena crato lo rimandiamo fuori nella response
        return response()->json($post, 201);
   }

   public function update(Request $request, $id){

    $post = Post::find($id);

    if($post){
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ]);

        $post->update($request->only('title', 'content'));
        return response()->json($post, 200);
    }
    else{
        return response()->json(['message'=> 'Post not found'], 404);
    }
   }

   public function destroy($id){


       $post = Post::find($id);

       if($post){
            $post->delete();
            return response()->json(['message' => 'Post deleted']);
       }
       else{
            return response()->json(['message'=> 'Post not found'], 404);
       }
   }
}

