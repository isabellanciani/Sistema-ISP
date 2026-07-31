<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Factura;
use App\Models\TicketSoporte;
use Illuminate\Http\Request;

class PapeleraController extends Controller
{
    public function index()
    {
        $clientes = Cliente::onlyTrashed()->get();
        $facturas = Factura::onlyTrashed()->get();
        $tickets = TicketSoporte::onlyTrashed()->get();

        return view('modulos.papelera', compact('clientes', 'facturas', 'tickets'));
    }

    public function restaurarCliente($id)
    {
        Cliente::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Cliente restaurado con éxito.');
    }

    public function restaurarFactura($id)
    {
        Factura::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Factura restaurada con éxito.');
    }

    public function restaurarTicket($id)
    {
        TicketSoporte::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Ticket restaurado con éxito.');
    }
}
