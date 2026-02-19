<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // CAMBIO: Usamos $users en lugar de $usuarios
        $users = User::with('products')
            ->where('role', '!=', 'admin')
            ->latest()
            ->paginate(10);

        // Ahora compact('users') buscará la variable $users y la encontrará.
        // Asegúrate de que tu vista se llame 'admin.users.index' o 'admin.users' según tu carpeta.
        return view('admin.users', compact('users'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Usuario eliminado permanentemente del sistema.');
    }
}
