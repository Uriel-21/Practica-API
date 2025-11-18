<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personajes - Rick and Morty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 min-h-screen text-gray-100">

    <div class="py-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-blue-500 mb-2">
            Rick and Morty
        </h1>
        <p class="text-gray-400 text-lg">Explora el multiverso</p>
    </div>

    <div class="max-w-7xl mx-auto px-4 pb-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

            @foreach ($personajes as $p)
                @php
                    switch (strtolower($p['status'])) {
                        case 'alive':
                            $statusColor = 'bg-green-500 shadow-[0_0_10px_rgba(34,197,94,0.6)]';
                            break;
                        case 'dead':
                            $statusColor = 'bg-red-500 shadow-[0_0_10px_rgba(239,68,68,0.6)]';
                            break;
                        default:
                            $statusColor = 'bg-gray-500';
                            break;
                    }
                @endphp

                <div class="group bg-gray-800 rounded-2xl shadow-lg border border-gray-700 hover:border-green-500/50 transition-all duration-300 hover:-translate-y-2 overflow-hidden flex flex-col">

                    <div class="relative overflow-hidden h-64">
                        <img
                            src="{{ $p['image'] }}"
                            alt="{{ $p['name'] }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-60"></div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-white mb-1 group-hover:text-green-400 transition-colors">
                                {{ $p['name'] }}
                            </h2>

                            <div class="flex items-center gap-2 mb-3">
                                <span class="h-3 w-3 rounded-full {{ $statusColor }}"></span>
                                <span class="text-gray-300 font-medium text-sm">
                                    {{ $p['status'] }} - {{ $p['species'] }}
                                </span>
                            </div>

                            <div class="text-xs text-gray-500 mt-2">
                                <span class="block">Origen: {{ $p['origin']['name'] ?? 'Desconocido' }}</span>
                            </div>
                        </div>

                        <div class="mt-6">
                            <a href="{{ route('informacion.personajes', $p['id'])}}"
                               class="block w-full text-center bg-gray-700 hover:bg-gradient-to-r hover:from-green-500 hover:to-blue-600 text-white font-semibold py-2.5 rounded-xl transition-all duration-300 shadow-md">
                                Ver Detalles
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>

</body>
</html>
