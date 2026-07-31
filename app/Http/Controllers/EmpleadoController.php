<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;
use App\Models\Empleado;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class EmpleadoController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');

        $empleados = Empleado::query()
            ->when($search, function ($query, $search) {
                return $query->where('identificacion', 'LIKE', "%{$search}%")
                    ->orWhere('nombre_completo', 'LIKE', "%{$search}%")
                    ->orWhere('cargo', 'LIKE', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('empleados.index', compact('empleados'));
    }

    public function create(): View
    {
        return view('empleados.create', ['empleado' => new Empleado()]);
    }

    public function store(StoreEmpleadoRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $password = $request->input('password', 'tecnico123');
        $email = $request->input('email');

        $empleado = Empleado::create($validated);

        Usuario::create([
            'name' => $empleado->nombre_completo,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'tecnico',
            'empleado_id' => $empleado->id
        ]);

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado y usuario creados correctamente. Contraseña: ' . $password);
    }

    public function show(Empleado $empleado): View
    {
        return view('empleados.show', compact('empleado'));
    }

    public function edit(Empleado $empleado): View
    {
        return view('empleados.edit', compact('empleado'));
    }

    public function update(UpdateEmpleadoRequest $request, Empleado $empleado): RedirectResponse
    {
        $empleado->update($request->validated());

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Información del empleado actualizada correctamente.');
    }

    public function destroy(Empleado $empleado): RedirectResponse
    {
        $empleado->delete();

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado eliminado del sistema.');
    }
}
