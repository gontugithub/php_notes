<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    
    public function createUserForm(){
        return view("user_form");
    }

    public function saveUser(Request $request){
        $request->validate([
            'id' => 'required|numeric',
            'name' => 'required|alpha',
            'surname' => 'required|alpha',
            'dni' => 'required|regex:/^[0-9]{8}[A-Z]$/i'  

            // si tuviera dentro del regex "|" entonces la concatenacion de validaciones es mejor con array
            // 'campo' => 'required|regex:/^[a-z|0-9]+$/' ESTO ESTARIA MAL
            // 'campo' => ['required','string']

            
        ]);

        echo "USUARIO CREADO: " . $request->get('name') ." ". $request->get('surname') ." ". $request->get('dni') ." ". $request->get('id');

    }

    public function deleteUser(Request $request){
        $request->validate([
            'id' => 'required|numeric',
            'name' => 'required|alpha',
            'surname' => 'required|alpha',
            'dni' => 'required|regex:/^[0-9]{8}[A-Z]$/i'  

            // si tuviera dentro del regex "|" entonces la concatenacion de validaciones es mejor con array
            // 'campo' => 'required|regex:/^[a-z|0-9]+$/' ESTO ESTARIA MAL
            // 'campo' => ['required','string']

            
        ]);

        echo "USUARIO ELIMINADO: " . $request->get('name') . $request->get('surname') . $request->get('dni') . $request->get('id');
    }

    public function update(Request $request){

        $request->validate([
            'id' => 'required|numeric',
            'name' => 'required|alpha',
            'surname' => 'required|alpha',
            'dni' => 'required|regex:/^[0-9]{8}[A-Z]$/i'  

            // si tuviera dentro del regex "|" entonces la concatenacion de validaciones es mejor con array
            // 'campo' => 'required|regex:/^[a-z|0-9]+$/' ESTO ESTARIA MAL
            // 'campo' => ['required','string']

            
        ]);

        echo "USUARIO ACTUALIZADO: " . $request->get('name') . $request->get('surname') . $request->get('dni') . $request->get('id');
    }




}
