<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    // Mostrar las solicitudes del usuario
    public function index()
    {
        $tickets = auth()->user()
            ->supportTickets()
            ->latest()
            ->get();

        return view('tickets.index', compact('tickets'));
    }

    // Mostrar formulario para crear una solicitud
    public function create()
    {
        return view('tickets.create');
    }

    // Mostrar formulario para editar una solicitud
    public function edit(SupportTicket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para editar esta solicitud.');
        }

        return view('tickets.edit', compact('ticket'));
    }

    // Actualizar una solicitud
    public function update(Request $request, SupportTicket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para editar esta solicitud.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:hardware,software,red,otros',
            'priority' => 'required|in:baja,media,alta',
        ]);

        $ticket->update($validated);

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Solicitud actualizada correctamente.');
    }

    // Eliminar una solicitud
    public function destroy(SupportTicket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para eliminar esta solicitud.');
        }

        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Solicitud eliminada correctamente.');
    }

    // Guardar una nueva solicitud
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:hardware,software,red,otros',
            'priority' => 'required|in:baja,media,alta',
        ]);

        auth()->user()->supportTickets()->create($validated);

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Solicitud registrada correctamente.');
    }

    // Mostrar todas las solicitudes para el administrador
    public function adminIndex(Request $request)
    {
        $query = SupportTicket::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->get();

        $counts = [
            'pendiente' => SupportTicket::where('status', 'pendiente')->count(),
            'en proceso' => SupportTicket::where('status', 'en proceso')->count(),
            'resuelto' => SupportTicket::where('status', 'resuelto')->count(),
        ];

        return view('admin.tickets.index', compact('tickets', 'counts'));
    }

    // Cambiar el estado de una solicitud
    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:pendiente,en proceso,resuelto',
        ]);

        $ticket->update($validated);

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Estado de la solicitud actualizado correctamente.');
    }
}

