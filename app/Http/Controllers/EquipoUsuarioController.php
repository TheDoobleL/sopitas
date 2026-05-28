<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EquipoUsuarioController extends Controller
{
    // GET: http://localhost:8000/api/equipo-usuario (Ver qué usuarios están en qué equipos)
    public function index()
    {
        $relaciones = DB::table('equipos_has_usuarios')
            ->leftJoin('equipos', 'equipos_has_usuarios.Equipos_id_equipo', '=', 'equipos.id_equipo')
            ->leftJoin('users', 'equipos_has_usuarios.Usuarios_id_usuario', '=', 'users.id')
            ->leftJoin('roles', 'equipos_has_usuarios.Roles_id_rol', '=', 'roles.id_rol')
            ->select('equipos_has_usuarios.*', 'equipos.nombre_equipo', 'users.name as nombre_usuario', 'roles.nombre_rol')
            ->get();

        return response()->json($relaciones, 200);
    }

    // POST: http://localhost:8000/api/equipo-usuario (Asociar un Usuario a un Equipo con un Rol)
    public function store(Request $request)
    {
        // Insertamos los tres campos exactos de tu phpMyAdmin
        DB::table('equipos_has_usuarios')->insert([
            'Equipos_id_equipo'   => $request->Equipos_id_equipo,
            'Usuarios_id_usuario' => $request->Usuarios_id_usuario,
            'Roles_id_rol'        => $request->Roles_id_rol ?? 1 // Si no mandan rol, por defecto pone 1
        ]);

        return response()->json([
            'message' => 'Usuario asignado al equipo con éxito'
        ], 201);
    }
}