<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informe Pouani - {{ $generadoEn }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0 !important; max-width: none !important; }
            .table-scroll { overflow: visible !important; }
            .table-min { min-width: 0 !important; }
        }
    </style>
</head>
<body class="bg-white text-gray-800 p-4 sm:p-8 lg:p-10 max-w-4xl mx-auto">

    <div class="no-print flex flex-wrap items-center justify-end gap-2 sm:gap-3 mb-5 sm:mb-6">
        <button type="button" onclick="imprimirInformePouani()" class="flex-1 sm:flex-initial px-4 py-2.5 bg-[#063221] hover:bg-[#042317] text-white text-xs font-bold rounded-xl transition text-center">
            Imprimir / Guardar PDF
        </button>
        <a href="{{ route('dashboard') }}" class="flex-1 sm:flex-initial px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition text-center">
            Volver al Panel
        </a>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b-2 border-[#063221] pb-4 mb-5 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#063221]">Pouani · Informe de Cultivos</h1>
            <p class="text-xs text-gray-500 mt-0.5">Generado el {{ $generadoEn }} por {{ $usuario }}</p>
        </div>
        <div class="sm:text-right text-xs text-gray-500 font-medium">
            <p>Total de cultivos: {{ count($cultivos) }}</p>
        </div>
    </div>

    <div class="table-scroll overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
        <table class="table-min w-full min-w-[680px] text-xs border-collapse">
            <thead>
                <tr class="bg-gray-50 text-left text-gray-500 uppercase text-[10px]">
                    <th class="py-2.5 px-3 border-b whitespace-nowrap">Cultivo</th>
                    <th class="py-2.5 px-3 border-b whitespace-nowrap">Lote / Sector</th>
                    <th class="py-2.5 px-3 border-b whitespace-nowrap">Estado</th>
                    <th class="py-2.5 px-3 border-b whitespace-nowrap">Progreso</th>
                    <th class="py-2.5 px-3 border-b whitespace-nowrap">pH Objetivo</th>
                    <th class="py-2.5 px-3 border-b whitespace-nowrap">CE Objetivo</th>
                    <th class="py-2.5 px-3 border-b whitespace-nowrap">Cosecha Estimada</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cultivos as $cultivo)
                    <tr class="border-b hover:bg-gray-50/60">
                        <td class="py-2.5 px-3 font-bold text-gray-900">{{ $cultivo['nombre'] }}</td>
                        <td class="py-2.5 px-3 text-gray-600">{{ $cultivo['lote'] }} · {{ $cultivo['sector'] }}</td>
                        <td class="py-2.5 px-3 whitespace-nowrap">
                            <span class="{{ $cultivo['requiere_atencion'] ? 'text-red-600 font-bold' : 'text-emerald-700 font-semibold' }}">
                                {{ $cultivo['estado'] }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-gray-700 whitespace-nowrap">Día {{ $cultivo['dia_actual'] }}/{{ $cultivo['dia_total'] }} ({{ $cultivo['progreso'] }}%)</td>
                        <td class="py-2.5 px-3 text-gray-700 whitespace-nowrap">{{ $cultivo['ph_min'] }} - {{ $cultivo['ph_max'] }}</td>
                        <td class="py-2.5 px-3 text-gray-700 whitespace-nowrap">{{ $cultivo['ce_min'] }} - {{ $cultivo['ce_max'] }} mS/cm</td>
                        <td class="py-2.5 px-3 text-gray-700 whitespace-nowrap">{{ $cultivo['cosecha_estimada'] ? \Carbon\Carbon::parse($cultivo['cosecha_estimada'])->translatedFormat('d M Y') : 'Sin definir' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="text-[10px] text-gray-400 mt-8 text-center">Pouani Agrotech Platform &copy; {{ date('Y') }}. Documento generado automáticamente.</p>

    <script>
        function imprimirInformePouani() {
            if (window.PouaniAndroid && typeof window.PouaniAndroid.imprimirInforme === 'function') {
                window.PouaniAndroid.imprimirInforme();
                return;
            }
            window.print();
        }
    </script>

</body>
</html>
