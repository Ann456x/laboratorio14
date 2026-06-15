<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DbD - Galería de Asesinos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white p-10">
    <div class="max-w-6xl mx-auto">
        
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-red-600 mb-2">🩸 ENTIDAD: Galería de Asesinos DbD 🩸</h1>
            <p class="text-gray-400">Consumiendo catálogo dinámico con imágenes y datos de Dead by Daylight</p>
            <a href="/" class="text-indigo-400 hover:underline mt-4 inline-block">← Volver a la Tienda</a>
        </div>

        <div class="max-w-md mx-auto mb-10">
            <form action="{{ route('killers.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre (ej. Trapper, Wraith)..." 
                       class="w-full px-4 py-2 bg-gray-950 border border-gray-800 rounded-lg text-white outline-none focus:border-red-600">
                <button type="submit" class="bg-red-700 px-6 py-2 rounded-lg font-bold hover:bg-red-600 transition text-white">Buscar</button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($killers as $killer)
                <div class="bg-gray-900 rounded-lg border border-gray-800 overflow-hidden hover:border-red-600 transition shadow-2xl flex flex-col justify-between">
                    
                    <div class="bg-black p-4 flex justify-center items-center border-b border-gray-800 h-64">
                        <img src="{{ $killer['image'] }}" alt="{{ $killer['name'] }}" class="h-full object-contain">
                    </div>

                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-red-500 mb-1">{{ $killer['name'] }}</h2>
                            <p class="text-gray-400 text-xs mb-3 italic">Nombre real: {{ $killer['real_name'] }}</p>
                            
                            <p class="text-gray-300 text-sm mb-4 bg-gray-950 p-3 rounded border border-gray-800 line-clamp-3">
                                {{ $killer['biography'] }}
                            </p>
                        </div>
                        
                        <div class="bg-gray-950 p-3 rounded text-xs text-gray-400 space-y-1 border border-gray-800">
                            <p><strong class="text-gray-200">Arma:</strong> {{ $killer['weapon'] }}</p>
                            <p><strong class="text-gray-200">Velocidad:</strong> {{ $killer['speed'] }}</p>
                            <p><strong class="text-gray-200">Radio de terror:</strong> {{ $killer['terror_radius'] }}</p>
                            <p><strong class="text-gray-200">Dificultad:</strong> <span class="text-red-400 font-bold">{{ $killer['difficulty'] }}</span></p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center text-gray-500 py-10">
                    Ningún asesino coincide con tu búsqueda.
                </div>
            @endforelse
        </div>

    </div>
</body>
</html>