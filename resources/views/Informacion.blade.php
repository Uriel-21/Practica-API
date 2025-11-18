<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $personaje['name'] }} - Detalles</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center p-4 text-gray-100">

    @php
            switch (strtolower($personaje['status'])) {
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

    <div class="max-w-4xl w-full bg-gray-800 rounded-3xl shadow-2xl border border-gray-700 overflow-hidden flex flex-col md:flex-row">

        <div class="md:w-1/2 relative group">
            <img
                src="{{ $personaje['image'] }}"
                alt="{{ $personaje['name'] }}"
                class="w-full h-full object-cover object-center md:min-h-[400px]"
            >
        </div>

        <div class="md:w-1/2 p-8 md:p-10 flex flex-col justify-center">

            <div class="mb-6">
                <h1 class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-blue-500 mb-2">
                    {{ $personaje['name'] }}
                </h1>

                <div class="inline-flex items-center px-3 py-1 rounded-full bg-gray-700 border border-gray-600">
                    <span class="h-3 w-3 rounded-full {{ $statusColor }} mr-2"></span>
                    <span class="text-sm font-medium text-gray-200 uppercase tracking-wide">
                        {{ $personaje['status'] }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-4 text-sm mb-8">
                <div class="bg-gray-700/50 p-3 rounded-lg border border-gray-700">
                    <p class="text-gray-400 text-xs uppercase font-bold mb-1">Especie</p>
                    <p class="text-white text-lg">{{ $personaje['species'] }}</p>
                </div>
                <div class="bg-gray-700/50 p-3 rounded-lg border border-gray-700">
                    <p class="text-gray-400 text-xs uppercase font-bold mb-1">Género</p>
                    <p class="text-white text-lg">{{ $personaje['gender'] }}</p>
                </div>
                <div class="bg-gray-700/50 p-3 rounded-lg border border-gray-700 col-span-1 sm:col-span-2">
                    <p class="text-gray-400 text-xs uppercase font-bold mb-1">Origen</p>
                    <p class="text-white text-lg flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                        </svg>
                        {{ $personaje['origin']['name'] }}
                    </p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 mt-auto">
                <a href="{{ route('episodios.personaje', $personaje['id']) }}"
                    class="flex-1 text-center bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white font-semibold py-3 px-6 rounded-xl transition-all shadow-lg hover:shadow-blue-500/30">
                    Ver Episodios
                </a>

                <a href="{{ route('index.personajes') }}"
                   class="flex-1 text-center bg-gray-700 hover:bg-gray-600 text-gray-200 font-semibold py-3 px-6 rounded-xl transition-colors border border-gray-600">
                    Regresar
                </a>
            </div>

        </div>
    </div>

</body>
</html>
