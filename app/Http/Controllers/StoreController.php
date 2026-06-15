<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Http;

class StoreController extends Controller
{
    // Listar productos locales (Tu tienda)
    public function index()
    {
        $products = Product::all();
        return view('store.index', compact('products'));
    }

    // Galería estable con asesinos reales de DBD (Simulación de API local antimuerte)
   // Tu función galería con imágenes reales:
   public function galeria(Request $request)
   {
       $search = $request->input('search');

       // Estructura idéntica a una API con imágenes estables de internet
       $killers = [
           [
               'name' => 'The Trapper (El Trampero)',
               'real_name' => 'Evan MacMillan',
               'image' => 'https://raw.githubusercontent.com/ChristChris/dbd-api/main/dbd-api-images/killers/the_trapper.png',
               'biography' => 'Un asesino de área capaz de presionar a los supervivientes usando sus trampas para osos ocultas por el mapa.',
               'weapon' => 'Cleaver (Cuchilla de carnicero)',
               'speed' => '4.6 m/s',
               'terror_radius' => '32 m',
               'difficulty' => 'Fácil'
           ],
           [
               'name' => 'The Wraith (El Espectro)',
               'real_name' => 'Philip Ojomo',
               'image' => 'https://raw.githubusercontent.com/ChristChris/dbd-api/main/dbd-api-images/killers/the_wraith.png',
               'biography' => 'Un asesino sigiloso capaz de volverse invisible al tocar su Campana del lamento para sorprender a sus víctimas.',
               'weapon' => 'Azarov\'s Skull (Cráneo de Azarov)',
               'speed' => '4.6 m/s',
               'terror_radius' => '32 m (0 m invisible)',
               'difficulty' => 'Fácil'
           ],
           [
               'name' => 'The Hillbilly (El Paleto)',
               'real_name' => 'Max Thompson Jr.',
               'image' => 'https://raw.githubusercontent.com/ChristChris/dbd-api/main/dbd-api-images/killers/the_hillbilly.png',
               'biography' => 'Un asesino de alta movilidad capaz de recorrer el mapa a toda velocidad usando su motosierra e incapacitar al instante.',
               'weapon' => 'The Cattle Hammer & Chainsaw',
               'speed' => '4.6 m/s',
               'terror_radius' => '32 m',
               'difficulty' => 'Difícil'
           ]
       ];

       // Filtro de búsqueda
       if ($search) {
           $killers = array_filter($killers, function($killer) use ($search) {
               return str_contains(strtolower($killer['name']), strtolower($search)) || 
                      str_contains(strtolower($killer['real_name']), strtolower($search));
           });
       }

       return view('killers', compact('killers', 'search'));
   }
    public function checkout(Product $product)
    {
        return view('store.checkout', compact('product'));
    }

    // Procesar el pago con la API de Stripe
    public function processCheckout(Request $request, Product $product)
    {
        $response = Http::asForm()
            ->withBasicAuth(config('services.stripe.secret'), '')
            ->post('https://api.stripe.com/v1/payment_intents', [
                'amount' => intval($product->price * 100), // Centavos
                'currency' => 'usd',
                'payment_method_types[]' => 'card',
                'confirm' => 'false',
            ]);

        $stripeData = $response->json();

        if ($response->successful()) {
            $order = Order::create([
                'product_id' => $product->id,
                'customer_name' => $request->customer_name,
                'total' => $product->price,
                'status' => 'paid',
                'stripe_payment_id' => $stripeData['id'],
            ]);

            // Enviar notificación a Telegram
            $this->notifyTelegram($order, $product);

            return redirect('/')->with('success', 'Pedido procesado correctamente y notificado a Telegram.');
        }

        return back()->withErrors('Error al procesar el pago con Stripe.');
    }

    // Envío automático a la API REST de Telegram
    private function notifyTelegram(Order $order, Product $product)
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        $mensaje = "🛒 *Nuevo pedido Tecsup*\n" .
                   "👤 *Cliente:* {$order->customer_name}\n" .
                   "📦 *Producto:* {$product->name}\n" .
                   "💰 *Total:* S/ {$order->total}\n" .
                   "✅ *Estado:* {$order->status}";

        Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $mensaje,
            'parse_mode' => 'Markdown'
        ]);
    }
}