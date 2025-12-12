<x-layout>
    <div class="flex flex-col items-center justify-start w-400  bg-emerald-200 rounded-3xl dark:bg-[#0a0a0a] p-8 lg:p-12">
        <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-10 text-center">Mis Fincas</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 w-full max-w-7xl">
            @foreach($fincas as $finca)
                <div class="bg-white dark:bg-[#141414] shadow-lg rounded-3xl p-6 hover:shadow-2xl transition-shadow duration-300 flex flex-col justify-between">
                    <div class="mb-4">
                        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-2">{{$finca->nombre}}</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">Ubicación: {{$finca->ubicacion}}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">Hectáreas: {{$finca->hectareas_totales}}</p>
                    </div>

                    <div class="flex justify-center gap-10 items-center mt-4">

                        <a href="{{route('fincas.eliminar', ['finca' => $finca->id])}}" onclick="return confirm('¿Desea eliminar esta finca?')" class="text-red-500 hover:text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Eliminar
                        </a>

                        <a href="{{route('fincas.edit', $finca->id)}}" class="text-yellow-500 hover:text-yellow-600 transition-colors">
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
                </div>
            @endforeach
        </div>

        <div class="mt-12 max-w-7xl flex justify-center">
            <x-button_w link="{{route('nueva-finca')}}" texto="Crear una nueva finca" class="px-6 py-3 text-lg"/>
        </div>
    </div>


</x-layout>
