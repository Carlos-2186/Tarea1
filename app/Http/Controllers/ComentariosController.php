<?php

namespace App\Http\Controllers;
use App\Models\Comentarios;

use Illuminate\Http\Request;

class ComentariosController extends Controller
{
    public function index(){
        $listaComentarios = Comentarios::get();
        // esto dd($listaComentarios);  para controllar los datos
        dd($listaComentarios);
        return view('comentarios.index',compact('listaComentarios'));
    }
    public function prueba($nombre,$edad){
        echo $nombre.' - '.$edad;
        //return 1;
    }

    public function create(){}
    public function store(){}
    public function edit($id){}
    public function udpate($id){}
    public function destroy($id){}

}
