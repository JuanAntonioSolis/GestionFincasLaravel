<x-layout>
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <div class="bg-emerald-300 dark:bg-[#141414] shadow-lg rounded-2xl p-6 w-full max-w-sm lg:max-w-md">

            <h3 class="text-center text-2xl font-semibold mb-6">Login</h3>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <x-input label="Correo electrónico" type="email" name="email" placeholder="email@ejemplo.com" required />
                <x-input label="Contraseña" type="password" name="password" placeholder="********" required />
                <!-- Botón -->
                <button
                    type="submit"
                    class="w-full bg-emerald-900 text-white py-2 rounded-lg hover:bg-emerald-950 transition"
                >
                    Login
                </button>
            </form>
        </div>
    </div>
</x-layout>
