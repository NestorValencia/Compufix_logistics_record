<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-mystic-dark leading-tight">
                {{ __('Mis Citas Programadas') }}
            </h2>
            <a href="{{ route('citas.pdf') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-mystic-purple focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2 text-gemini-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Descargar PDF
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-background min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ route('client.agendar') }}" class="px-4 py-2 bg-gradient-to-r from-gemini-blue to-mystic-purple text-white rounded-lg shadow hover:opacity-90 transition-opacity text-sm font-medium">
                    + Agendar Nueva Cita
                </a>
            </div>

            <div class="bg-surface overflow-hidden shadow-sm sm:rounded-2xl border border-mystic-light">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div class="mb-6 px-4 py-3 leading-normal text-mystic-dark bg-mystic-light rounded-lg border border-mystic-purple/20" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @forelse($citas as $cita)
                        <div class="mb-4 border border-gray-100 rounded-xl p-5 hover:shadow-md transition-shadow duration-200 bg-white">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gemini-light text-gemini-dark">
                                        Mantenimiento {{ ucfirst($cita->type) }}
                                    </span>
                                    <h3 class="mt-3 text-lg font-bold text-gray-800">
                                        {{ $cita->equipment_count }}x {{ $cita->equipment_type }}
                                    </h3>
                                    <p class="text-sm text-gray-500 mt-1">
                                        <span class="font-medium">Fecha:</span> 
                                        {{ \Carbon\Carbon::parse($cita->scheduled_date)->format('d/m/Y \a \l\a\s h:i A') }}
                                    </p>
                                </div>
                                <div class="text-right">
    @php
        $statusColors = [
            'pendiente' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'confirmada' => 'bg-blue-100 text-blue-800 border-blue-200',
            'completada' => 'bg-green-100 text-green-800 border-green-200',
            'no_asistio' => 'bg-gray-100 text-gray-500 border-gray-200',
        ];
        $colorClass = $statusColors[$cita->status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
    @endphp
    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $colorClass }}">
        {{ ucfirst($cita->status) }}
    </span>
</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Sin citas</h3>
                            <p class="mt-1 text-sm text-gray-500">No tienes mantenimientos programados en este momento.</p>
                        </div>
                    @endforelse
                    
                </div>
            </div>

        </div>
    </div>
</x-app-layout>