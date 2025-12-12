<x-layout>
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <div class="bg-emerald-300 dark:bg-[#141414] shadow-lg rounded-2xl p-6 w-full max-w-sm lg:max-w-md">

            <h3 class="text-center text-2xl font-semibold mb-6">Añadir Parcela</h3>

            <form method="POST" action="{{route('parcelas.store', $finca->id)}}" class="space-y-4">
                @csrf
                <x-input label="Nombre" type="text" name="nombre" placeholder="Parcela 41" required />
                <select name="tipo_cultivos_id" required>
                    <option value="">Selecciona un tipo de cultivo</option>
                    @foreach($tipos_cultivo as $tipo)
                        <option value="{{ $tipo->id }}">
                            {{ $tipo->nombre }} ({{ $tipo->nombre_cientifico }})
                        </option>
                    @endforeach
                </select>

                <x-input label="Hectáreas" type="text" name="hectareas" placeholder="15" required />
                <x-input label="Fecha Siembra" type="date" name="fecha_siembra" required />

                <select name="estado" required>
                    <option value="">Selecciona un estado</option>
                    <option value="en_cultivo">En cultivo</option>
                    <option value="en_descanso">En descanso</option>
                    <option value="preparacion">Preparación</option>
                </select>

                <x-input label="Notas" type="text" name="notas" placeholder="Parcela dedicada para cooperativa" required />

                <button
                    type="submit"
                    class="w-full bg-emerald-900 text-white py-2 rounded-lg hover:bg-emerald-950 transition"
                >
                    Añadir
                </button>
            </form>
        </div>
    </div>
</x-layout>

