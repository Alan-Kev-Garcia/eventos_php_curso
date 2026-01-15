<?php

namespace App\Http\Controllers;

use App\Models\Asistentes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AsistentesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      //Recupera todos los recursos
      $asistentes = Asistentes::all();

      //Retornar recursos recuperados
      $respuesta =[
        'asistentes' => $asistentes,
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
        'nombres' => 'required',
        'primer_apellido' => 'required',
        'segundo_apellido' => 'required',
        'origen' => 'required',
      ]);

      //Si la peticion no contiene todos los datos necesarios, retornar un mensaje de error
      if ($validator->fails()) {
        $respuesta = [
          'message' => 'Datos faltantes',
          'status' => 400, // Peticion invalida
        ];
        return response()->json($respuesta, 400);
      }

      $asistente = Asistentes::create([
        'nombres' => $request->nombres,
        'primer_apellido' => $request->primer_apellido,
        'segundo_apellido' => $request->segundo_apellido,
        'origen' => $request->origen,
      ]);

      //Si el recurso no se pudo crear, retornar un mensaje de error
      if(!$asistente) {
        $respuesta = [
          'message' => 'Error al crear el asistente',
          'status' => 500, // Error interno del servidor
        ];
        return response()->json($respuesta, 500);
      }

      //retornar el recurso creado
      $respuesta = [
          'asistente' => $asistente,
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
      $asistente = Asistentes::find($id);

      //Si el recurso no se pudo recuperar, retornar un mensaje de error
      if (!$asistente) {
        $respuesta = [
          'message' => 'Asistenteno encontrado',
          'status' => 404, // No encontrado,
      ];
      return response()->json($respuesta, 404);
      }

      //Retornar el recurso recuperado
      $respuesta = [
        'asistente' => $asistente,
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
      $asistente = Asistentes::find($id);

      //Si el recurso no se pudo recuperar, retornar un mensaje de error
      if (!$asistente) {
        $respuesta = [
          'message' => 'Asistente no encontrado',
          'status' => 404, // No encontrado
        ];
        return response()->json($respuesta, 404);
      }

      //validar que la peticion contenga todos los datos necesarios
      $validator = Validator::make($request->all(), [
        'nombres' => 'required',
        'primer_apellido' => 'required',
        'segundo_apellido' => 'required',
        'origen' => 'required',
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
      $asistente->nombres = $request->nombres;
      $asistente->primer_apellido = $request->primer_apellido;
      $asistente->segundo_apellido = $request->segundo_apellido;
      $asistente->origen = $request->origen;
      $asistente->save();
      // Retornar el recurso actualizado
      $respuesta = [
        'asistente' => $asistente,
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
      $asistente = Asistentes::find($id);
      // Si el recurso no se pudo recuperar, retornar un mensaje de error
      if (!$asistente) {
        $respuesta = [
          'message' => 'Asistente no encontrado',
          'status' => 404, // No encontrado
        ];
        return response()->json($respuesta, 404);
      }
      // Eliminar el recurso especificado
      $asistente->delete();
      // Retornar un mensaje de éxito
      $respuesta = [
        'message' => 'Asistente eliminado',
        'status' => 200, // OK
      ];
      return response()->json($respuesta);
    }
}
