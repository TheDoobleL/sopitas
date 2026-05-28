<?php

namespace App\Http\Controllers;

use App\Models\Sprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SprintController extends Controller
{
    // GET: http://localhost:8000/api/sprints
    public function index()
    {
        $sprints = DB::table('sprints')
            ->leftJoin('sprints_has_proyectos', 'sprints.id_sprint', '=', 'sprints_has_proyectos.sprints_id_sprint')
            ->leftJoin('proyectos', 'sprints_has_proyectos.proyectos_id_proyecto', '=', 'proyectos.id_proyecto')
            ->select('sprints.*', 'proyectos.id_proyecto', 'proyectos.nombre_proyecto')
            ->get();

        return response()->json($sprints, 200);
    }

    // POST: http://localhost:8000/api/sprints
    public function store(Request $request)
    {
        $sprint = Sprint::create([
            'nombre_sprint' => $request->nombre_sprint,
            'fecha_sprint'  => $request->fecha_sprint,
            'semana_sprint' => $request->semana_sprint
        ]);

        return response()->json($sprint, 201);
    }
}