<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      //Recupera todos los recursos
      $eventos = Evento::all();

      //Retornar recursos recuperados
      $respuesta =[
        'eventos' => $eventos,
        'status' => 200,
      ];
      return response()->json($respuesta);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      //Validar que la peticion contenga todos los datos necesarios
      $validator = Validator::make($request->all(), [
        'titulo' => 'required',
        'descripcion' => 'required',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'required|date',
        'ubicacion' => 'required',
      ]);

      //Si la peticion no contiene todos los datos necesarios, retornar un mensaje de error
      if ($validator->fails()) {
        $respuesta = [
          'message' => 'Datos faltantes',
          'status' => 400, // Peticion invalida
        ];
        return response()->json($respuesta, 400);
      }

      $evento = Evento::create([
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'fecha_inicio' => $request->fecha_inicio,
        'fecha_fin' => $request->fecha_fin,
        'ubicacion' => $request->ubicacion,
      ]);

      //Si el recurso no se pudo crear, retornar un mensaje de error
      if(!$evento) {
        $respuesta = [
          'message' => 'Error al crear el evento',
          'status' => 500, // Error interno del servidor
        ];
        return response()->json($respuesta, 500);
      }

      //retornar el recurso creado
      $respuesta = [
          'evento' => $evento,
          'status' => 201,
        ];
        return response()->json($respuesta, 201);
    }
    
    /**
     * Display the specified resource.
     */
    public function show($id)
    {      
      //Recuperar el recurso especificado
      $evento = Evento::find($id);

      //Si el recurso no se pudo recuperar, retornar un mensaje de error
      if (!$evento) {
        $respuesta = [
          'message' => 'Eventono encontrado',
          'status' => 404, // No encontrado,
      ];
      return response()->json($respuesta, 404);
      }

      //Retornar el recurso recuperado
      $respuesta = [
        'evento' => $evento,
        'status' => 200, // OK
      ];
      return response()->json($respuesta);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
      //Recuperar el recurso especificado
      $evento = Evento::find($id);

      //Si el recurso no se pudo recuperar, retornar un mensaje de error
      if (!$evento) {
        $respuesta = [
          'message' => 'Evento no encontrado',
          'status' => 404, // No encontrado
        ];
        return response()->json($respuesta, 404);
      }

      //validar que la peticion contenga todos los datos necesarios
      $validator = Validator::make($request->all(), [
        'titulo' => 'required',
        'descripcion' => 'required',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'required|date',
        'ubicacion' => 'required',
      ]);

      //Si la peticion no contiene todos los datos necesarios, retornar un mensaje de error
      if ($validator->fails()) {
        $respuesta = [
          'message' => 'Datos faltantes',
          'status' => 400, // Peticion invalida
        ];
        return response()->json($respuesta, 400);
      }

      // Actualizar el recurso especificado con los datos de la petición
      $evento->titulo = $request->titulo;
      $evento->descripcion = $request->descripcion;
      $evento->fecha_inicio = $request->fecha_inicio;
      $evento->fecha_fin = $request->fecha_fin;
      $evento->ubicacion = $request->ubicacion;
      $evento->save();
      // Retornar el recurso actualizado
      $respuesta = [
        'evento' => $evento,
        'status' => 200, // OK
      ];
      return response()->json($respuesta);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
      //Recuperar el recurso especificado
      $evento = Evento::find($id);
      // Si el recurso no se pudo recuperar, retornar un mensaje de error
      if (!$evento) {
        $respuesta = [
          'message' => 'Evento no encontrado',
          'status' => 404, // No encontrado
        ];
        return response()->json($respuesta, 404);
      }
      // Eliminar el recurso especificado
      $evento->delete();
      // Retornar un mensaje de éxito
      $respuesta = [
        'message' => 'Evento eliminado',
        'status' => 200, // OK
      ];
      return response()->json($respuesta);
    }
}
