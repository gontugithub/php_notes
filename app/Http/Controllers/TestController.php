<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function createForm(){
        return view('formulario');

    } 

    public function storeForm(Request $request){
        // TODO mostrar datos 
        // // $request->get('nombre');
        // // $request->filled('nombre'); # me devuelve la variable si tiene valor 
        // // $data = $request->all();
        // // $request->except('_token'); # me traen todo menos lo que añadimos en los parentesis 
        // // $request->only('_token'); # devuelve el valro de la variable pero en forma de array 

        // // if ($request->filled('nombre')){
        // //     return $request->get('nombre');

        // // } else {
        // //     return 'no hay data';
        // // }

        // // # aqui podemos ejecutrr una funcion o ortra dependiendo del contenido el nombre si true -> viene rellleno si false -> no viene relleno
        // // # si una de las funciones internas va a utilizar variables vamos a tener que pasarle estas con el  use($request)
        // // if ($request->whenFilled('nombre', function() use($request){
        // //     echo "viene relleno" . $request->get('nombre');
        // // }, function(){
        // //     echo "no viene relleno";
        // // }));

        // // # para mostrarlo usamos echo



        // en la documentacion de larael estan todas las reglas de validacion

        $request->validate([
        'nombre' => 'required|alpha|min:5|max:20',
        'telefono' => 'required|numeric'
        ]);



    }

    public function deleteForm(Request $request){
        // TODO borrar datos

    }
}
