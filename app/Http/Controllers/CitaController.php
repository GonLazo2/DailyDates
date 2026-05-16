<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Support\HorarioEmpresa;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller
{
    public function index()
    {
        $cancelacionesSinLeer = DB::table('citas')
            ->where('id_Usuario', Auth::id())
            ->where('estado', 'cancelada')
            ->where('cliente_descartada', false)
            ->where('cliente_notificado_cancelacion', false)
            ->count();

        $citas = DB::table('citas')
            ->join('empresas', 'citas.id_Empresa', '=', 'empresas.id_Empresa')
            ->leftJoin('categorias', 'empresas.id_categoria', '=', 'categorias.id_Categoria')
            ->where('citas.id_Usuario', Auth::id())
            ->where('citas.cliente_descartada', false)
            ->orderBy('citas.fecha')
            ->orderBy('citas.hora')
            ->select(
                'citas.fecha',
                'citas.hora',
                'citas.estado',
                'citas.motivo_cancelacion',
                'citas.id_Empresa',
                'citas.valoracion',
                'empresas.nombre as empresa_nombre',
                'categorias.nombre as categoria_nombre',
                'empresas.ciudad',
                'empresas.direccion'
            )
            ->get();

        if ($cancelacionesSinLeer > 0) {
            DB::table('citas')
                ->where('id_Usuario', Auth::id())
                ->where('estado', 'cancelada')
                ->where('cliente_descartada', false)
                ->where('cliente_notificado_cancelacion', false)
                ->update([
                    'cliente_notificado_cancelacion' => true,
                    'updated_at' => now(),
                ]);
        }

        return view('Clientes.misCitas', [
            'citas' => $citas,
            'cancelacionesSinLeer' => $cancelacionesSinLeer,
        ]);
    }

    public function horasDisponibles(Empresa $empresa, Request $request): JsonResponse
    {
        $request->validate([
            'fecha' => ['required', 'date', 'after_or_equal:today'],
        ]);
        $fechaSeleccionada = Carbon::parse($request->fecha);

        if ($empresa->desactivada) {
            return response()->json([
                'horas' => [],
                'mensaje' => 'Este negocio está desactivado y no acepta nuevas citas.',
            ]);
        }

        if (
            $empresa->vacaciones_desde && $empresa->vacaciones_hasta &&
            $fechaSeleccionada->between($empresa->vacaciones_desde, $empresa->vacaciones_hasta)
        ) {
            return response()->json([
                'horas' => [],
                'mensaje' => 'Este negocio está de vacaciones en la fecha seleccionada.',
            ]);
        }

        if (!$this->negocioAbiertoEseDia($empresa, $fechaSeleccionada)) {
            return response()->json([
                'horas' => [],
                'mensaje' => 'Este negocio no abre el día seleccionado.',
            ]);
        }

        $horasBase = $this->generarHorasDesdeHorario($empresa->Horario);

        if ($horasBase === []) {
            return response()->json([
                'horas' => [],
                'mensaje' => 'Este negocio no tiene un horario válido configurado todavía.',
            ]);
        }

        $maxCitasSimultaneas = max(1, (int) ($empresa->max_citas_simultaneas ?? 1));
        $citasPorHora = DB::table('citas')
            ->where('id_Empresa', $empresa->id_Empresa)
            ->where('fecha', $request->fecha)
            ->where('estado', '!=', 'cancelada')
            ->selectRaw("DATE_FORMAT(hora, '%H:%i') as hora_formateada, COUNT(*) as total")
            ->groupBy('hora_formateada')
            ->pluck('total', 'hora_formateada')
            ->map(fn ($total) => (int) $total)
            ->all();

        $horasDisponibles = array_values(array_filter($horasBase, function ($hora) use ($citasPorHora, $maxCitasSimultaneas) {
            return ($citasPorHora[$hora] ?? 0) < $maxCitasSimultaneas;
        }));

        return response()->json([
            'horas' => $horasDisponibles,
            'mensaje' => empty($horasDisponibles) ? 'No quedan horas disponibles para este día.' : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'id_empresa' => ['required', 'integer', 'exists:empresas,id_Empresa'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
        ]);

        $empresa = Empresa::findOrFail($request->id_empresa);
        $fechaSeleccionada = Carbon::parse($request->fecha);

        if ($empresa->desactivada) {
            return back()->withErrors([
                'hora' => 'Este negocio está desactivado y no admite nuevas reservas.',
            ])->withInput();
        }

        if (
            $empresa->vacaciones_desde &&
            $empresa->vacaciones_hasta &&
            $fechaSeleccionada->between($empresa->vacaciones_desde, $empresa->vacaciones_hasta)
        ) {
            return back()->withErrors([
                'fecha' => 'El negocio está de vacaciones en la fecha seleccionada.',
            ])->withInput();
        }

        if (!$this->negocioAbiertoEseDia($empresa, $fechaSeleccionada)) {
            return back()->withErrors([
                'fecha' => 'El negocio no abre el día seleccionado.',
            ])->withInput();
        }

        $horasDisponibles = $this->horasDisponibles($empresa, new Request([
            'fecha' => $request->fecha,
        ]))->getData(true)['horas'];

        if (!in_array($request->hora, $horasDisponibles, true)) {
            return back()->withErrors([
                'hora' => 'La hora seleccionada ya no está disponible para este negocio.',
            ])->withInput();
        }

        $maxCitasSimultaneas = max(1, (int) ($empresa->max_citas_simultaneas ?? 1));
        $totalCitasEnHorario = DB::table('citas')
            ->where('id_Empresa', $empresa->id_Empresa)
            ->where('fecha', $request->fecha)
            ->where('hora', $request->hora)
            ->where('estado', '!=', 'cancelada')
            ->count();

        if ($totalCitasEnHorario >= $maxCitasSimultaneas) {
            return back()->withErrors([
                'hora' => 'Ese horario acaba de ocuparse. Elige otra hora disponible.',
            ])->withInput();
        }

        DB::table('citas')->insert([
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'id_Empresa' => $empresa->id_Empresa,
            'id_Usuario' => Auth::id(),
            'pedido' => null,
            'estado' => 'confirmada',
            'motivo_cancelacion' => null,
            'cliente_notificado_cancelacion' => true,
            'cliente_descartada' => false,
            'valoracion' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('mis-citas')->with('success', 'La cita se ha creado correctamente.');
    }

    public function cancelarPorEmpresario(Request $request): RedirectResponse
    {
        $request->validate([
            'id_empresa' => ['required', 'integer'],
            'id_usuario' => ['required', 'integer'],
            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'motivo_cancelacion' => ['required', 'string', 'max:1000'],
        ]);

        $empresaPerteneceAlEmpresario = Empresa::where('id_Empresa', $request->id_empresa)
            ->where('id_Empresario', Auth::id())
            ->exists();

        if (!$empresaPerteneceAlEmpresario) {
            return back()->withErrors([
                'motivo_cancelacion' => 'No puedes cancelar citas de un negocio que no te pertenece.',
            ]);
        }

        $citaActualizada = DB::table('citas')
            ->where('id_Empresa', $request->id_empresa)
            ->where('id_Usuario', $request->id_usuario)
            ->where('fecha', $request->fecha)
            ->where('hora', $request->hora)
            ->update([
                'estado' => 'cancelada',
                'motivo_cancelacion' => $request->motivo_cancelacion,
                'cliente_notificado_cancelacion' => false,
                'updated_at' => now(),
            ]);

        if ($citaActualizada === 0) {
            return back()->withErrors([
                'motivo_cancelacion' => 'No se pudo cancelar la cita seleccionada.',
            ]);
        }

        return redirect()->route('empresario.calendario', [
            'empresa' => $request->empresa_filtro ?? 'all',
            'fecha' => $request->fecha_filtro ?? now()->toDateString(),
        ])
            ->with('success', 'La cita ha sido cancelada y el cliente verá el motivo.');
    }

    public function descartarCanceladaPorCliente(Request $request): RedirectResponse
    {
        $request->validate([
            'id_empresa' => ['required', 'integer'],
            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
        ]);

        $actualizada = DB::table('citas')
            ->where('id_Empresa', $request->id_empresa)
            ->where('id_Usuario', Auth::id())
            ->where('fecha', $request->fecha)
            ->where('hora', $request->hora)
            ->where('estado', 'cancelada')
            ->update([
                'cliente_descartada' => true,
                'updated_at' => now(),
            ]);

        if ($actualizada === 0) {
            return back()->withErrors([
                'descartar' => 'No se pudo descartar la cita seleccionada.',
            ]);
        }

        return redirect()->route('mis-citas')->with('success', 'La cita cancelada se ha archivado correctamente.');
    }

    public function valorarCitaPasada(Request $request): RedirectResponse
    {
        $request->validate([
            'id_empresa' => ['required', 'integer'],
            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'valoracion' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $fechaHoraCita = Carbon::parse($request->fecha . ' ' . $request->hora);

        if (!$fechaHoraCita->isPast()) {
            return back()->withErrors([
                'valoracion' => 'Solo puedes valorar citas que ya han finalizado.',
            ]);
        }

        $actualizada = DB::table('citas')
            ->where('id_Empresa', $request->id_empresa)
            ->where('id_Usuario', Auth::id())
            ->where('fecha', $request->fecha)
            ->where('hora', $request->hora)
            ->where('estado', '!=', 'cancelada')
            ->where('cliente_descartada', false)
            ->whereNull('valoracion')
            ->update([
                'valoracion' => (int) $request->valoracion,
                'updated_at' => now(),
            ]);

        if ($actualizada === 0) {
            return back()->withErrors([
                'valoracion' => 'No se pudo guardar la valoración de la cita.',
            ]);
        }

        return redirect()->route('mis-citas')->with('success', 'Gracias por valorar la cita.');
    }

    public function empresarioCalendario(Request $request)
    {
        $empresas = Empresa::where('id_Empresario', Auth::id())
            ->orderBy('nombre')
            ->get();

        $fechaSeleccionada = Carbon::parse($request->query('fecha', now()->toDateString()));
        $empresaSeleccionada = $request->query('empresa', 'all');

        $citasBase = DB::table('citas')
            ->join('empresas', 'citas.id_Empresa', '=', 'empresas.id_Empresa')
            ->join('users', 'citas.id_Usuario', '=', 'users.id')
            ->leftJoin('categorias', 'empresas.id_categoria', '=', 'categorias.id_Categoria')
            ->where('empresas.id_Empresario', Auth::id());

        if ($empresaSeleccionada !== 'all') {
            $citasBase->where('empresas.id_Empresa', (int) $empresaSeleccionada);
        }

        $citasDelDia = (clone $citasBase)
            ->whereDate('citas.fecha', $fechaSeleccionada->toDateString())
            ->orderBy('citas.hora')
            ->select(
                'citas.fecha',
                'citas.hora',
                'citas.estado',
                'citas.motivo_cancelacion',
                'citas.id_Empresa',
                'citas.id_Usuario',
                'empresas.nombre as empresa_nombre',
                'users.nombre as cliente_nombre',
                'users.apellidos as cliente_apellidos',
                'categorias.nombre as categoria_nombre'
            )
            ->get();

        $inicioMes = $fechaSeleccionada->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $finMes = $fechaSeleccionada->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $diasConCitas = (clone $citasBase)
            ->whereBetween('citas.fecha', [
                $inicioMes->toDateString(),
                $finMes->toDateString(),
            ])
            ->pluck('citas.fecha')
            ->map(fn ($fecha) => Carbon::parse($fecha)->toDateString())
            ->unique()
            ->values()
            ->all();

        $calendarDays = [];
        $cursor = $inicioMes->copy();

        while ($cursor->lte($finMes)) {
            $calendarDays[] = [
                'date' => $cursor->toDateString(),
                'day' => $cursor->day,
                'isCurrentMonth' => $cursor->month === $fechaSeleccionada->month,
                'isToday' => $cursor->isToday(),
                'hasAppointments' => in_array($cursor->toDateString(), $diasConCitas, true),
                'isSelected' => $cursor->isSameDay($fechaSeleccionada),
            ];

            $cursor->addDay();
        }

        return view('Empresarios.calendario', [
            'empresas' => $empresas,
            'empresaSeleccionada' => $empresaSeleccionada,
            'fechaSeleccionada' => $fechaSeleccionada,
            'citasDelDia' => $citasDelDia,
            'calendarDays' => $calendarDays,
        ]);
    }

    private function generarHorasDesdeHorario(?string $horario): array
    {
        return HorarioEmpresa::generateSlots($horario);
    }

    private function negocioAbiertoEseDia(Empresa $empresa, Carbon $fecha): bool
    {
        $diasApertura = collect($empresa->dias_apertura ?? [])
            ->map(fn ($dia) => (int) $dia)
            ->unique()
            ->values()
            ->all();

        if ($diasApertura === []) {
            return true;
        }

        return in_array($fecha->dayOfWeekIso, $diasApertura, true);
    }
}
