<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketSoporteRequest;
use App\Http\Requests\UpdateTicketSoporteRequest;
use App\Models\TicketSoporte;
use App\Models\Cliente;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TicketSoporteController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $search = $request->get('search');
        $user = $request->user();

        $query = TicketSoporte::query()->with(['cliente', 'tecnico']);

        if ($user->role === 'tecnico') {
            $query->where('tecnico_id', $user->empleado_id);
        } elseif ($user->role === 'cliente') {
            $query->where('cliente_id', $user->cliente_id);
        }

        $tickets = $query->when($search, function ($query, $search) {
                return $query->where('numero_ticket', 'LIKE', "%{$search}%")
                    ->orWhereHas('cliente', function ($q) use ($search) {
                        $q->where('nombres', 'LIKE', "%{$search}%")
                            ->orWhere('apellidos', 'LIKE', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tickets-soporte.index', compact('tickets'));
    }

    public function create(): View
    {
        $this->authorize('create', TicketSoporte::class);

        $clientes = Cliente::orderBy('nombres')->get();
        $tecnicos = Empleado::where('cargo', 'LIKE', '%Técnico%')
                            ->orWhere('cargo', 'LIKE', '%Soporte%')
                            ->orderBy('nombre_completo')
                            ->get();

        if ($tecnicos->isEmpty()) {
            $tecnicos = Empleado::orderBy('nombre_completo')->get();
        }

        return view('tickets-soporte.create', [
            'ticket' => new TicketSoporte(['fecha_reporte' => now(), 'estado' => 'abierto']),
            'clientes' => $clientes,
            'tecnicos' => $tecnicos
        ]);
    }

    public function store(StoreTicketSoporteRequest $request): RedirectResponse
    {
        $this->authorize('create', TicketSoporte::class);

        $data = $request->validated();

        if ($request->user()->role === 'cliente') {
            $data['cliente_id'] = $request->user()->cliente_id;
            $tecnico = Empleado::where('cargo', 'LIKE', '%Técnico%')->first() ?? Empleado::first();
            $data['tecnico_id'] = $tecnico->id;
            $data['estado'] = 'abierto';
        }

        TicketSoporte::create($data);

        return redirect()
            ->route('tickets-soporte.index')
            ->with('success', 'Ticket de soporte creado correctamente.');
    }

    public function show(TicketSoporte $tickets_soporte): View
    {
        $this->authorize('view', $tickets_soporte);
        return view('tickets-soporte.show', ['ticket' => $tickets_soporte]);
    }

    public function edit(TicketSoporte $tickets_soporte): View
    {
        $this->authorize('update', $tickets_soporte);
        $clientes = Cliente::orderBy('nombres')->get();
        $tecnicos = Empleado::orderBy('nombre_completo')->get();

        return view('tickets-soporte.edit', [
            'ticket' => $tickets_soporte,
            'clientes' => $clientes,
            'tecnicos' => $tecnicos
        ]);
    }

    public function update(UpdateTicketSoporteRequest $request, TicketSoporte $tickets_soporte): RedirectResponse
    {
        $this->authorize('update', $tickets_soporte);
        $tickets_soporte->update($request->validated());

        return redirect()
            ->route('tickets-soporte.index')
            ->with('success', 'Ticket actualizado correctamente.');
    }

    public function destroy(TicketSoporte $tickets_soporte): RedirectResponse
    {
        $this->authorize('delete', $tickets_soporte);
        $tickets_soporte->delete();

        return redirect()
            ->route('tickets-soporte.index')
            ->with('success', 'Ticket eliminado correctamente.');
    }
}
