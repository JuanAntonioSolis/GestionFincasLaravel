<x-layout>
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <div class="bg-emerald-300 dark:bg-[#141414] shadow-lg rounded-2xl p-6 w-full max-w-sm lg:max-w-md">

            <h3 class="text-center text-2xl font-semibold mb-6">Crear Cuenta</h3>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <x-input label="Nombre completo" name="name" placeholder="Tu nombre" required />
                <x-input label="Correo electrónico" type="email" name="email" placeholder="email@ejemplo.com" required />
                <x-input label="Contraseña" type="password" name="password" placeholder="********" required />
                <x-input label="Confirmar Contraseña" type="password" name="password_confirmation" placeholder="********" required />

                <!-- Botón -->
                <button
                    type="submit"
                    class="w-full bg-emerald-900 text-white py-2 rounded-lg hover:bg-emerald-950 transition"
                >
                    Registrarme
                </button>
            </form>
        </div>
    </div>
</x-layout>
