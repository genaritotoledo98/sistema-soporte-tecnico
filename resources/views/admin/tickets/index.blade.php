<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel de administración - Solicitudes de soporte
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

            <!-- Contadores -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

                <div class="bg-yellow-100 p-5 rounded-lg shadow">
                    <h3 class="text-gray-700 font-semibold">Pendientes</h3>
                    <p class="text-3xl font-bold text-yellow-700">
                        {{ $counts['pendiente'] }}
                    </p>
                </div>

                <div class="bg-blue-100 p-5 rounded-lg shadow">
                    <h3 class="text-gray-700 font-semibold">En proceso</h3>
                    <p class="text-3xl font-bold text-blue-700">
                        {{ $counts['en proceso'] }}
                    </p>
                </div>

                <div class="bg-green-100 p-5 rounded-lg shadow">
                    <h3 class="text-gray-700 font-semibold">Resueltas</h3>
                    <p class="text-3xl font-bold text-green-700">
                        {{ $counts['resuelto'] }}
                    </p>
                </div>

            </div>

            <!-- Tabla de solicitudes -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-semibold mb-6">
                    Todas las solicitudes
                </h3>

                <!-- Filtro por estado -->
                <form method="GET"
                      action="{{ route('admin.tickets.index') }}"
                      class="mb-6 flex flex-wrap gap-3">

                    <select name="status"
                            class="rounded-md border-gray-300 shadow-sm">

                        <option value="">Todos los estados</option>

                        <option value="pendiente"
                            {{ request('status') == 'pendiente' ? 'selected' : '' }}>
                            Pendiente
                        </option>

                        <option value="en proceso"
                            {{ request('status') == 'en proceso' ? 'selected' : '' }}>
                            En proceso
                        </option>

                        <option value="resuelto"
                            {{ request('status') == 'resuelto' ? 'selected' : '' }}>
                            Resuelto
                        </option>

                    </select>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Filtrar
                    </button>

                    <a href="{{ route('admin.tickets.index') }}"
                       class="text-gray-600 px-3 py-2">
                        Limpiar
                    </a>

                </form>

                <!-- Tabla -->
                <div class="overflow-x-auto">

                    <table class="min-w-full border border-gray-200">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Usuario</th>
                                <th class="px-4 py-3 text-left">Título</th>
                                <th class="px-4 py-3 text-left">Categoría</th>
                                <th class="px-4 py-3 text-left">Prioridad</th>
                                <th class="px-4 py-3 text-left">Estado</th>
                                <th class="px-4 py-3 text-left">Fecha</th>
                                <th class="px-4 py-3 text-left">Actualizar</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($tickets as $ticket)

                                <tr class="border-t">

                                    <!-- Usuario -->
                                    <td class="px-4 py-3">
                                        {{ $ticket->user->name }}
                                        <br>
                                        <span class="text-sm text-gray-500">
                                            {{ $ticket->user->email }}
                                        </span>
                                    </td>

                                    <!-- Título -->
                                    <td class="px-4 py-3">
                                        {{ $ticket->title }}
                                    </td>

                                    <!-- Categoría -->
                                    <td class="px-4 py-3">
                                        {{ ucfirst($ticket->category) }}
                                    </td>

                                    <!-- Prioridad -->
                                    <td class="px-4 py-3">
                                        {{ ucfirst($ticket->priority) }}
                                    </td>

                                    <!-- Estado -->
                                    <td class="px-4 py-3">
                                        {{ ucfirst($ticket->status) }}
                                    </td>

                                    <!-- Fecha -->
                                    <td class="px-4 py-3">
                                        {{ $ticket->created_at->format('d/m/Y') }}
                                    </td>

                                    <!-- Actualizar estado -->
                                    <td class="px-4 py-3">

                                        <form method="POST"
                                              action="{{ route('admin.tickets.updateStatus', $ticket) }}"
                                              class="flex flex-col gap-2">

                                            @csrf
                                            @method('PATCH')

                                            <select name="status"
                                                    class="rounded-md border-gray-300 text-sm w-full">

                                                <option value="pendiente"
                                                    {{ $ticket->status == 'pendiente' ? 'selected' : '' }}>
                                                    Pendiente
                                                </option>

                                                <option value="en proceso"
                                                    {{ $ticket->status == 'en proceso' ? 'selected' : '' }}>
                                                    En proceso
                                                </option>

                                                <option value="resuelto"
                                                    {{ $ticket->status == 'resuelto' ? 'selected' : '' }}>
                                                    Resuelto
                                                </option>

                                            </select>

                                            <button type="submit"
        style="display: block; background-color: green; color: white; padding: 12px 20px; border-radius: 8px; margin-top: 10px; cursor: pointer;">
    GUARDAR CAMBIOS
</button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7"
                                        class="px-4 py-6 text-center text-gray-500">
                                        No hay solicitudes registradas.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>

