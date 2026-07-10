<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePerfilRequest;
use Illuminate\Support\Facades\Storage;

class PerfilController extends Controller
{
    public function update(UpdatePerfilRequest $request)
    {
        $usuario = $request->user();
        $usuario->name = $request->name;
        $usuario->email = $request->email;

        if ($request->filled('password')) {
            $usuario->password = $request->password;
        }

        if ($request->hasFile('photo')) {
            $fotoAntiga = $usuario->photo;
            $usuario->photo = $request->file('photo')->store('photos', 'public');
            if ($fotoAntiga) {
                Storage::disk('public')->delete($fotoAntiga);
            }
        }

        $usuario->save();

        return back()->with('success', 'Perfil atualizado com sucesso!');
    }
}
