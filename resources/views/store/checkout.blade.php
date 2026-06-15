<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Checkout - {{ $product->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center text-indigo-600 mb-4">Confirmar Pedido</h2>
        
        <div class="bg-gray-50 p-4 rounded mb-6 border">
            <p class="text-sm text-gray-500">Producto seleccionado:</p>
            <p class="font-bold text-lg text-gray-800">{{ $product->name }}</p>
            <p class="text-indigo-600 font-bold">S/ {{ number_format($product->price, 2) }}</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('checkout.process', $product->id) }}" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nombre del Cliente</label>
                <input type="text" name="customer_name" required class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Ej. Juan Pérez">
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-bold hover:bg-indigo-700 transition">
                Pagar con Stripe (Modo Prueba)
            </button>
        </form>
    </div>
</body>
</html>