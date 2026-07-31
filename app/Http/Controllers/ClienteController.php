<?php

namespace App\Http\Controllers;

use App\Events\ClienteCreado;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use App\Models\PlanServicio;
use App\Models\ServicioAdicional;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $clientes = Cliente::query()
            ->when($search, function ($query, $search) {
                return $query->where('documento_identidad', 'LIKE', "%{$search}%")
                    ->orWhere('nombres', 'LIKE', "%{$search}%")
                    ->orWhere('apellidos', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        $serviciosAdicionales = ServicioAdicional::all();
        $planes = PlanServicio::all();
        return view('clientes.create', [
            'cliente' => new Cliente(),
            'serviciosAdicionales' => $serviciosAdicionales,
            'planes' => $planes
        ]);
    }

    public function store(StoreClienteRequest $request)
    {
        $validated = $request->validated();
        $password = $request->input('password', 'cliente123');

        $cliente = Cliente::create($validated);

        if ($request->has('servicios')) {
            $cliente->serviciosAdicionales()->attach($request->servicios);
        }

        event(new ClienteCreado($cliente, $password));

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente creado correctamente. La factura se generará en breve.');
    }

    public function show(Cliente $cliente)
    {
        $cliente->load(['serviciosAdicionales', 'plan']);
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        $serviciosAdicionales = ServicioAdicional::all();
        $planes = PlanServicio::all();
        $cliente->load('serviciosAdicionales');
        return view('clientes.edit', compact('cliente', 'serviciosAdicionales', 'planes'));
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());

        $cliente->serviciosAdicionales()->sync($request->servicios ?? []);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('success', 'Cliente enviado a la papelera (Soft Delete).');
    }

    public function papelera()
    {
        $eliminados = Cliente::onlyTrashed()->paginate(10);
        return view('clientes.papelera', compact('eliminados'));
    }

    public function restaurar($id)
    {
        $cliente = Cliente::onlyTrashed()->findOrFail($id);
        $cliente->restore();
        return back()->with('success', 'Cliente restaurado correctamente.');
    }
}
