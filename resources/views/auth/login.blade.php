<x-guest-layout>
    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-gemini-blue to-mystic-purple">
                Compufix
            </h1>
            <p class="text-sm text-gray-500 mt-2">Logistics Record System</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                <input id="email" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-purple focus:ring-opacity-50" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
            </div>

            <div class="mt-6">
                <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                <input id="password" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-mystic-purple focus:ring focus:ring-mystic-purple focus:ring-opacity-50" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
            </div>

            <div class="mt-4 flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-mystic-purple shadow-sm focus:ring-mystic-purple" name="remember">
                    <span class="ml-2 text-sm text-gray-600">Recordarme</span>
                </label>
                
                @if (Route::has('password.request'))
                    <a class="text-sm text-gemini-blue hover:text-gemini-dark" href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>

            <div class="mt-8 flex flex-col space-y-3">
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-gemini-blue to-mystic-purple hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-mystic-purple transition-all duration-200">
                    Iniciar Sesión
                </button>

                <a href="{{ route('register') }}" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemini-blue transition-all duration-200">
                    Crear Cuenta Nueva
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>