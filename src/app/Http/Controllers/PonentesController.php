<?php

namespace App\Http\Controllers;

use App\Models\Ponentes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class PonentesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      // Recuperar todos los recursos
      $ponentes = Ponentes::all();
      // Retornar los recursos recuperados
      $respuesta = [
        'ponentes' => $ponentes,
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
        'carrera' => 'required',
        'especializacion' => 'required',
      ]);

      //Si la peticion no contiene todos los datos necesarios, retornar un mensaje de error
      if ($validator->fails()) {
        $respuesta = [
          'message' => 'Datos faltantes',
          'status' => 400, // Peticion invalida
        ];
        return response()->json($respuesta, 400);
      }

      $ponente = Ponentes::create([
        'nombres' => $request->nombres,
        'primer_apellido' => $request->primer_apellido,
        'segundo_apellido' => $request->segundo_apellido,
        'carrera' => $request->carrera,
        'especializacion' => $request->especializacion,
      ]);

      //Si el recurso no se pudo crear, retornar un mensaje de error
      if(!$ponente) {
        $respuesta = [
          'message' => 'Error al crear el ponente',
          'status' => 500, // Error interno del servidor
        ];
        return response()->json($respuesta, 500);
      }

      //retornar el recurso creado
      $respuesta = [
          'ponente' => $ponente,
          'status' => 201,
        ];
        return response()->json($respuesta, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $ponente = Ponentes::find($id);
        if (!$ponente) {
            $respuesta = [
                'message' => 'Ponente no encontrado',
                'status' => 404, // No encontrado
            ];
            return response()->json($respuesta, 404);
        }
        // Retornar el recurso recuperado
        $respuesta = [
            'ponente' => $ponente,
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
      $ponente = Ponentes::find($id);

      //Si el recurso no se pudo recuperar, retornar un mensaje de error
      if (!$ponente) {
        $respuesta = [
          'message' => 'Ponente no encontrado',
          'status' => 404, // No encontrado
        ];
        return response()->json($respuesta, 404);
      }

      //validar que la peticion contenga todos los datos necesarios
      $validator = Validator::make($request->all(), [
        'nombres' => 'required',
        'primer_apellido' => 'required',
        'segundo_apellido' => 'required',
        'carrera' => 'required',
        'especializacion' => 'required',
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
      $ponente->nombres = $request->nombres;
      $ponente->primer_apellido = $request->primer_apellido;
      $ponente->segundo_apellido = $request->segundo_apellido;
      $ponente->carrera = $request->carrera;
      $ponente->especializacion = $request->especializacion;
      $ponente->save();
      // Retornar el recurso actualizado
      $respuesta = [
        'ponente' => $ponente,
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
      $ponente = Ponentes::find($id);
      // Si el recurso no se pudo recuperar, retornar un mensaje de error
      if (!$ponente) {
        $respuesta = [
          'message' => 'ponente no encontrado',
          'status' => 404, // No encontrado
        ];
        return response()->json($respuesta, 404);
      }
      // Eliminar el recurso especificado
      $ponente->delete();
      // Retornar un mensaje de éxito
      $respuesta = [
        'message' => 'ponente eliminado',
        'status' => 200, // OK
      ];
      return response()->json($respuesta);
    }
}
