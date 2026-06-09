@php
                                            $statusColors = [
                                                'pendiente' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                'confirmada' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                'completada' => 'bg-green-100 text-green-800 border-green-200',
                                                'no_asistio' => 'bg-gray-100 text-gray-500 border-gray-200',
                                            ];
                                            $colorClass = $statusColors[$cita->status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                                        @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-mystic-dark leading-tight">
            {{ __('Gestionar Mantenimiento') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-background min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-surface overflow-hidden shadow-sm sm:rounded-2xl border border-mystic-light">
                <div class="p-8 text-gray-900">
                    
                    <div class="mb-8 p-4 bg-gemini-light rounded-lg border border-gemini-blue/20">
                        <h3 class="text-sm font-bold text-gemini-dark uppercase tracking-wider mb-2">Datos del Cliente</h3>
                        <p class="text-gray-800"><span class="font-semibold">Nombre:</span> {{ $cita->user->name }}</p>
                        <p class="text-gray-800"><span class="font-semibold">Correo:</span> {{ $cita->user->email }}</p>
                    </div>

                    <form action="{{ route('admin.update', $cita->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div class="md:col-span-2">
                                <label for="technician_id" class="block text-sm font-medium text-gray-700">Técnico Responsable</label>
                                <select name="technician_id" id="technician_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                                    <option value="">-- Sin Asignar --</option>
                                    @foreach($tecnicos as $tecnico)
                                        <option value="{{ $tecnico->id }}" {{ $cita->technician_id == $tecnico->id ? 'selected' : '' }}>
                                            {{ $tecnico->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">Estado del Mantenimiento</label>
                                <select name="status" id="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                                    <option value="pendiente" {{ $cita->status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="confirmada" {{ $cita->status == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                                    <option value="completada" {{ $cita->status == 'completada' ? 'selected' : '' }}>Completada</option>
                                    <option value="no_asistio" {{ $cita->status == 'no_asistio' ? 'selected' : '' }}>No asistió</option>
                                </select>
                            </div>

                            <div>
                                <label for="scheduled_date" class="block text-sm font-medium text-gray-700">Fecha y Hora Programada</label>
                                <input type="datetime-local" name="scheduled_date" id="scheduled_date" value="{{ $cita->scheduled_date }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                            </div>

                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700">Tipo de Servicio</label>
                                <select name="type" id="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                                    <option value="preventivo" {{ $cita->type == 'preventivo' ? 'selected' : '' }}>Preventivo</option>
                                    <option value="correctivo" {{ $cita->type == 'correctivo' ? 'selected' : '' }}>Correctivo</option>
                                </select>
                            </div>

                            <div>
                                <label for="equipment_type" class="block text-sm font-medium text-gray-700">Tipo de Equipo(s)</label>
                                <input type="text" name="equipment_type" id="equipment_type" value="{{ $cita->equipment_type }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                            </div>

                            <div>
                                <label for="equipment_count" class="block text-sm font-medium text-gray-700">Cantidad de Equipos</label>
                                <input type="number" name="equipment_count" id="equipment_count" value="{{ $cita->equipment_count }}" min="1" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end space-x-3">
                            <a href="{{ route('admin.agenda') }}" class="px-6 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemini-blue transition-all duration-200">
                                Cancelar
                            </a>
                            <button type="submit" class="px-6 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-gemini-blue to-mystic-purple hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-mystic-purple transition-all duration-200">
                                Guardar Cambios
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>