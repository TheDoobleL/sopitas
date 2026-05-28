<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyectoController extends Controller
{
    // GET: http://localhost:8000/api/proyectos
    public function index()
    {
        $proyectos = DB::table('proyectos')
            ->leftJoin('equipos', 'proyectos.id_proyecto', '=', 'equipos.Proyectos_id_proyecto')
            ->select('proyectos.*', DB::raw('COUNT(equipos.id_equipo) as cantidad_equipos'))
            ->groupBy('proyectos.id_proyecto', 'proyectos.nombre_proyecto')
            ->get();

        return response()->json($proyectos, 200);
    }

    // POST: http://localhost:8000/api/proyectos
    public function store(Request $request)
    {
        // Guardamos usando el nombre exacto de tu columna
        $proyecto = Proyecto::create([
            'nombre_proyecto' => $request->nombre_proyecto
        ]);

        return response()->json($proyecto, 201);
    }
}