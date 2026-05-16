<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritoController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'cliente', 403);

        $favoritos = Empresa::with('categoria')
            ->where('desactivada', false)
            ->whereHas('clientesFavoritos', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->orderBy('nombre')
            ->get();

        $favoritasIds = $favoritos->pluck('id_Empresa')->all();

        return view('Clientes.favoritos', compact('favoritos', 'favoritasIds'));
    }

    public function toggle(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'id_empresa' => ['required', 'integer', 'exists:empresas,id_Empresa'],
        ]);

        $user = Auth::user();
        abort_unless($user && $user->role === 'cliente', 403);

        $idEmpresa = (int) $request->id_empresa;
        $esFavorita = $user->empresasFavoritas()
            ->where('empresas.id_Empresa', $idEmpresa)
            ->exists();

        if ($esFavorita) {
            $user->empresasFavoritas()->detach($idEmpresa);
        } else {
            $user->empresasFavoritas()->attach($idEmpresa);
        }

        $favorita = !$esFavorita;
        $mensaje = $favorita ? 'Añadido a favoritos.' : 'Eliminado de favoritos.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'id_empresa' => $idEmpresa,
                'favorita' => $favorita,
                'mensaje' => $mensaje,
            ]);
        }

        return back()->with('success', $mensaje);
    }
}
