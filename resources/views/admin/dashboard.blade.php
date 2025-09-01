<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard del Administrador') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <!-- Aquí es donde se inserta el código de la tabla de alumnos -->
                <div class="p-6 text-gray-900">
                    <a href="{{ route('admin.alumnos') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded mb-6">
                        📋 Ver listado completo de alumnos inscriptos
                    </a>

                    <h1 class="text-3xl font-bold text-gray-800 mb-6">Alumnos Registrados</h1>
                    <hr class="mb-6 border-gray-200">

                    <!-- 👇 Enlace simple para probar -->
                    <p><a href="{{ route('admin.alumnos') }}">Ver listado completo de alumnos</a></p>

                    <!-- Comienza la tabla de alumnos -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
                            <thead class="bg-gray-200">
                                <tr>
                                    <!-- Encabezados de la tabla -->
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600 uppercase tracking-wider">Nombre Completo</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600 uppercase tracking-wider">Perfil</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                
            
                                @forelse($students as $students)
                                <tr>
                                    <td class="py-4 px-4 text-sm text-gray-700">{{ $students->id }}</td>
                                    <td class="py-4 px-4 text-sm text-gray-700">{{ $students->name }}</td>
                                    <td class="py-4 px-4 text-sm">
                                        <!-- Enlace al perfil del alumno.
                                             Asegúrate de que la ruta 'profile.show' esté definida en tu archivo routes/web.php -->
                                        <a href="{{ route('profile.show', $students->id) }}" class="text-blue-500 hover:text-blue-600 font-medium">
                                            Ver Perfil
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <!-- Si no hay alumnos registrados, se muestra este mensaje -->
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-gray-500 text-sm italic">
                                        No hay alumnos registrados aún.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>