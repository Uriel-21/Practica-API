<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PersonajesController extends Controller
{

    // Funcion para mostrar todos los personajes en el formulario principal
    public function index () {
        // Guardamos los datos que estamos consumiendo de la API en una variable y con el formato json
        $datos = Http::get("https://rickandmortyapi.com/api/character") -> json();

        // Le decimos que guarde en una nueva variable los datos que haya dentro de results
        $personajes = $datos['results'];

        // Y le pasamos la variable personajes a la vista index para mostrar los datos
        return view ('index', compact('personajes'));
    }

    // Funcion para mostrar los datos detallados del personaje, el id se recibe como parametro en la funcion
    public function InformacionDetallada($id) {
        // Guardamos otra vez en una variable la informacion que se esta consumiendo, pero le pasamos el id a la URL para que
        // nos traiga la informacion de ese personaje en especifico con ese id y lo guardamos en formato json
        $personaje = Http::get("https://rickandmortyapi.com/api/character/{$id}") -> json ();

        // Le pasamos la variable de personaje a la vista de informacion
        return view ('Informacion', compact('personaje'));
    }

    // Funcion para mostrar los episodios donde sale cada personaje
    public function Episodios($id){
        // Igual que las demas veces consultamos y guardamos el personaje que queremos
        $personaje = Http::get("https://rickandmortyapi.com/api/character/$id") -> json();

        // Cuando consultemos los personajes, viene separado por secciones entonces vamos a tomar
        // la seccion que dice episode
        $episodiosUrls = $personaje['episode'];

        // Ahora vamos a traer los episodios donde sale ese personaje, para esto vamos a separar toda la url para que nos quede
        // la parte final que es el id y los vamos a separar por comas para poder traer muchos episodios de golpe, para esto
        // se va a utilizar una funcion flecha
        $response = Http::get("https://rickandmortyapi.com/api/episode/" . implode(',', collect($episodiosUrls) -> map(fn($url) => basename($url)) -> toArray())) -> json();

        // Y ahora una correcion por que cuando un personaje tenia muchos episodios no habia problema ya que era un arreglo normal, pero cuando solamente tenia uno
        // era cuando habia problema ya que era un solo objeto y no un arreglo, entonces necesitamos convertir en un arreglo cuando solamente sea un solo objeto.
        $episodios = isset($response['id']) ? [$response] : $response;

        // Y le pasamos la informacion ya procesada a la vista de episodios
        return view ('Episodios', compact('personaje',  'episodios'));
    }
}
