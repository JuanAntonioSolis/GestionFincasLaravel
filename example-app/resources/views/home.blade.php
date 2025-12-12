<x-layout>
    <div class="w-full max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold mb-2">Dashboard</h1>
            <p class="text-gray-600">Bienvenido, {{ auth()->user()->name }}</p>
        </div>

        <!-- Tarjetas de estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Fincas -->
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-2xl p-6 shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold opacity-90">Total Fincas</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ $total_fincas }}</p>
            </div>

            <!-- Hectáreas Totales -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold opacity-90">Hectáreas Totales</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ number_format($hectareas_totales, 0) }}</p>
                <p class="text-sm opacity-80 mt-1">hectáreas</p>
            </div>

            <!-- Total Parcelas -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-2xl p-6 shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold opacity-90">Total Parcelas</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z" />
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ $total_parcelas }}</p>
            </div>

            <!-- Promedio -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-2xl p-6 shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold opacity-90">Promedio</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <p class="text-4xl font-bold">{{ $total_fincas > 0 ? number_format($total_parcelas / $total_fincas, 1) : 0 }}</p>
                <p class="text-sm opacity-80 mt-1">parcelas/finca</p>
            </div>
        </div>

        <!-- Gráficos -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Distribución de Cultivos -->
            <div class="bg-white dark:bg-[#141414] shadow-lg rounded-2xl p-6">
                <h2 class="text-2xl font-bold mb-4">Distribución de Cultivos</h2>

                @if(empty($distribucion_cultivos))
                    <p class="text-center text-gray-500 py-8">No hay datos de cultivos disponibles</p>
                @else
                    <div class="space-y-3">
                        @foreach($distribucion_cultivos as $cultivo => $cantidad)
                            @php
                                $porcentaje = ($cantidad / $total_parcelas) * 100;
                            @endphp
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="font-medium">{{ $cultivo }}</span>
                                    <span class="text-gray-600">{{ $cantidad }} ({{ number_format($porcentaje, 1) }}%)</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-emerald-500 h-3 rounded-full transition-all duration-500"
                                         style="width: {{ $porcentaje }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Distribución por Estado -->
            <div class="bg-white dark:bg-[#141414] shadow-lg rounded-2xl p-6">
                <h2 class="text-2xl font-bold mb-4">Estado de Parcelas</h2>

                @if(empty($distribucion_estados))
                    <p class="text-center text-gray-500 py-8">No hay datos de estados disponibles</p>
                @else
                    <div class="space-y-3">
                        @foreach($distribucion_estados as $estado => $cantidad)
                            @php
                                $porcentaje = ($cantidad / $total_parcelas) * 100;
                                $color = $estado === 'en_cultivo' ? 'bg-green-500' : ($estado === 'en_descanso' ? 'bg-yellow-500' : 'bg-blue-500');
                            @endphp
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $estado)) }}</span>
                                    <span class="text-gray-600">{{ $cantidad }} ({{ number_format($porcentaje, 1) }}%)</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="{{ $color }} h-3 rounded-full transition-all duration-500"
                                         style="width: {{ $porcentaje }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Accesos rápidos -->
        <div class="mt-8 bg-white dark:bg-[#141414] shadow-lg rounded-2xl p-6 content-center">
            <h2 class="text-2xl font-bold mb-4">Accesos Rápidos</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('mis-fincas') }}"
                   class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 p-4 rounded-lg text-center transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="font-semibold">Mis Fincas</span>
                </a>

                <a href="{{ route('nueva-finca') }}"
                   class="bg-blue-100 hover:bg-blue-200 text-blue-700 p-4 rounded-lg text-center transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="font-semibold">Nueva Finca</span>
                </a>

                <a href="{{ route('tipos-cultivo') }}"
                   class="bg-purple-100 hover:bg-purple-200 text-purple-700 p-4 rounded-lg text-center transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="font-semibold">Catálogo</span>
                </a>


            </div>
        </div>
    </div>
</x-layout>
