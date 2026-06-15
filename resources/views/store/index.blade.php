<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tecsup Store - Catálogo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-2 text-center">Catálogo de Productos - Laboratorio 14</h1>
        
        <div class="text-center mb-8">
            <a href="{{ route('killers.index') }}" class="bg-green-600 text-black px-5 py-2.5 rounded-lg hover:bg-green-700 transition font-extrabold shadow-md inline-block">
                🛸 Ver Galería de Personajes (API Externa) 🛸
            </a>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($products as $product)
                <div class="bg-white p-6 rounded-lg shadow-md flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-700">{{ $product->name }}</h2>
                        <p class="text-indigo-600 font-bold mt-2">S/ {{ number_format($product->price, 2) }}</p>
                    </div>
                    <a href="{{ route('checkout', $product->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Comprar</a>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>