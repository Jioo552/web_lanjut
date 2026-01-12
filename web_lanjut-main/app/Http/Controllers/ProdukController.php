<?php

namespace App\Http\Controllers;

use App\Models\Produk; // Pastikan ini sudah diimpor!
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Untuk upload file

class ProdukController extends Controller
{
    /**
     * READ: Menampilkan daftar semua produk (Index).
     */
    public function index(Request $request)
    {
        // 1. Query dasar
        $query = Produk::orderBy('created_at', 'desc');
        
        // 2. Terapkan filter kategori jika ada
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }
        
        // 3. Terapkan filter pencarian jika ada
        if ($request->has('kata_kunci') && $request->kata_kunci != '') {
            $query->where('nama_produk', 'like', '%' . $request->kata_kunci . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->kata_kunci . '%');
        }
        
        // 4. Ambil data produk dengan pagination
        $produks = $query->paginate(8)->withQueryString();
        
        // 5. Ambil daftar kategori unik untuk dropdown
        $categories = Produk::distinct()->whereNotNull('kategori')->pluck('kategori');
        
        // 6. Kembalikan view dengan data produk dan kategori
        return view('produk.index', compact('produks', 'categories'));
    }

    /**
     * CREATE: Menampilkan form untuk membuat produk baru.
     */
    public function create()
    {
        return view('produk.create');
    }

    /**
     * CREATE: Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'promo_percent' => 'nullable|integer|min:0|max:100',
            'is_new' => 'nullable|boolean',
            'deskripsi' => 'nullable|string',
            // Aturan untuk foto: harus berupa file gambar, max 2MB
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
        ]);

        $data = $request->except('foto'); // Ambil semua data kecuali foto
        
        // 2. Upload Foto (jika ada)
        if ($request->hasFile('foto')) {
            // Simpan foto di folder 'public/produks'
            $path = $request->file('foto')->store('produks', 'public');
            $data['foto'] = $path;
        } else {
             $data['foto'] = null;
        }

        // 3. Buat dan simpan Produk
    // Normalize checkbox
    if(isset($data['is_new'])){ $data['is_new'] = (bool) $data['is_new']; }
    Produk::create($data);

        // 4. Redirect dengan pesan sukses
        return redirect()->route('produk.index')
                         ->with('sweet_alert', [
                             'type' => 'success',
                             'title' => 'Berhasil!',
                             'message' => 'Produk berhasil ditambahkan!'
                         ]);
    }

    /**
     * READ: Menampilkan detail produk tertentu. (Biasanya tidak perlu di e-commerce sederhana)
     */
    public function show(Produk $produk)
    {
        // Metode ini akan otomatis menemukan Produk berdasarkan ID berkat Route Model Binding
        return view('produk.show', compact('produk'));
    }

    /**
     * UPDATE: Menampilkan form edit.
     */
    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    /**
     * UPDATE: Memperbarui produk di database.
     */
    public function update(Request $request, Produk $produk)
    {
        // 1. Validasi Input (sama seperti Store, tapi foto tidak wajib)
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'promo_percent' => 'nullable|integer|min:0|max:100',
            'is_new' => 'nullable|boolean',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->except('_token', '_method', 'foto');
    if(isset($data['is_new'])){ $data['is_new'] = (bool) $data['is_new']; }
        
        // 2. Upload Foto Baru (jika ada)
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
                Storage::disk('public')->delete($produk->foto);
            }
            // Simpan foto baru
            $path = $request->file('foto')->store('produks', 'public');
            $data['foto'] = $path;
        }
        
        // 3. Update Produk
        $produk->update($data);

        // 4. Redirect
        return redirect()->route('produk.index')
                         ->with('sweet_alert', [
                             'type' => 'success',
                             'title' => 'Berhasil!',
                             'message' => 'Produk berhasil diperbarui!'
                         ]);
    }

    /**
     * DELETE: Menghapus produk dari database.
     */
    public function destroy(Produk $produk)
    {
        // 1. Hapus foto dari storage (jika ada)
        if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
            Storage::disk('public')->delete($produk->foto);
        }

        // 2. Hapus Produk
        $produk->delete();

        // 3. Redirect
        return redirect()->route('produk.index')
                         ->with('sweet_alert', [
                             'type' => 'success',
                             'title' => 'Berhasil!',
                             'message' => 'Produk berhasil dihapus!'
                         ]);
    }

    /**
     * Inline update for low_stock_threshold via AJAX
     */
    public function updateThreshold(Request $request, Produk $produk)
    {
        $request->validate([
            'low_stock_threshold' => 'required|integer|min:0',
        ]);

        $produk->low_stock_threshold = (int) $request->input('low_stock_threshold');
        $produk->save();

        return response()->json([
            'success' => true,
            'message' => 'Threshold berhasil diperbarui',
            'low_stock_threshold' => $produk->low_stock_threshold,
        ]);
    }
}