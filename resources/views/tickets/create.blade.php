<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar nueva solicitud
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form method="POST" action="{{ route('tickets.store') }}">
                    @csrf

                    <!-- Título -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Título de la solicitud
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            class="w-full mt-1 rounded-md border-gray-300 shadow-sm"
                            required
                        >

                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Descripción -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Descripción del problema
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="w-full mt-1 rounded-md border-gray-300 shadow-sm"
                            required
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Categoría -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Categoría
                        </label>

                        <select
                            name="category"
                            class="w-full mt-1 rounded-md border-gray-300 shadow-sm"
                            required
                        >
                            <option value="">Seleccionar categoría</option>
                            <option value="hardware">Hardware</option>
                            <option value="software">Software</option>
                            <option value="red">Red</option>
                            <option value="otros">Otros</option>
                        </select>

                        @error('category')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Prioridad -->
                    <div class="mb-6">
                        <label class="block font-medium text-sm text-gray-700">
                            Prioridad
                        </label>

                        <select
                            name="priority"
                            class="w-full mt-1 rounded-md border-gray-300 shadow-sm"
                            required
                        >
                            <option value="">Seleccionar prioridad</option>
                            <option value="baja">Baja</option>
                            <option value="media">Media</option>
                            <option value="alta">Alta</option>
                        </select>

                        @error('priority')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Botones -->
<div class="flex items-center gap-3 mt-6">

    <button
        type="submit"
        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 cursor-pointer"
    >
        Registrar solicitud
    </button>

    <a
        href="{{ route('tickets.index') }}"
        class="text-gray-600 hover:text-gray-900"
    >
        Cancelar
    </a>

</div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
