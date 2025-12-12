<x-layout>
    <div class="w-full max-w-6xl mx-auto px-4 py-8">

        <div class="bg-emerald-300 dark:bg-[#141414] shadow-lg rounded-2xl p-6 mb-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ $finca->nombre }}</h1>
                    <p class="text-gray-700">📍 {{ $finca->ubicacion }}</p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('mis-fincas') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        Volver
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div class="bg-white p-4 rounded-lg">
                    <p class="text-sm text-gray-600">Hectáreas Totales</p>
                    <p class="text-2xl font-bold">{{ $finca->hectareas_totales }} ha</p>
                </div>

                <div class="bg-white p-4 rounded-lg">
                    <p class="text-sm text-gray-600">Número de Parcelas</p>
                    <p class="text-2xl font-bold">{{ $finca->parcelas->count() }}</p>
                </div>
            </div>

            @if($finca->descripcion)
                <div class="mt-4 p-4 bg-white rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Descripción</p>
                    <p>{{ $finca->descripcion }}</p>
                </div>
            @endif
        </div>

        <div class="bg-white dark:bg-[#141414] shadow-lg rounded-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">Parcelas ({{ $finca->parcelas->count() }})</h2>
                <a href="{{route('parcelas.new', $finca->id)}}"
                   class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg">
                    Nueva Parcela
                </a>
            </div>

            @if($finca->parcelas->isEmpty())
                <div class="text-center py-12 text-gray-500">
                    <p class="text-lg mb-2">No hay parcelas en esta finca</p>
                    <p class="text-sm">Añade una parcela para comenzar</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($finca->parcelas as $parcela)
                        <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4">
                            <h3 class="font-semibold text-lg mb-3">{{ $parcela->nombre }}</h3>

                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Hectáreas:</span>
                                    <span class="font-medium">{{ $parcela->hectareas }} ha</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-600">Estado:</span>
                                    <span class="px-2 py-1 rounded text-xs font-medium
                                        {{ $parcela->estado === 'en_cultivo' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $parcela->estado === 'en_descanso' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $parcela->estado === 'preparacion' ? 'bg-blue-100 text-blue-800' : '' }}">
                                        {{ ucfirst(str_replace('_', ' ', $parcela->estado)) }}
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-600">Siembra:</span>
                                    <span class="font-medium">{{ date('d/m/Y', strtotime($parcela->fecha_siembra)) }}</span>
                                </div>

                                @if($parcela->tipo_cultivo)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Cultivo:</span>
                                        <span class="font-medium">{{ $parcela->tipo_cultivo->nombre }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex my-5 gap-10 justify-center">
                                <a href="{{route('parcelas.eliminar', ['parcela' => $parcela->id])}}" onclick="return confirm('¿Desea eliminar esta parcela?')" class="text-red-500 hover:text-red-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Eliminar
                                </a>

                                <a href="{{route('parcelas.edit', $parcela->id)}}" class="text-yellow-500 hover:text-yellow-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z" />
                                    </svg>
                                    Editar
                                </a>

                                <a href="{{route('fincas.show', $finca->id)}}" class="text-blue-500 hover:text-blue-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Ver
                                </a>
                            </div>

                            @if($parcela->notas)
                                <div class="mt-3 pt-3 border-t text-xs text-gray-600 italic">
                                    {{ Str::limit($parcela->notas, 60) }}

                                </div>
                            @endif
                        </div>

                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layout>
