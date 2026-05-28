<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SprintTareaUsuarioController extends Controller
{
    // GET: http://localhost:8000/api/sprint-tarea-usuario
    public function index()
    {
        $asignaciones = DB::table('sprints_has_tareas_tickets_has_usuarios')
            ->leftJoin('sprints_has_tareas_tickets', 'sprints_has_tareas_tickets_has_usuarios.sprints_has_tareas_tickets_Sprints_id_sprint', '=', 'sprints_has_tareas_tickets.Sprints_id_sprint')
            ->leftJoin('tareas_tickets', 'sprints_has_tareas_tickets_has_usuarios.sprints_has_tareas_tickets_Tareas_Tickets_id_tarea', '=', 'tareas_tickets.id_tarea')
            ->leftJoin('users', 'sprints_has_tareas_tickets_has_usuarios.usuarios_id_usuario', '=', 'users.id')
            ->select('sprints_has_tareas_tickets_has_usuarios.*', 'tareas_tickets.nombre_tarea', 'users.name as nombre_usuario')
            ->get();

        return response()->json($asignaciones, 200);
    }

    // POST: http://localhost:8000/api/sprint-tarea-usuario
    public function store(Request $request)
    {
        DB::table('sprints_has_tareas_tickets_has_usuarios')->insert([
            'sprints_has_tareas_tickets_Sprints_id_sprint'       => $request->sprints_has_tareas_tickets_Sprints_id_sprint,
            'sprints_has_tareas_tickets_Tareas_Tickets_id_tarea' => $request->sprints_has_tareas_tickets_Tareas_Tickets_id_tarea,
            'usuarios_id_usuario'                                => $request->usuarios_id_usuario
        ]);

        return response()->json([
            'message' => 'Asignación triple creada con éxito'
        ], 201);
    }
}