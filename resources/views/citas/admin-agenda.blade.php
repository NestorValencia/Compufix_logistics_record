<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-mystic-dark leading-tight">
            {{ __('Agenda General de Mantenimientos (Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-background min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-surface overflow-hidden shadow-sm sm:rounded-2xl border border-mystic-light">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    
                    @if(session('success'))
                        <div class="mb-6 px-4 py-3 leading-normal text-mystic-dark bg-mystic-light rounded-lg border border-mystic-purple/20" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gemini-light rounded-t-lg">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gemini-dark uppercase tracking-wider">Cliente</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gemini-dark uppercase tracking-wider">Servicio y Equipos</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gemini-dark uppercase tracking-wider">Fecha Programada</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gemini-dark uppercase tracking-wider">Técnico Asignado</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gemini-dark uppercase tracking-wider">Estado</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gemini-dark uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($citas as $cita)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $cita->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $cita->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-mystic-light text-mystic-dark border border-mystic-purple/20">
                                            {{ ucfirst($cita->type) }}
                                        </span>
                                        <div class="text-sm text-gray-900 mt-1 font-medium">{{ $cita->equipment_count }}x {{ $cita->equipment_type }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($cita->scheduled_date)->format('d/m/Y h:i A') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($cita->technician)
                                            <span class="font-bold text-gemini-blue">{{ $cita->technician->name }}</span>
                                        @else
                                            <span class="text-red-400 italic text-xs border border-red-200 bg-red-50 px-2 py-1 rounded">Sin asignar</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusColors = [
                                                'pendiente' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                'confirmada' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                'completada' => 'bg-green-100 text-green-800 border-green-200',
                                                'no_asistio' => 'bg-gray-100 text-gray-500 border-gray-200',
                                            ];
                                            $colorClass = $statusColors[$cita->status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                                        @endphp
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full border {{ $colorClass }}">
                                            {{ ucfirst($cita->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.edit', $cita->id) }}" class="text-mystic-purple hover:text-gemini-blue transition-colors font-bold flex justify-end items-center">
                                            Gestionar
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="h-10 w-10 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                            </svg>
                                            <p>La agenda está vacía en este momento.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $citas->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>