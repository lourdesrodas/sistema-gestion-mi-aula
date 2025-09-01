<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800 leading-tight">
            👩‍🎓 Alumnos registrados
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="table-auto w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2 text-left">Nombre</th>
                            <th class="border px-4 py-2 text-left">Email</th>
                            <th class="border px-4 py-2 text-left">Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($alumnos as $alumno)
                        <tr>
                            <td class="border px-4 py-2">{{ $alumno->name }}</td>
                            <td class="border px-4 py-2">{{ $alumno->email }}</td>
                            <td class="border px-4 py-2">
                                @if ($alumno->photo_path)
                                    <img src="{{ asset('storage/' . $alumno->photo_path) }}" alt="Foto" class="w-16 h-16 rounded-full object-cover">
                                @else
                                    <span class="text-gray-500 italic">Sin foto</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="border px-4 py-2 text-center text-gray-500">No hay alumnos registrados.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
