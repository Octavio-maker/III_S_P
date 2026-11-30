<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pouani - @yield('title', 'Agrotech Precision')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background-color: #f8fafc; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 flex min-h-screen text-gray-800 overflow-x-hidden">

    <!-- SIDEBAR LEFT (Solo Escritorio >= 1024px) -->
    <aside class="hidden lg:flex w-64 bg-white border-r border-gray-200 flex-col justify-between p-5 fixed h-full z-20">
        <div>
            <!-- Logo Brand -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2 mb-8">
                <div class="w-10 h-10 rounded-xl bg-[#063221] text-white flex items-center justify-center">
                    <i class="fa-solid fa-leaf text-xl"></i>
                </div>
                <div>
                    <h2 class="font-bold text-xl text-gray-900 leading-none">Pouani</h2>
                    <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Agrotech Precision</span>
                </div>
            </a>

            <!-- Botón Agregar Nuevo Cultivo -->
            <button type="button" onclick="abrirModalCultivo()" class="w-full py-2.5 px-4 bg-[#063221] hover:bg-[#042317] text-white text-xs font-semibold rounded-xl flex items-center justify-center gap-2 mb-6 transition shadow-sm">
                <i class="fa-solid fa-plus"></i>
                <span>Agregar Nuevo Cultivo</span>
            </button>

            <!-- Menú de Navegación -->
            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-medium {{ request()->routeIs('dashboard') ? 'bg-[#063221] text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-border-all text-sm"></i>
                    <span>Panel</span>
                </a>
                <a href="{{ route('cultivos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-medium {{ request()->routeIs('cultivos.*') ? 'bg-[#063221] text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-wheat-awn text-sm"></i>
                    <span>Cultivos</span>
                </a>
                <a href="{{ route('ia.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-medium {{ request()->routeIs('ia.*') ? 'bg-[#063221] text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-brain text-sm"></i>
                    <span>Análisis IA</span>
                </a>
                @if(session('user_role') === 'Administrador')
                <a href="{{ route('admin.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-xs font-medium {{ request()->routeIs('admin.*') ? 'bg-[#063221] text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-shield-halved text-sm"></i>
                    <span>Administración</span>
                </a>
                @endif
            </nav>
        </div>

        <!-- Footer Sidebar -->
        <div class="space-y-1 border-t border-gray-100 pt-4">
            <a href="mailto:soporte@pouani.com" class="flex items-center gap-3 px-4 py-2 text-xs font-medium text-gray-500 hover:text-gray-900">
                <i class="fa-regular fa-circle-question"></i>
                <span>Soporte</span>
            </a>
            <a href="{{ route('logout') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-medium text-gray-500 hover:text-red-600">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Cerrar Sesión</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT CONTAINER -->
    <div class="flex-1 w-full lg:ml-64 flex flex-col min-h-screen">

        <!-- NAVBAR TOP -->
        <header class="h-16 bg-white/90 backdrop-blur-md border-b border-gray-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3 sticky top-0 z-20">
            <!-- Logo Compacto (Solo Móvil) -->
            <a href="{{ route('dashboard') }}" class="flex lg:hidden items-center gap-2.5 flex-shrink-0">
                <div class="w-9 h-9 rounded-xl bg-[#063221] text-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-leaf text-base"></i>
                </div>
                <div>
                    <h2 class="font-bold text-base text-gray-900 leading-none">Pouani</h2>
                    <span class="text-[9px] font-semibold text-gray-400 uppercase tracking-wider">Agrotech</span>
                </div>
            </a>

            <!-- Buscador (Escritorio y Tablet) -->
            <div class="relative hidden md:block w-72 lg:w-96">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" placeholder="Buscar cultivos, sensores..." class="w-full pl-9 pr-4 py-2 bg-gray-100/80 border-none rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-emerald-800/20">
            </div>

            <!-- Profile & Notifications -->
            <div class="flex items-center gap-2.5 sm:gap-4 ml-auto">

                <!-- Notificaciones -->
                <div class="relative">
                    <button type="button" onclick="toggleDropdown('dropdown-notif')" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200 transition relative">
                        <i class="fa-regular fa-bell text-xs"></i>
                        @if(($navAlertas ?? collect())->count() > 0)
                            <span class="w-2 h-2 bg-red-500 rounded-full absolute top-1.5 right-1.5"></span>
                        @endif
                    </button>
                    <div id="dropdown-notif" class="hidden fixed sm:absolute left-4 right-4 sm:left-auto sm:right-0 mt-2 sm:w-80 bg-white rounded-xl shadow-xl border border-gray-100 z-30 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-900">Notificaciones</span>
                            <span class="text-[10px] text-gray-400">{{ ($navAlertas ?? collect())->count() }} activa(s)</span>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-gray-50">
                            @forelse(($navAlertas ?? collect()) as $alerta)
                                <a href="{{ route('cultivos.index') }}" class="block px-4 py-3 hover:bg-gray-50 transition">
                                    <p class="text-xs font-bold text-red-600 flex items-center gap-1.5">
                                        <i class="fa-solid fa-triangle-exclamation"></i> {{ $alerta['nombre'] }}
                                    </p>
                                    <p class="text-[11px] text-gray-500 mt-0.5">{{ $alerta['lote'] }} · {{ $alerta['sector'] }} requiere atención</p>
                                </a>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-gray-400">
                                    <i class="fa-regular fa-circle-check text-emerald-400 text-lg block mb-1"></i>
                                    Sin alertas por ahora.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Configuración / Perfil -->
                <div class="relative">
                    <button type="button" onclick="toggleDropdown('dropdown-config')" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200 transition">
                        <i class="fa-solid fa-gear text-xs"></i>
                    </button>
                    <div id="dropdown-config" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 z-30 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-xs font-bold text-gray-900">{{ session('user_name', 'Usuario') }}</p>
                            <p class="text-[11px] text-gray-500 truncate">{{ session('user_email', '') }}</p>
                            <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">{{ session('user_role', 'Encargado') }}</span>
                        </div>
                        <div class="py-1">
                            @if(session('user_role') === 'Administrador')
                            <a href="{{ route('admin.index') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs text-gray-600 hover:bg-gray-50">
                                <i class="fa-solid fa-shield-halved w-4"></i> Administración
                            </a>
                            @endif
                            <a href="mailto:soporte@pouani.com" class="flex items-center gap-2 px-4 py-2.5 text-xs text-gray-600 hover:bg-gray-50">
                                <i class="fa-regular fa-circle-question w-4"></i> Soporte
                            </a>
                            <a href="{{ route('logout') }}" class="flex items-center gap-2 px-4 py-2.5 text-xs text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-arrow-right-from-bracket w-4"></i> Cerrar Sesión
                            </a>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 pl-2 border-l border-gray-200">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(session('user_name', 'Usuario')) }}&background=063221&color=fff" class="w-8 h-8 rounded-full object-cover">
                </div>
            </div>
        </header>

        <!-- DINAMIC PAGE CONTENT -->
        <main class="p-4 sm:p-6 lg:p-8 pb-24 lg:pb-8 flex-1 w-full max-w-full">

            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- BOTTOM NAVIGATION BAR (Solo Móvil < 1024px, estilo App Nativa) -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-gray-200 px-2 py-1.5 z-30 flex items-center justify-around shadow-[0_-4px_12px_rgba(0,0,0,0.05)]">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center py-1 px-2 rounded-xl text-[10px] font-semibold transition {{ request()->routeIs('dashboard') ? 'text-[#063221]' : 'text-gray-400 hover:text-gray-700' }}">
            <i class="fa-solid fa-border-all text-base mb-0.5"></i>
            <span>Panel</span>
        </a>

        <a href="{{ route('cultivos.index') }}" class="flex flex-col items-center justify-center py-1 px-2 rounded-xl text-[10px] font-semibold transition {{ request()->routeIs('cultivos.*') ? 'text-[#063221]' : 'text-gray-400 hover:text-gray-700' }}">
            <i class="fa-solid fa-wheat-awn text-base mb-0.5"></i>
            <span>Cultivos</span>
        </a>

        <!-- Botón Central Flotante (+) para Agregar Cultivo -->
        <button type="button" onclick="abrirModalCultivo()" aria-label="Agregar Nuevo Cultivo" class="w-11 h-11 -mt-5 rounded-full bg-[#063221] hover:bg-[#042317] text-white flex items-center justify-center shadow-lg border-4 border-white active:scale-95 transition">
            <i class="fa-solid fa-plus text-base"></i>
        </button>

        <a href="{{ route('ia.index') }}" class="flex flex-col items-center justify-center py-1 px-2 rounded-xl text-[10px] font-semibold transition {{ request()->routeIs('ia.*') ? 'text-[#063221]' : 'text-gray-400 hover:text-gray-700' }}">
            <i class="fa-solid fa-brain text-base mb-0.5"></i>
            <span>IA</span>
        </a>

        @if(session('user_role') === 'Administrador')
        <a href="{{ route('admin.index') }}" class="flex flex-col items-center justify-center py-1 px-2 rounded-xl text-[10px] font-semibold transition {{ request()->routeIs('admin.*') ? 'text-[#063221]' : 'text-gray-400 hover:text-gray-700' }}">
            <i class="fa-solid fa-shield-halved text-base mb-0.5"></i>
            <span>Admin</span>
        </a>
        @endif
    </nav>

    @include('partials.modal-nuevo-cultivo')

    <script>
        function toggleDropdown(id) {
            const el = document.getElementById(id);
            const isOpen = !el.classList.contains('hidden');
            document.querySelectorAll('[id^="dropdown-"]').forEach(d => d.classList.add('hidden'));
            cerrarModalCultivo();
            if (!isOpen) el.classList.remove('hidden');
        }
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.relative')) {
                document.querySelectorAll('[id^="dropdown-"]').forEach(d => d.classList.add('hidden'));
            }
        });
        function abrirModalCultivo() {
            document.querySelectorAll('[id^="dropdown-"]').forEach(d => d.classList.add('hidden'));
            const modal = document.getElementById('modal-nuevo-cultivo');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.remove('flex');
                modal.style.display = 'block';
                modal.scrollTop = 0;
            }
        }
        function cerrarModalCultivo() {
            const modal = document.getElementById('modal-nuevo-cultivo');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.style.display = 'none';
            }
        }
    </script>

    @yield('scripts')
</body>
</html>