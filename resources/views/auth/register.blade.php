<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear cuenta vendedor | Rodar X</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-900">

    <div class="min-h-screen flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200 grid lg:grid-cols-2">

            {{-- Lado izquierdo --}}
            <section class="relative bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white p-8 md:p-10 flex flex-col justify-between overflow-hidden min-h-[650px]">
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
                        Crear cuenta vendedor
                    </span>

                    <h2 class="text-4xl md:text-5xl font-extrabold leading-tight">
                        Publicá tus vehículos y llegá a más compradores
                    </h2>

                    <p class="text-slate-300 mt-5 leading-relaxed max-w-md">
                        Registrate como particular o agencia, cargá tus vehículos y administrá tus publicaciones desde un panel propio.
                    </p>
                </div>

                <div class="relative grid grid-cols-3 gap-3 text-center mt-10">
                    <div class="bg-white/10 rounded-2xl p-4">
                        <p class="text-2xl font-extrabold">1</p>
                        <p class="text-xs text-blue-100">Cuenta</p>
                    </div>

                    <div class="bg-white/10 rounded-2xl p-4">
                        <p class="text-2xl font-extrabold">+</p>
                        <p class="text-xs text-blue-100">Vehículos</p>
                    </div>

                    <div class="bg-white/10 rounded-2xl p-4">
                        <p class="text-2xl font-extrabold">✓</p>
                        <p class="text-xs text-blue-100">Aprobación</p>
                    </div>
                </div>
            </section>

            {{-- Formulario --}}
            <section class="p-6 md:p-10">
                <div class="mb-8">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-blue-700 font-bold hover:underline mb-6">
                        ← Volver al inicio
                    </a>

                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">
                        Crear cuenta vendedor
                    </h2>

                    <p class="text-slate-500 mt-2">
                        Completá tus datos para comenzar a publicar vehículos.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="grid md:grid-cols-2 gap-5">

                        {{-- Nombre --}}
                        <div>
                            <label for="name" class="block text-sm font-bold text-slate-700">
                                Nombre y apellido
                            </label>

                            <input id="name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   autofocus
                                   autocomplete="name"
                                   placeholder="Ej: Juan Pérez"
                                   class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('name')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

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
                                   autocomplete="username"
                                   placeholder="correo@ejemplo.com"
                                   class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('email')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tipo vendedor --}}
                        <div>
                            <label for="tipo_vendedor" class="block text-sm font-bold text-slate-700">
                                Tipo de vendedor
                            </label>

                            <select id="tipo_vendedor"
                                    name="tipo_vendedor"
                                    class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="particular">Particular</option>
                                <option value="agencia">Agencia</option>
                            </select>
                        </div>

                        {{-- Celular --}}
                        <div>
                            <label for="celular" class="block text-sm font-bold text-slate-700">
                                Celular / WhatsApp
                            </label>

                            <input id="celular"
                                   type="text"
                                   name="celular"
                                   placeholder="Ej: 3515551234"
                                   class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        {{-- Provincia --}}
                        <div>
                            <label for="provincia" class="block text-sm font-bold text-slate-700">
                                Provincia
                            </label>

                            <select id="provincia"
                                    name="provincia"
                                    class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                <option>Córdoba</option>
                            </select>
                        </div>

                        {{-- Ciudad --}}
                        <div>
                            <label for="ciudad" class="block text-sm font-bold text-slate-700">
                                Ciudad
                            </label>

                            <select id="ciudad"
                                    name="ciudad"
                                    class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                <option>Córdoba Capital</option>
                                <option>Villa Carlos Paz</option>
                                <option>Río Cuarto</option>
                                <option>Villa María</option>
                                <option>Alta Gracia</option>
                                <option>Otra ciudad</option>
                            </select>
                        </div>

                        {{-- Password --}}
                        <div>
                            <label for="password" class="block text-sm font-bold text-slate-700">
                                Contraseña
                            </label>

                            <input id="password"
                                   type="password"
                                   name="password"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Mínimo 8 caracteres"
                                   class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('password')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div>
                            <label for="password_confirmation" class="block text-sm font-bold text-slate-700">
                                Confirmar contraseña
                            </label>

                            <input id="password_confirmation"
                                   type="password"
                                   name="password_confirmation"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Repetí la contraseña"
                                   class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('password_confirmation')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Términos --}}
                    <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <label class="flex items-start gap-3">
                            <input type="checkbox"
                                   required
                                   class="mt-1 rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500">

                            <span class="text-sm text-slate-600">
                                Acepto los términos y condiciones del portal, la política de publicaciones y autorizo el uso de mis datos para gestionar publicaciones y contactos comerciales.
                            </span>
                        </label>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <a href="{{ route('login') }}" class="text-sm text-blue-700 hover:underline font-bold">
                            ¿Ya tenés cuenta? Ingresar
                        </a>

                        <button type="submit"
                                class="px-6 py-3 rounded-xl bg-blue-700 text-white font-bold hover:bg-blue-800 shadow">
                            Crear cuenta y continuar
                        </button>
                    </div>
                </form>

                <div class="mt-8 border-t border-slate-200 pt-6">
                    <p class="text-sm text-slate-500">
                        En esta sub-etapa, luego del registro el vendedor podrá consultar un plan por WhatsApp y la activación se realizará manualmente desde administración.
                    </p>
                </div>
            </section>

        </div>
    </div>

</body>
</html>
