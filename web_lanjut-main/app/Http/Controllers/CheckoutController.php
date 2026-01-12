<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\ShippingRate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class CheckoutController extends Controller
{
    // Show checkout page
    public function index()
    {
        $userId = Auth::id();
        // Prefer DB cart for authenticated users, otherwise fall back to session cart
        $cartItems = collect();

        if ($userId) {
            $dbItems = Cart::where('user_id', $userId)->with('produk')->get();
            if ($dbItems->isNotEmpty()) {
                $cartItems = $dbItems;
            }
        }

        // If cart still empty, try session-based cart (guest)
        if ($cartItems->isEmpty()) {
            $sessionCart = session('cart', []);
            foreach ($sessionCart as $prodId => $data) {
                $produk = Produk::find($prodId);
                $qty = isset($data['qty']) ? intval($data['qty']) : (isset($data['quantity']) ? intval($data['quantity']) : 1);
                // create a simple object compatible with views expecting ->produk and ->qty
                $item = (object) [
                    'produk_id' => $prodId,
                    'qty' => $qty,
                    'produk' => $produk,
                    'meta' => $data,
                ];
                $cartItems->push($item);
            }
        }

        $total = $cartItems->reduce(function($carry, $c){
            $harga = 0;
            if (isset($c->produk) && $c->produk) {
                $harga = $c->produk->harga ?? 0;
            } else {
                // try session meta price
                $harga = data_get($c, 'meta.harga', 0) ?: data_get($c, 'meta.price', 0);
            }
            return $carry + ($harga * ($c->qty ?? 1));
        }, 0);

        // Fetch shipping rates from database
        $shippingRates = ShippingRate::all()->groupBy('type')->map(function($rates) {
            return $rates->pluck('base_price', 'distance_km')->toArray();
        })->toArray();

        return view('checkout.index', compact('cartItems', 'total', 'shippingRates'));
    }

    // Process checkout: create order and redirect to mock payment
    public function process(Request $request)
    {
        try {
            $shippingMethod = $request->input('shipping_method', 'pickup');
            $paymentMethod = $request->input('payment_method', 'cash');
            
            $rules = [
                'recipient_name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'shipping_method' => 'required|in:pickup,in_city,out_city',
                'payment_method' => 'required|in:cash,card,bank',
            ];

            $messages = [
                'recipient_name.required' => 'Nama penerima harus diisi',
                'phone.required' => 'Nomor telepon harus diisi',
                'shipping_method.required' => 'Pilih metode pengiriman',
                'payment_method.required' => 'Pilih metode pembayaran',
            ];

            // Only require address fields for delivery methods
            if ($shippingMethod !== 'pickup') {
                $rules['shipping_address'] = 'required|string|max:2000';
                $rules['city'] = 'required|string|max:255';
                $rules['postal_code'] = 'required|string|max:10';
                $rules['distance_km'] = 'required|numeric|min:0.5';
                $rules['package_size'] = 'required|in:small,medium,large';
                
                $messages = array_merge($messages, [
                    'shipping_address.required' => 'Alamat pengiriman harus diisi',
                    'city.required' => 'Kota harus diisi',
                    'postal_code.required' => 'Kode pos harus diisi',
                    'distance_km.required' => 'Jarak pengiriman harus diisi',
                    'distance_km.numeric' => 'Jarak harus berupa angka',
                    'distance_km.min' => 'Jarak minimal 0.5 km',
                    'package_size.required' => 'Ukuran barang harus dipilih',
                ]);
            }

            // Add validation for card type
            if ($paymentMethod === 'card') {
                $rules['card_type'] = 'required|in:credit,debit';
                $messages['card_type.required'] = 'Jenis kartu harus dipilih';
            }

            // Add validation for bank
            if ($paymentMethod === 'bank') {
                $rules['bank_name'] = 'required|in:bri,bca,bni';
                $messages['bank_name.required'] = 'Bank harus dipilih';
            }

            $validated = $request->validate($rules, $messages);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Checkout validation failed', [
                'errors' => $e->errors(),
                'user_id' => Auth::id()
            ]);
            throw $e;
        }

        $userId = Auth::id();

        // Gather items (prefer DB cart for authenticated users)
        $cartItems = collect();
        if ($userId) {
            $dbItems = Cart::where('user_id', $userId)->with('produk')->get();
            if ($dbItems->isNotEmpty()) {
                $cartItems = $dbItems;
            }
        }

        // fallback to session cart
        if ($cartItems->isEmpty()) {
            $sessionCart = session('cart', []);
            foreach ($sessionCart as $prodId => $data) {
                $produk = Produk::find($prodId);
                $qty = isset($data['qty']) ? intval($data['qty']) : (isset($data['quantity']) ? intval($data['quantity']) : 1);
                $item = (object) [
                    'produk_id' => $prodId,
                    'qty' => $qty,
                    'produk' => $produk,
                    'meta' => $data,
                ];
                $cartItems->push($item);
            }
        }

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('sweet_alert', [
                'type' => 'error', 'title' => 'Gagal', 'message' => 'Keranjang kosong.'
            ]);
        }

        $total = $cartItems->reduce(function($carry, $c){
            $harga = 0;
            if (isset($c->produk) && $c->produk) {
                $harga = $c->produk->harga ?? 0;
            } else {
                $harga = data_get($c, 'meta.harga', 0) ?: data_get($c, 'meta.price', 0);
            }
            return $carry + ($harga * ($c->qty ?? 1));
        }, 0);

        // Calculate shipping cost based on method
        $shippingCost = 0;
        if ($shippingMethod !== 'pickup') {
            $distance = floatval($request->input('distance_km'));
            $packageSize = $request->input('package_size', 'medium');
            
            // Package size multipliers
            $multipliers = [
                'small' => 1.0,
                'medium' => 1.2,
                'large' => 1.5
            ];
            $multiplier = $multipliers[$packageSize] ?? 1.0;

            // Fetch shipping rates from database (dynamic)
            $rates = [];
            $dbRates = ShippingRate::all();
            foreach ($dbRates as $rate) {
                if (!isset($rates[$rate->type])) {
                    $rates[$rate->type] = [];
                }
                $rates[$rate->type][$rate->distance_km] = (int)$rate->base_price;
            }

            $basePrice = $this->getShippingPrice($shippingMethod, $distance, $rates);
            $shippingCost = ceil($basePrice * $multiplier);
        }

        try {
            $order = Order::create([
                'user_id' => $userId,
                'total' => $total + $shippingCost,
                'status' => 'pending',
                'payment_method' => $paymentMethod,
                'shipping_method' => $shippingMethod,
                'shipping_address' => $request->input('shipping_address'),
                'recipient_name' => $request->input('recipient_name'),
                'phone' => $request->input('phone'),
                'city' => $request->input('city'),
                'postal_code' => $request->input('postal_code'),
                'distance_km' => $request->input('distance_km'),
                'shipping_cost' => $shippingCost,
                'meta' => [
                    'created_from' => 'checkout', 
                    'package_size' => $request->input('package_size'),
                    'card_type' => $request->input('card_type'),
                    'bank_name' => $request->input('bank_name')
                ]
            ]);

            \Log::info('Order created successfully', [
                'order_id' => $order->id,
                'user_id' => $userId,
                'total' => $order->total
            ]);

            foreach ($cartItems as $c) {
                $produkId = $c->produk_id ?? null;
                $nama = isset($c->produk) && $c->produk ? ($c->produk->nama_produk ?? 'Produk') : data_get($c, 'meta.nama', data_get($c, 'meta.name', 'Produk'));
                $harga = isset($c->produk) && $c->produk ? ($c->produk->harga ?? 0) : (data_get($c, 'meta.harga', 0) ?: data_get($c, 'meta.price', 0));
                $qty = $c->qty ?? 1;
                OrderItem::create([
                    'order_id' => $order->id,
                    'produk_id' => $produkId,
                    'nama' => $nama,
                    'qty' => $qty,
                    'harga' => $harga,
                    'subtotal' => ($harga * $qty),
                ]);
            }

            \Log::info('Order items created successfully', [
                'order_id' => $order->id,
                'items_count' => $cartItems->count()
            ]);

            // DO NOT clear cart here - will clear after payment success
            // This way if redirect fails, user can still retry

            // Redirect to mock payment page
            $redirectUrl = route('checkout.pay', ['order' => $order->id]);
            \Log::info('Redirecting to payment page', ['url' => $redirectUrl]);
            
            return redirect($redirectUrl);

        } catch (\Exception $e) {
            \Log::error('Order creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $userId
            ]);
            throw $e;
        }
    }

    // Mock payment gateway page
    public function pay(Order $order)
    {
        return view('checkout.pay', compact('order'));
    }

    // Simulate payment callback (mark as paid or failed)
    public function paymentCallback(Request $request, Order $order)
    {
        $userId = Auth::id();
        $action = $request->input('action', 'pay');
        
        if ($action === 'pay') {
            $order->update(['status' => 'paid', 'payment_method' => 'mock']);
            
            // Reduce stock for each item in the order
            $order->load('items');
            foreach ($order->items as $item) {
                if ($item->produk_id) {
                    $produk = Produk::find($item->produk_id);
                    if ($produk) {
                        $newStock = max(0, $produk->stok - $item->qty);
                        $produk->update(['stok' => $newStock]);
                        
                        \Log::info('Stock reduced', [
                            'produk_id' => $item->produk_id,
                            'nama' => $produk->nama_produk,
                            'qty_sold' => $item->qty,
                            'new_stock' => $newStock
                        ]);
                    }
                }
            }
            
            // ONLY clear cart after payment success
            if ($userId) {
                Cart::where('user_id', $userId)->delete();
            }
            session()->forget('cart');
            
            \Log::info('Payment successful - cart cleared', [
                'order_id' => $order->id,
                'user_id' => $userId
            ]);
            
            return redirect()->route('checkout.success', ['order' => $order->id]);
        }

        // Payment failed - don't clear cart so user can retry
        $order->update(['status' => 'failed']);
        
        \Log::warning('Payment failed - cart preserved for retry', [
            'order_id' => $order->id,
            'user_id' => $userId
        ]);
        
        return redirect()->route('checkout.index')->with('sweet_alert', [
            'type' => 'error', 'title' => 'Pembayaran Gagal', 'message' => 'Pembayaran gagal. Silakan coba lagi.'
        ]);
    }

    // Success page
    public function success(Order $order)
    {
        return view('checkout.success', compact('order'));
    }

    // Dedicated print view (nota)
    public function printNota(Order $order)
    {
        // Ensure items are loaded
        $order->load('items');
        return view('checkout.print-nota', compact('order'));
    }

    /**
     * Calculate shipping price based on type and distance
     */
    private function getShippingPrice($type, $distance, $rates)
    {
        if (!isset($rates[$type])) {
            return 0;
        }

        $typeRates = $rates[$type];
        $closestDistance = null;
        $closestPrice = 0;

        // Find the appropriate rate for the distance
        foreach ($typeRates as $dist => $price) {
            if ($dist <= $distance) {
                if ($closestDistance === null || $dist > $closestDistance) {
                    $closestDistance = $dist;
                    $closestPrice = $price;
                }
            }
        }

        // If distance is less than minimum, use minimum rate
        if ($closestDistance === null) {
            $minDist = min(array_keys($typeRates));
            $closestPrice = $typeRates[$minDist];
        }

        return $closestPrice;
    }

    // Update delivery status
    public function updateDeliveryStatus(Request $request, $orderId)
    {
        $order = Order::find($orderId);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order tidak ditemukan'], 404);
        }

        // Verify user is the owner of the order
        if ($order->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Validate input
        $validated = $request->validate([
            'delivery_status' => 'required|in:pending,selesai,returned'
        ]);

        // Update delivery status
        $order->update([
            'delivery_status' => $validated['delivery_status']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status pengiriman berhasil diperbarui',
            'delivery_status' => $order->delivery_status
        ]);
    }
}
