<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Empresa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function contacto(Request $request)
    {
        $tipo = $request->input('tipo_contacto');

        if (!in_array($tipo, ['empresario', 'cliente'], true)) {
            return back()->withErrors(['Tipo de contacto no válido.'])->withInput();
        }

        if ($tipo === 'empresario') {
            $request->validate([
                'tipo_contacto' => ['required', 'in:empresario'],
                'nombre' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:190'],
                'telefono' => ['nullable', 'string', 'max:30'],
                'nombre_negocio' => ['required', 'string', 'max:120'],
                'ciudad' => ['nullable', 'string', 'max:90'],
                'mensaje' => ['required', 'string', 'max:1200'],
            ]);

            return redirect()->route('home', ['categoria' => $request->query('categoria')])
                ->with('success', 'Gracias. Hemos recibido tu solicitud para entrar en DailyDates.');
        }

        $request->validate([
            'tipo_contacto' => ['required', 'in:cliente'],
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'motivo' => ['required', 'in:error,ayuda,asistencia,otro'],
            'mensaje' => ['required', 'string', 'max:1200'],
        ]);

        return redirect()->route('home', ['categoria' => $request->query('categoria')])
            ->with('success', 'Gracias. Hemos recibido tu consulta y te responderemos lo antes posible.');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'cliente') {
            return redirect()->route('home', $request->only('categoria'));
        }

        if ($user->role === 'empresario') {
            return $this->empresarioInicio();
        }

        return redirect('/login');
    }

    public function index(Request $request)
    {
        if (Auth::check() && Auth::user()->role === 'empresario') {
            return redirect()->route('dashboard');
        }

        $categorias = Categoria::orderBy('nombre')->get();
        $idCategoria = $request->query('categoria');
        $categoriaSeleccionada = null;
        $favoritasIds = [];

        if ($idCategoria) {
            $categoriaSeleccionada = $categorias->firstWhere('id_Categoria', (int) $idCategoria);
        }

        $empresas = $categoriaSeleccionada
            ? Empresa::with('categoria')
                ->where('id_categoria', $categoriaSeleccionada->id_Categoria)
                ->where('desactivada', false)
                ->orderBy('nombre')
                ->get()
            : collect();

        $valoracionesPorEmpresa = [];
        if ($empresas->isNotEmpty()) {
            $valoracionesPorEmpresa = DB::table('citas')
                ->whereIn('id_Empresa', $empresas->pluck('id_Empresa')->all())
                ->whereNotNull('valoracion')
                ->groupBy('id_Empresa')
                ->selectRaw('id_Empresa, AVG(valoracion) as media, COUNT(*) as total')
                ->get()
                ->keyBy('id_Empresa')
                ->map(fn ($fila) => [
                    'media' => round((float) $fila->media, 1),
                    'total' => (int) $fila->total,
                ])
                ->all();
        }

        if (Auth::check() && Auth::user()->role === 'cliente') {
            $favoritasIds = Auth::user()
                ->empresasFavoritas()
                ->pluck('empresas.id_Empresa')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        return view('Clientes.menuPrincipal', compact(
            'categorias',
            'categoriaSeleccionada',
            'empresas',
            'favoritasIds',
            'valoracionesPorEmpresa'
        ));
    }

    public function empresarioInicio(): View
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $empresas = Empresa::with('categoria')
            ->where('id_Empresario', Auth::id())
            ->orderBy('nombre')
            ->get();

        return view('Empresarios.menuPrincipal', compact('empresas', 'categorias'));
    }
}
