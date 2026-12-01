
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis solicitudes de soporte técnico
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Mensaje de éxito -->
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">
                        Lista de solicitudes
                    </h3>

                    <a href="{{ route('tickets.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        + Nueva solicitud
                    </a>
                </div>

                @if ($tickets->isEmpty())
                    <p class="text-gray-600">
                        Todavía no tienes solicitudes registradas.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left">Título</th>
                                    <th class="px-4 py-3 text-left">Categoría</th>
                                    <th class="px-4 py-3 text-left">Prioridad</th>
                                    <th class="px-4 py-3 text-left">Estado</th>
                                    <th class="px-4 py-3 text-left">Fecha</th>
                                    <th class="px-4 py-3 text-left">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($tickets as $ticket)
                                    <tr class="border-t">
                                        <td class="px-4 py-3">
                                            {{ $ticket->title }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ ucfirst($ticket->category) }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ ucfirst($ticket->priority) }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ ucfirst($ticket->status) }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $ticket->created_at->format('d/m/Y') }}
                                        </td>

                                        <!-- Acciones -->
                                        <td class="px-4 py-3">
                                            <div class="flex flex-col gap-2">

                                                <!-- Botón editar -->
                                                <a href="{{ route('tickets.edit', $ticket) }}"
                                                   style="display:block; background-color:blue; color:white; padding:8px 12px; border-radius:6px; text-align:center;">
                                                    Editar
                                                </a>

                                                <!-- Botón eliminar -->
                                                <form method="POST"
                                                      action="{{ route('tickets.destroy', $ticket) }}"
                                                      onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta solicitud?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            style="display:block; background-color:red; color:white; padding:8px 12px; border-radius:6px; width:100%; cursor:pointer;">
                                                        Eliminar
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>

