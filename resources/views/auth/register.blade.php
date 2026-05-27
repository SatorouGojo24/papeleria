<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-purple-800 to-indigo-900">
        <div class="mt-8 mb-6 text-center">
            <h1 class="text-4xl font-extrabold text-white tracking-widest uppercase">Papelería IH México</h1>
        </div>

        <div class="w-full sm:max-w-xl px-0 py-0 bg-gray-800 shadow-2xl overflow-hidden rounded-lg">
            
            <div class="w-full px-8 py-8 bg-gradient-to-br from-purple-600 to-indigo-700 text-center text-white">
                <h2 class="text-2xl font-bold tracking-widest uppercase">Regístrate</h2>
            </div>

            <div class="w-full px-8 py-8 bg-gray-800">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-400">Nombre</label>
                        <input id="name" class="block mt-1 w-full bg-gray-700 text-white border border-gray-600 rounded-md py-2 px-3 focus:border-purple-600 focus:ring-purple-600" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-400">Correo Electrónico</label>
                        <input id="email" class="block mt-1 w-full bg-gray-700 text-white border border-gray-600 rounded-md py-2 px-3 focus:border-purple-600 focus:ring-purple-600" type="email" name="email" :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-400">Contraseña</label>
                        <input id="password" class="block mt-1 w-full bg-gray-700 text-white border border-gray-600 rounded-md py-2 px-3 focus:border-purple-600 focus:ring-purple-600"
                                        type="password"
                                        name="password"
                                        required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-400">Confirmar Contraseña</label>
                        <input id="password_confirmation" class="block mt-1 w-full bg-gray-700 text-white border border-gray-600 rounded-md py-2 px-3 focus:border-purple-600 focus:ring-purple-600"
                                        type="password"
                                        name="password_confirmation"
                                        required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <a class="underline text-sm text-gray-400 hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-600" href="{{ route('login') }}">
                            ¿Ya tienes una cuenta?
                        </a>

                        <button class="ml-4 py-2 px-4 bg-purple-600 text-white font-bold rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-600 transition duration-150 ease-in-out">
                            Regístrate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>