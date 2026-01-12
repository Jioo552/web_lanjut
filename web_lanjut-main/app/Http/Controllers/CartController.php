<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang belanja
     */
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('produk')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->produk_id => [
                    'nama' => $item->produk->nama_produk,
                    'qty' => $item->qty,
                    'harga' => $item->produk->harga,
                    'foto' => $item->produk->foto,
                ]];
            })
            ->toArray();

        return view('cart.index', compact('cartItems'));
    }

    /**
     * Tambah item baru ke keranjang atau tingkatkan kuantitas item yang sudah ada.
     */
    public function store(Request $request)
    {
        $produkId = $request->input('produk_id');
        $produk = Produk::find($produkId);
        
        if (!$produk) {
            return back()->with('sweet_alert', [
                'type' => 'error',
                'title' => 'Gagal',
                'message' => 'Produk tidak ditemukan.'
            ]);
        }

        $cart = Cart::firstOrNew([
            'user_id' => Auth::id(),
            'produk_id' => $produkId
        ]);

        if ($cart->exists) {
            $cart->increment('qty');
        } else {
            $cart->qty = 1;
            $cart->save();
        }
        
        return back()->with('sweet_alert', [
            'type' => 'success',
            'title' => 'Berhasil',
            'message' => 'Produk berhasil ditambahkan ke keranjang!'
        ]);
    }

    /**
     * Update kuantitas item di keranjang
     */
    public function update(Request $request, $id)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->where('produk_id', $id)
            ->first();

        if (!$cart) {
            return redirect()->route('cart.index')->with('sweet_alert', [
                'type' => 'error',
                'title' => 'Gagal',
                'message' => 'Item tidak ditemukan dalam keranjang.'
            ]);
        }

        $action = $request->input('action');
        
        if ($action === 'increment') {
            $cart->increment('qty');
        } elseif ($action === 'decrement') {
            if ($cart->qty > 1) {
                $cart->decrement('qty');
            } else {
                $cart->delete();
            }
        }
        
        return redirect()->route('cart.index')->with('sweet_alert', [
            'type' => 'success',
            'title' => 'Berhasil',
            'message' => 'Keranjang berhasil diperbarui.'
        ]);
    }

    /**
     * Hapus satu item produk dari keranjang berdasarkan ID produk.
     */
    public function destroy($id)
    {
        $deleted = Cart::where('user_id', Auth::id())
            ->where('produk_id', $id)
            ->delete();

        if ($deleted) {
            return redirect()->route('cart.index')->with('sweet_alert', [
                'type' => 'success',
                'title' => 'Berhasil',
                'message' => 'Produk berhasil dihapus dari keranjang.'
            ]);
        }
        return redirect()->route('cart.index')->with('sweet_alert', [
            'type' => 'error',
            'title' => 'Gagal',
            'message' => 'Produk gagal dihapus dari keranjang.'
        ]);
    }
}