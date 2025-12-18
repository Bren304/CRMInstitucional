<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Programa;
use App\Models\Facultad;
use Illuminate\Http\Request;
use App\Enums\RoleEnum;
use Illuminate\Support\Facades\Hash;

class UsuariosController extends Controller
{
    public function index()
    {
        $users = User::with('programa')->get();
        return view('admin.usuarios.index', compact('users'));
    }

    public function create()
    {
        $roles = RoleEnum::cases();
        $programas = Programa::all();
        $facultades = Facultad::all();
        return view('admin.usuarios.create', compact('roles', 'programas', 'facultades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|min:6',
            'role'        => 'required',
            'programa_id' => 'nullable|required_if:role,coordinador|exists:programas,id',
            'facultad_id' => 'nullable|required_if:role,decano|exists:facultades,id',
        ]);

        User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => bcrypt($request->password),
            'role'        => $request->role,
            'programa_id' => $request->programa_id,
            'facultad_id' => $request->facultad_id,
        ]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario creado');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id); // Se mantiene el nombre de la variable
        $roles = RoleEnum::cases();
        $programas = Programa::all();
        $facultades = Facultad::all();

        return view('admin.usuarios.edit', compact('user', 'roles', 'programas', 'facultades'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $user->id,
            'role'        => 'required',
            'programa_id' => 'nullable|exists:programas,id',
            'facultad_id' => 'nullable|exists:facultades,id',
        ]);

        $user->update([
            'name'        => $request->name,
            'email'       => $request->email,
            'role'        => $request->role,
            'programa_id' => $request->programa_id,
            'facultad_id' => $request->facultad_id,
            'estado' => $request->estado,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => bcrypt($request->password)
            ]);
        }

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'estado' => 0,
        ]);

        return redirect()->back()->with('success', 'Usuario desactivado correctamente');
    }
}
