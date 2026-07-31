<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipoInventarioRequest;
use App\Http\Requests\UpdateEquipoInventarioRequest;
use App\Models\EquipoInventario;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EquipoInventarioController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');

        $equipos = EquipoInventario::query()
            ->with('cliente')
            ->when($search, function ($query, $search) {
                return $query->where('codigo_mac', 'LIKE', "%{$search}%")
                    ->orWhere('marca', 'LIKE', "%{$search}%")
                    ->orWhere('modelo', 'LIKE', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('inventario-equipos.index', compact('equipos'));
    }

    public function create(): View
    {
        $clientes = Cliente::orderBy('nombres')->get();
        return view('inventario-equipos.create', [
            'equipo' => new EquipoInventario(),
            'clientes' => $clientes
        ]);
    }

    public function store(StoreEquipoInventarioRequest $request): RedirectResponse
    {
        EquipoInventario::create($request->validated());

        return redirect()
            ->route('inventario-equipos.index')
            ->with('success', 'Equipo registrado correctamente en el inventario.');
    }

    public function show(EquipoInventario $inventario_equipo): View
    {
        return view('inventario-equipos.show', ['equipo' => $inventario_equipo]);
    }

    public function edit(EquipoInventario $inventario_equipo): View
    {
        $clientes = Cliente::orderBy('nombres')->get();
        return view('inventario-equipos.edit', [
            'equipo' => $inventario_equipo,
            'clientes' => $clientes
        ]);
    }

    public function update(UpdateEquipoInventarioRequest $request, EquipoInventario $inventario_equipo): RedirectResponse
    {
        $inventario_equipo->update($request->validated());

        return redirect()
            ->route('inventario-equipos.index')
            ->with('success', 'Información del equipo actualizada correctamente.');
    }

    public function destroy(EquipoInventario $inventario_equipo): RedirectResponse
    {
        $inventario_equipo->delete();

        return redirect()
            ->route('inventario-equipos.index')
            ->with('success', 'Equipo eliminado del inventario.');
    }
}
