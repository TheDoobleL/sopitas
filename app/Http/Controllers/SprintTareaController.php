<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SprintTareaController extends Controller
{
    // GET: http://localhost:8000/api/sprint-tarea
    public function index()
    {
        $asignaciones = DB::table('sprints_has_tareas_tickets')
            ->leftJoin('sprints', 'sprints_has_tareas_tickets.Sprints_id_sprint', '=', 'sprints.id_sprint')
            ->leftJoin('tareas_tickets', 'sprints_has_tareas_tickets.Tareas_Tickets_id_tarea', '=', 'tareas_tickets.id_tarea')
            ->leftJoin('users', 'sprints_has_tareas_tickets.Usuarios_id_usuario', '=', 'users.id')
            ->select('sprints_has_tareas_tickets.*', 'sprints.nombre_sprint', 'tareas_tickets.nombre_tarea', 'users.name as nombre_usuario')
            ->get();

        return response()->json($asignaciones, 200);
    }

    // POST: http://localhost:8000/api/sprint-tarea
    public function store(Request $request)
    {
        DB::table('sprints_has_tareas_tickets')->insert([
            'Sprints_id_sprint'                     => $request->Sprints_id_sprint,
            'Tareas_Tickets_id_tarea'               => $request->Tareas_Tickets_id_tarea,
            'Tareas_Tickets_id_tarea_dependiente'   => $request->Tareas_Tickets_id_tarea_dependiente ?? null,
            'tipo_bloqueo_id_tipo_bloqueo'          => $request->tipo_bloqueo_id_tipo_bloqueo ?? null, // Corregido sin la 'c'
            'fecha_bloqueo'                         => $request->fecha_bloqueo ?? null,
            'Usuarios_id_usuario'                   => $request->Usuarios_id_usuario
        ]);

        return response()->json([
            'message' => 'Registro creado en sprints_has_tareas_tickets con éxito'
        ], 201);
    }
}