<x-layout>
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <div class="bg-emerald-300 dark:bg-[#141414] shadow-lg rounded-2xl p-6 w-full max-w-sm lg:max-w-md">

            <h3 class="text-center text-2xl font-semibold mb-6">Añadir Finca</h3>

            <form method="POST" action="{{route('fincas.store')}}" class="space-y-4">
                @csrf
                <x-input label="Nombre" type="text" name="nombre" placeholder="Finca Almendralejo" required />
                <x-input label="Ubicación" type="text" name="ubicacion" placeholder="Alicante" required />
                <x-input label="Hectáreas Totales" type="text" name="hectareas_totales" placeholder="50" required />
                <x-input label="Descripción" type="text" name="descripcion" placeholder="Finca dedicada para cooperativa" required />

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
