<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Support\HorarioEmpresa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

class EmpresaController extends Controller
{
    public function update(Request $request, Empresa $empresa): RedirectResponse
    {
        $this->autorizarEmpresa($empresa);

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'CIF' => ['required', 'regex:/^[A-Za-z][0-9]{8}$/', 'unique:empresas,CIF,' . $empresa->id_Empresa . ',id_Empresa'],
            'ciudad' => ['required', 'string', 'max:255'],
            'direccion' => ['required', 'string', 'max:255'],
            'Horario' => ['required', 'string', 'max:100'],
            'id_categoria' => ['required', 'integer'],
            'dias_apertura' => ['required', 'array', 'min:1'],
            'dias_apertura.*' => ['integer', 'between:1,7'],
            'max_citas_simultaneas' => ['required', 'integer', 'min:1', 'max:50'],
            'foto_empresa' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'fotos_empresa' => ['nullable', 'array', 'max:5'],
            'fotos_empresa.*' => ['image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'fotos_eliminar' => ['nullable', 'array'],
            'fotos_eliminar.*' => ['string'],
        ], [
            'CIF.regex' => 'El CIF debe tener 1 letra seguida de 8 dígitos (ejemplo: A12345678).',
            'CIF.unique' => 'Este CIF ya está registrado.',
        ]);

        $datos['CIF'] = strtoupper($datos['CIF']);

        $errorHorario = HorarioEmpresa::validar($datos['Horario']);
        if ($errorHorario !== null) {
            throw ValidationException::withMessages([
                'Horario' => $errorHorario,
            ]);
        }

        $datos['dias_apertura'] = collect($datos['dias_apertura'])
            ->map(fn ($dia) => (int) $dia)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $datos['max_citas_simultaneas'] = (int) $datos['max_citas_simultaneas'];

        $fotosActuales = collect($empresa->galeria_fotos)
            ->filter(fn ($foto) => is_string($foto) && trim($foto) !== '')
            ->values();

        $fotosEliminar = collect($datos['fotos_eliminar'] ?? [])
            ->filter(fn ($foto) => is_string($foto) && trim($foto) !== '')
            ->unique()
            ->values();
        unset($datos['fotos_eliminar']);

        $fotosConservadas = $fotosActuales->reject(fn ($foto) => $fotosEliminar->contains($foto))->values();

        $fotosNuevas = [];
        if ($request->hasFile('fotos_empresa')) {
            $fotosNuevas = $this->guardarFotosEmpresa($request->file('fotos_empresa'), $datos['nombre']);
        } elseif ($request->hasFile('foto_empresa')) {
            $fotosNuevas = $this->guardarFotosEmpresa([$request->file('foto_empresa')], $datos['nombre']);
        }

        $galeriaFinal = $fotosConservadas
            ->concat($fotosNuevas)
            ->values();

        if ($galeriaFinal->count() > 5) {
            throw ValidationException::withMessages([
                'fotos_empresa' => 'Solo puedes tener un máximo de 5 imágenes por negocio.',
            ]);
        }

        $datos['fotos_empresa'] = $galeriaFinal->all();
        $datos['foto_empresa'] = $galeriaFinal->first() ?: null;

        $empresa->update($datos);
        $this->eliminarArchivosGaleria($fotosEliminar->all());

        return redirect()->route('dashboard')->with('success', 'El negocio se ha actualizado correctamente.');
    }

    public function destroy(Request $request, Empresa $empresa): RedirectResponse
    {
        $this->autorizarEmpresa($empresa);

        $request->validate([
            'confirmacion_eliminar' => ['required', 'in:ELIMINAR'],
        ]);

        $empresa->delete();

        return redirect()->route('dashboard')->with('success', 'El negocio se ha eliminado correctamente.');
    }

    public function vacaciones(Request $request, Empresa $empresa): RedirectResponse
    {
        $this->autorizarEmpresa($empresa);

        $datos = $request->validate([
            'vacaciones_desde' => ['required', 'date'],
            'vacaciones_hasta' => ['required', 'date', 'after_or_equal:vacaciones_desde'],
        ]);

        $empresa->update($datos);

        return redirect()->route('dashboard')->with('success', 'Las vacaciones del negocio se han guardado correctamente.');
    }

    public function toggleDesactivacion(Empresa $empresa): RedirectResponse
    {
        $this->autorizarEmpresa($empresa);

        $empresa->update([
            'desactivada' => !$empresa->desactivada,
        ]);

        $mensaje = $empresa->desactivada
            ? 'El negocio ha quedado desactivado y no se mostrará a los clientes.'
            : 'El negocio vuelve a estar activo y visible para los clientes.';

        return redirect()->route('dashboard')->with('success', $mensaje);
    }

    private function autorizarEmpresa(Empresa $empresa): void
    {
        abort_unless($empresa->id_Empresario === Auth::id(), 403);
    }

    private function guardarFotosEmpresa(array $archivos, string $nombreEmpresa): array
    {
        $nombreLimpio = preg_replace('/\s+/', '_', trim($nombreEmpresa));

        return collect($archivos)
            ->take(5)
            ->map(function ($archivo) use ($nombreLimpio) {
                $nombreFoto = time() . '_' . uniqid() . '_' . $nombreLimpio . '.' . $archivo->extension();
                $archivo->move(public_path('img/empresas'), $nombreFoto);
                return $nombreFoto;
            })
            ->values()
            ->all();
    }

    private function eliminarArchivosGaleria(array $fotos): void
    {
        collect($fotos)
            ->filter(fn ($foto) => is_string($foto) && trim($foto) !== '')
            ->each(function (string $foto): void {
                $ruta = public_path('img/empresas/' . $foto);
                if (File::exists($ruta)) {
                    File::delete($ruta);
                }
            });
    }
}
