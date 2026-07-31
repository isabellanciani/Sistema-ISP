<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFacturaRequest;
use App\Http\Requests\UpdateFacturaRequest;
use App\Models\Factura;
use App\Models\Cliente;
use App\Models\PlanServicio;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FacturaController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $search = $request->get('search');
        $user = $request->user();

        $query = Factura::query()->with(['cliente', 'plan']);

        if ($user->role === 'cliente') {
            $query->where('cliente_id', $user->cliente_id);
        }

        $facturas = $query->when($search, function ($query, $search) {
                return $query->where('numero_factura', 'LIKE', "%{$search}%")
                    ->orWhereHas('cliente', function ($q) use ($search) {
                        $q->where('nombres', 'LIKE', "%{$search}%")
                            ->orWhere('apellidos', 'LIKE', "%{$search}%")
                            ->orWhere('documento_identidad', 'LIKE', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('facturacion.index', compact('facturas'));
    }

    public function create(): View
    {
        $this->authorize('create', Factura::class);
        $clientes = Cliente::orderBy('nombres')->get();
        $planes = PlanServicio::orderBy('nombre_plan')->get();

        return view('facturacion.create', [
            'factura' => new Factura([
                'fecha_emision' => now(),
                'fecha_vencimiento' => now()->addDays(15),
                'estado' => 'pendiente'
            ]),
            'clientes' => $clientes,
            'planes' => $planes
        ]);
    }

    public function store(StoreFacturaRequest $request): RedirectResponse
    {
        $this->authorize('create', Factura::class);
        Factura::create($request->validated());

        return redirect()
            ->route('facturacion.index')
            ->with('success', 'Factura generada correctamente.');
    }

    public function show(Factura $facturacion): View
    {
        $this->authorize('view', $facturacion);
        return view('facturacion.show', ['factura' => $facturacion]);
    }

    public function edit(Factura $facturacion): View
    {
        $this->authorize('update', $facturacion);
        $clientes = Cliente::orderBy('nombres')->get();
        $planes = PlanServicio::orderBy('nombre_plan')->get();

        return view('facturacion.edit', [
            'factura' => $facturacion,
            'clientes' => $clientes,
            'planes' => $planes
        ]);
    }

    public function update(UpdateFacturaRequest $request, Factura $facturacion): RedirectResponse
    {
        $this->authorize('update', $facturacion);
        $facturacion->update($request->validated());

        return redirect()
            ->route('facturacion.index')
            ->with('success', 'Factura actualizada correctamente.');
    }

    public function destroy(Factura $facturacion): RedirectResponse
    {
        $this->authorize('delete', $facturacion);
        $facturacion->delete();

        return redirect()
            ->route('facturacion.index')
            ->with('success', 'Factura eliminada correctamente.');
    }
}
