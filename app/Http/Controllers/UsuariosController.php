<?php

namespace App\Http\Controllers;

use App\Support\HorarioEmpresa;
use App\Models\User;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;

class UsuariosController extends Controller
{
    // AUTENTICACIÓN

    public function mostrarLogin() {
        return view('loginUsuario');
    }

    public function login(Request $request) {
        $credentials = [
            'email'    => $request->gmail,
            'password' => $request->contrasenya,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['gmail' => 'Correo o contraseña incorrectos.']);
    }

    public function seleccionarTipo() {
        return view('seleccionUsuario');
    }

    public function mostrarRegistro(Request $request) {
        $role = $request->query('tipo', 'cliente');
        return view('registroUsuario', compact('role'));
    }

    public function store(Request $request) {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'gmail' => 'required|email|unique:users,email',
            'contrasenya' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'role' => 'required|in:cliente,empresario'
        ], [
            'gmail.unique' => 'Este correo ya está registrado.',
            'contrasenya.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'contrasenya.letters' => 'La contraseña debe incluir al menos una letra.',
            'contrasenya.mixed' => 'La contraseña debe incluir mayúsculas y minúsculas.',
            'contrasenya.numbers' => 'La contraseña debe incluir al menos un número.',
            'contrasenya.symbols' => 'La contraseña debe incluir al menos un carácter especial.',
        ]);

        $user = User::create([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'email' => $request->gmail,
            'password' => Hash::make($request->contrasenya),
            'telefono' => $request->telefono,
            'role' => $request->role,
        ]);

        Auth::login($user);
        return redirect()->route('login')->with('success', '¡Registro completado! Ahora puedes iniciar sesión.');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // GESTIÓN DE EMPRESAS (EMPRESARIOS)

    /**
     * Muestra el formulario de registro de empresa
     */
    public function crearEmpresa() {
        return view('Empresarios.crearEmpresa');
    }

    /**
     * Guarda la empresa en la base de datos
     */
    public function guardarEmpresa(Request $request) {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'CIF' => ['required', 'regex:/^[A-Za-z][0-9]{8}$/', 'unique:empresas,CIF'],
            'ciudad' => 'required|string',
            'direccion' => 'required|string',
            'Horario' => 'required|string|max:100',
            'id_categoria' => 'required|integer',
            'dias_apertura' => 'required|array|min:1',
            'dias_apertura.*' => 'integer|between:1,7',
            'max_citas_simultaneas' => 'required|integer|min:1|max:50',
            'foto_empresa' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'fotos_empresa' => 'nullable|array|max:5',
            'fotos_empresa.*' => 'image|mimes:jpeg,png,jpg|max:2048',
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

        $diasApertura = collect($datos['dias_apertura'])
            ->map(fn ($dia) => (int) $dia)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $empresa = new Empresa();
        $empresa->nombre = $datos['nombre'];
        $empresa->CIF = $datos['CIF'];
        $empresa->Horario = $datos['Horario'];
        $empresa->ciudad = $datos['ciudad'];
        $empresa->direccion = $datos['direccion'];
        $empresa->id_categoria = $datos['id_categoria'];
        $empresa->dias_apertura = $diasApertura;
        $empresa->max_citas_simultaneas = (int) $datos['max_citas_simultaneas'];
        $empresa->desactivada = false;
        $empresa->vacaciones_desde = null;
        $empresa->vacaciones_hasta = null;
        // Asignamos el ID del usuario logueado como dueño
        $empresa->id_Empresario = Auth::id();

        // Manejo de la foto (Opcional)
        $fotosGuardadas = [];
        if ($request->hasFile('fotos_empresa')) {
            $fotosGuardadas = $this->guardarFotosEmpresa($request->file('fotos_empresa'), $datos['nombre']);
        } elseif ($request->hasFile('foto_empresa')) {
            $fotosGuardadas = $this->guardarFotosEmpresa([$request->file('foto_empresa')], $datos['nombre']);
        }

        if (!empty($fotosGuardadas)) {
            $empresa->fotos_empresa = $fotosGuardadas;
            $empresa->foto_empresa = $fotosGuardadas[0];
        }

        $empresa->save();

        return redirect()->route('dashboard')->with('success', 'Empresa registrada correctamente.');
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
}
