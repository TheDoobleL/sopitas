<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TareaController extends Controller
{
    // GET: http://localhost:8000/api/tareas
    public function index()
    {
        $tareas = DB::table('tareas_tickets')
            ->leftJoin('sprints_has_tareas_tickets', 'tareas_tickets.id_tarea', '=', 'sprints_has_tareas_tickets.Tareas_Tickets_id_tarea')
            ->select('tareas_tickets.*', DB::raw('COUNT(sprints_has_tareas_tickets.Sprints_id_sprint) as cantidad_sprints'))
            ->groupBy('tareas_tickets.id_tarea', 'tareas_tickets.nombre_tarea', 'tareas_tickets.tipo_tarea_id_tipo_tarea', 'tareas_tickets.prioridad', 'tareas_tickets.estado', 'tareas_tickets.estimacion')
            ->get();

        return response()->json($tareas, 200);
    }

    // POST: http://localhost:8000/api/tareas
    public function store(Request $request)
    {
        $tarea = Tarea::create([
            'nombre_tarea'             => $request->nombre_tarea,
            'tipo_tarea_id_tipo_tarea' => $request->tipo_tarea_id_tipo_tarea,
            'prioridad'                => $request->prioridad,
            'estado'                   => $request->estado ?? 'Pendiente',
            'estimacion'               => $request->estimacion
        ]);

        return response()->json($tarea, 201);
    }
}