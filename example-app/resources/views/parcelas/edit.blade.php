<x-layout>
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <div class="bg-emerald-300 dark:bg-[#141414] shadow-lg rounded-2xl p-6 w-full max-w-sm lg:max-w-md">

            <h3 class="text-center text-2xl font-semibold mb-6">Editar Parcela</h3>

            <form method="POST" action="{{route('parcelas.update', $parcela->id)}}" class="space-y-4">
                @csrf
                <x-input label="Nombre" type="text" name="nombre" placeholder="Parcela 41"
                         value="{{old('nombre', $parcela->nombre)}}" required />
                <select name="tipo_cultivos_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Selecciona un tipo de cultivo</option>
                    @foreach($tipos_cultivo as $tipo)
                        <option value="{{ $tipo->id }}"
                            {{ old('tipo_cultivos_id', $parcela->tipo_cultivos_id) == $tipo->id ? 'selected' : '' }}>
                            {{ $tipo->nombre }} ({{ $tipo->nombre_cientifico }})
                        </option>
                    @endforeach
                </select>

                <x-input label="Hectáreas" type="text" name="hectareas" placeholder="15"
                         value="{{old('hectareas', $parcela->hectareas)}}" required />
                <x-input label="Fecha Siembra" type="date" name="fecha_siembra"
                         value="{{old('fecha_siembra', $parcela->fecha_siembra)}}" required />

                <select name="estado" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Selecciona un estado</option>
                    <option value="en_cultivo" {{ old('estado', $parcela->estado) == 'en_cultivo' ? 'selected' : '' }}>
                        En cultivo
                    </option>
                    <option value="en_descanso" {{ old('estado', $parcela->estado) == 'en_descanso' ? 'selected' : '' }}>
                        En descanso
                    </option>
                    <option value="preparacion" {{ old('estado', $parcela->estado) == 'preparacion' ? 'selected' : '' }}>
                        Preparación
                    </option>
                </select>

                <x-input label="Notas" type="text" name="notas" placeholder="Parcela dedicada para cooperativa"
                         value="{{old('notas', $parcela->notas)}}" required />

                <button
                    type="submit"
                    class="w-full bg-emerald-900 text-white py-2 rounded-lg hover:bg-emerald-950 transition"
                >
                    Editar
                </button>
            </form>
        </div>
    </div>
</x-layout>
