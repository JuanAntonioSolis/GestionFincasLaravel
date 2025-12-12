<x-layout>
    <div class="w-full max-w-6xl mx-auto px-4 py-8">
        <div class="bg-white dark:bg-[#141414] shadow-lg rounded-2xl p-6">
            <h1 class="text-3xl font-bold mb-6">Catálogo de Tipos de Cultivo</h1>

            <!-- Filtro por ciclo -->
            <div class="mb-6">
                <form method="GET" action="{{ route('tipos-cultivo') }}" class="flex gap-4 items-end">
                    <div class="flex-1 max-w-xs">
                        <label class="block text-sm font-medium mb-2">Filtrar por ciclo:</label>
                        <select name="ciclo" class="w-full px-4 py-2 border rounded-lg" onchange="this.form.submit()">
                            <option value="">Todos los ciclos</option>
                            <option value="anual" {{ $ciclo_filtro == 'anual' ? 'selected' : '' }}>Anual</option>
                            <option value="bianual" {{ $ciclo_filtro == 'bianual' ? 'selected' : '' }}>Bianual</option>
                            <option value="perenne" {{ $ciclo_filtro == 'perenne' ? 'selected' : '' }}>Perenne</option>
                        </select>
                    </div>

                    @if($ciclo_filtro)
                        <a href="{{ route('tipos-cultivo') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                            Limpiar
                        </a>
                    @endif
                </form>
            </div>

            @if($tipos_cultivo->isEmpty())
                <p class="text-center text-gray-500 py-8">
                    No hay tipos de cultivo disponibles
                    @if($ciclo_filtro)
                        para el ciclo <strong>{{ $ciclo_filtro }}</strong>
                    @endif
                </p>
            @else
                <p class="text-sm text-gray-600 mb-4">
                    Mostrando {{ $tipos_cultivo->count() }}
                    {{ $tipos_cultivo->count() == 1 ? 'tipo de cultivo' : 'tipos de cultivo' }}
                    @if($ciclo_filtro)
                        con ciclo <strong class="text-emerald-600">{{ $ciclo_filtro }}</strong>
                    @endif
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($tipos_cultivo as $tipo)
                        <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-5">
                            <h3 class="text-xl font-bold mb-2">{{ $tipo->nombre }}</h3>
                            <p class="text-sm italic text-gray-600 mb-3">{{ $tipo->nombre_cientifico }}</p>

                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Familia:</span>
                                    <span class="font-medium">{{ $tipo->familia }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-600">Ciclo:</span>
                                    <span class="px-2 py-1 rounded text-xs font-medium
                                        {{ $tipo->ciclo === 'anual' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $tipo->ciclo === 'bianual' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $tipo->ciclo === 'perenne' ? 'bg-green-100 text-green-800' : '' }}">
                                        {{ ucfirst($tipo->ciclo) }}
                                    </span>
                                </div>
                            </div>

                            @if($tipo->descripcion)
                                <div class="mt-4 pt-4 border-t text-sm text-gray-700">
                                    {{ $tipo->descripcion }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layout>
