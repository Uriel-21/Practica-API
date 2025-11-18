<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Episodios - {{ $personaje['name'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-900 min-h-screen text-gray-100 p-6">

    <div class="max-w-6xl mx-auto">

        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-white">
                    Episodios de
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-blue-500">
                        {{ $personaje['name'] }}
                    </span>
                </h1>
                <p class="text-gray-400 mt-1">Lista completa de apariciones</p>
            </div>

            <a href="{{ route('informacion.personajes', $personaje['id']) }}"
               class="group flex items-center bg-gray-800 hover:bg-gray-700 border border-gray-700 text-white px-5 py-2.5 rounded-xl transition-all shadow-lg hover:shadow-green-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-green-400 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Regresar
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($episodios as $e)
                <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 hover:border-green-500/50 transition-all duration-300 hover:-translate-y-1 shadow-lg relative overflow-hidden group">

                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24  from-blue-600/20 to-transparent rounded-full blur-xl group-hover:from-green-500/20 transition-colors"></div>

                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <span class="bg-gray-700/80 text-green-400 text-xs font-bold px-3 py-1 rounded-full border border-gray-600">
                            {{ $e['episode'] }}
                        </span>

                        <div class="flex items-center text-gray-400 text-xs">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $e['air_date'] }}
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-green-400 transition-colors relative z-10">
                        {{ $e['name'] }}
                    </h3>

                </div>
            @endforeach
        </div>

        @if(count((array)$episodios) == 0)
            <div class="text-center py-20 text-gray-500">
                <p>No hay episodios registrados para este personaje.</p>
            </div>
        @endif

    </div>

</body>
</html>
