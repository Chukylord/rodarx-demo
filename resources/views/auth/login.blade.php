<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingresar | Rodar X</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-900">

    <div class="min-h-screen flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200 grid lg:grid-cols-2">

            {{-- Lado izquierdo --}}
            <section class="relative bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white p-8 md:p-10 flex flex-col justify-between overflow-hidden min-h-[620px]">
                <div class="absolute -top-24 -right-24 w-80 h-80 bg-blue-500 rounded-full blur-3xl opacity-30"></div>
                <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-cyan-400 rounded-full blur-3xl opacity-20"></div>

                <div class="relative">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 mb-10">
                        <x-rodarx-logo variant="iso" class="h-12 w-12" />

                        <div>
                            <h1 class="text-2xl font-extrabold">Rodar X</h1>
                            <p class="text-sm text-slate-300">Portal de compra y venta de vehículos</p>
                        </div>
                    </a>

                    <span class="inline-flex px-4 py-2 rounded-full bg-white/10 text-blue-100 text-sm font-bold mb-5">
                        Acceso al portal
                    </span>

                    <h2 class="text-4xl md:text-5xl font-extrabold leading-tight">
                        Ingresá para administrar tus publicaciones
                    </h2>

                    <p class="text-slate-300 mt-5 leading-relaxed max-w-md">
                        Los vendedores pueden cargar vehículos, revisar consultas y ver el estado de sus publicaciones.
                        La administradora puede controlar vendedores, planes, métricas y publicaciones.
                    </p>
                </div>

                <div class="relative grid grid-cols-3 gap-3 text-center mt-10">
                    <div class="bg-white/10 rounded-2xl p-4">
                        <p class="text-2xl font-extrabold">🚘</p>
                        <p class="text-xs text-blue-100">Publicaciones</p>
                    </div>

                    <div class="bg-white/10 rounded-2xl p-4">
                        <p class="text-2xl font-extrabold">👥</p>
                        <p class="text-xs text-blue-100">Vendedores</p>
                    </div>

                    <div class="bg-white/10 rounded-2xl p-4">
                        <p class="text-2xl font-extrabold">📊</p>
                        <p class="text-xs text-blue-100">Métricas</p>
                    </div>
                </div>
            </section>

            {{-- Formulario --}}
            <section class="p-6 md:p-10 flex flex-col justify-center">
                <div class="mb-8">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-blue-700 font-bold hover:underline mb-6">
                        ← Volver al inicio
                    </a>

                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">
                        Iniciar sesión
                    </h2>

                    <p class="text-slate-500 mt-2">
                        Accedé con tu correo y contraseña.
                    </p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="mb-5 rounded-2xl bg-green-100 border border-green-200 text-green-800 px-5 py-4 font-semibold">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-700">
                            Correo electrónico
                        </label>

                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="correo@ejemplo.com"
                               class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                        @error('email')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mt-5">
                        <label for="password" class="block text-sm font-bold text-slate-700">
                            Contraseña
                        </label>

                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="Ingresá tu contraseña"
                               class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                        @error('password')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember --}}
                    <div class="mt-5 flex items-center justify-between gap-4">
                        <label class="flex items-center gap-2">
                            <input type="checkbox"
                                   name="remember"
                                   class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500">

                            <span class="text-sm text-slate-600">
                                Recordarme
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-sm text-blue-700 hover:underline font-bold">
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                            class="mt-6 w-full px-6 py-4 rounded-2xl bg-blue-700 text-white font-bold hover:bg-blue-800 shadow">
                        Ingresar al portal
                    </button>
                </form>

                <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <p class="text-sm text-slate-600">
                        ¿Querés publicar un vehículo?
                        <a href="{{ route('register') }}" class="text-blue-700 font-bold hover:underline">
                            Crear cuenta vendedor
                        </a>
                    </p>
                </div>

                <div class="mt-8 border-t border-slate-200 pt-6">
                    <p class="text-sm text-slate-500">
                        Según el tipo de usuario, el sistema redirige automáticamente al panel administrador o al panel vendedor.
                    </p>
                </div>
            </section>

        </div>
    </div>

</body>
</html>
