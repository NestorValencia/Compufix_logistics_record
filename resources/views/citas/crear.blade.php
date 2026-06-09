<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-mystic-dark leading-tight">
            {{ __('Agendar Nuevo Mantenimiento') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-background min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-surface overflow-hidden shadow-sm sm:rounded-2xl border border-mystic-light">
                <div class="p-8 text-gray-900">
                    
                    <form action="{{ route('client.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700">Tipo de Servicio</label>
                                <select name="type" id="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                                    <option value="" disabled selected>Selecciona una opción...</option>
                                    <option value="preventivo">Mantenimiento Preventivo</option>
                                    <option value="correctivo">Mantenimiento Correctivo</option>
                                </select>
                            </div>

                            <div>
                                <label for="scheduled_date" class="block text-sm font-medium text-gray-700">Fecha y Hora Preferida</label>
                                <input type="datetime-local" name="scheduled_date" id="scheduled_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                            </div>

                            <div>
                                <label for="equipment_type" class="block text-sm font-medium text-gray-700">Tipo de Equipo(s)</label>
                                <input type="text" name="equipment_type" id="equipment_type" placeholder="Ej. Laptops Dell, Servidor HP, etc." required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                            </div>

                            <div>
                                <label for="equipment_count" class="block text-sm font-medium text-gray-700">Cantidad de Equipos</label>
                                <input type="number" name="equipment_count" id="equipment_count" min="1" value="1" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-light">
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end">
                            <button type="submit" class="px-6 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-gemini-blue to-mystic-purple hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-mystic-purple transition-all duration-200">
                                Confirmar y Agendar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>