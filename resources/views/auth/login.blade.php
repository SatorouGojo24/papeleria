<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-900">
        <div class="w-full sm:max-w-xl px-0 py-0 bg-gray-800 shadow-2xl overflow-hidden rounded-lg">

            <div class="w-full px-8 py-8 bg-gradient-to-br from-purple-600 to-indigo-700 text-center text-white">
                <h1 class="text-3xl font-extrabold tracking-widest uppercase">Papelería IH México</h1>
            </div>

            <div class="w-full px-8 py-8 bg-gray-800 shadow-2xl overflow-hidden rounded-lg">
                <h2 class="text-2xl font-bold text-white mb-6 text-center">Inicia Sesión</h2>
    
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-400">Correo Electrónico</label>
                        <input id="email" class="block mt-1 w-full bg-gray-700 text-white border border-gray-600 rounded-md py-2 px-3 focus:border-purple-600 focus:ring-purple-600" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-400">Contraseña</label>
                        <input id="password" class="block mt-1 w-full bg-gray-700 text-white border border-gray-600 rounded-md py-2 px-3 focus:border-purple-600 focus:ring-purple-600"
                                        type="password"
                                        name="password"
                                        required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-600 text-purple-600 shadow-sm focus:ring-purple-600" name="remember">
                            <span class="ml-2 text-sm text-gray-400">Recuérdame</span>
                        </div>

                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-gray-400 hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-600" href="{{ route('password.request') }}">
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <button class="w-full py-2 bg-purple-600 text-white font-bold rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-600 transition duration-150 ease-in-out">
                            Iniciar Sesión
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-400 mb-4">O inicia sesión con</p>
                    <div class="flex justify-center space-x-4">
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-600 text-white transition-transform duration-200 hover:scale-110">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-red-600 text-white transition-transform duration-200 hover:scale-110">
                            <i class="fab fa-google"></i>
                        </a>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('register') }}" class="text-sm text-gray-400 hover:text-gray-100 underline">
                        ¿No tienes una cuenta? Regístrate
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>