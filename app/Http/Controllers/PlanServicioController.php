<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlanServicioRequest;
use App\Http\Requests\UpdatePlanServicioRequest;
use App\Models\PlanServicio;
use Illuminate\Http\Request;

class PlanServicioController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $planes = PlanServicio::query()
            ->when($search, function ($query, $search) {
                return $query->where('nombre_plan', 'LIKE', "%{$search}%")
                    ->orWhere('descripcion', 'LIKE', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('planes-servicio.index', compact('planes'));
    }

    public function create()
    {
        return view('planes-servicio.create', ['plan' => new PlanServicio()]);
    }

    public function store(StorePlanServicioRequest $request)
    {
        PlanServicio::create($request->validated());

        return redirect()
            ->route('planes-servicio.index')
            ->with('success', 'Plan de servicio creado correctamente.');
    }

    public function show(PlanServicio $planes_servicio)
    {
        return view('planes-servicio.show', ['plan' => $planes_servicio]);
    }

    public function edit(PlanServicio $planes_servicio)
    {
        return view('planes-servicio.edit', ['plan' => $planes_servicio]);
    }

    public function update(UpdatePlanServicioRequest $request, PlanServicio $planes_servicio)
    {
        $planes_servicio->update($request->validated());

        return redirect()
            ->route('planes-servicio.index')
            ->with('success', 'Plan de servicio actualizado correctamente.');
    }

    public function destroy(PlanServicio $planes_servicio)
    {
        $planes_servicio->delete();

        return redirect()
            ->route('planes-servicio.index')
            ->with('success', 'Plan de servicio eliminado correctamente.');
    }
}
