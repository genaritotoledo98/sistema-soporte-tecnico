<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar solicitud de soporte
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Título</label>
                        <input type="text" name="title"
                            value="{{ old('title', $ticket->title) }}"
                            class="w-full rounded-md border-gray-300" required>
                        @error('title')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Descripción</label>
                        <textarea name="description" rows="4"
                            class="w-full rounded-md border-gray-300" required>{{ old('description', $ticket->description) }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Categoría</label>
                        <select name="category" class="w-full rounded-md border-gray-300" required>
                            @foreach (['hardware', 'software', 'red', 'otros'] as $category)
                                <option value="{{ $category }}"
                                    {{ old('category', $ticket->category) == $category ? 'selected' : '' }}>
                                    {{ ucfirst($category) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Prioridad</label>
                        <select name="priority" class="w-full rounded-md border-gray-300" required>
                            @foreach (['baja', 'media', 'alta'] as $priority)
                                <option value="{{ $priority }}"
                                    {{ old('priority', $ticket->priority) == $priority ? 'selected' : '' }}>
                                    {{ ucfirst($priority) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                        style="background-color: green; color: white; padding: 10px 18px; border-radius: 6px;">
                        Guardar cambios
                    </button>

                    <a href="{{ route('tickets.index') }}"
                        class="ml-3 text-gray-600 underline">
                        Cancelar
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
