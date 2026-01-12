<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Produk: ') . $produk->nama_produk }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg overflow-hidden">
                <div class="lg:flex">
                    
                    {{-- Bagian Kiri: Foto Produk --}}
                    <div class="lg:w-1/3 p-6 flex justify-center items-center bg-gray-50 dark:bg-gray-700">
                        <img src="{{ $produk->foto ? asset('storage/' . $produk->foto) : 'https://via.placeholder.com/300x300?text=No+Image' }}"
                             alt="{{ $produk->nama_produk }}"
                             class="w-64 h-64 object-cover rounded-xl shadow-lg border border-gray-200 dark:border-gray-600 transition-all duration-300 transform hover:scale-105">
                    </div>

                    {{-- Bagian Kanan: Informasi Detail --}}
                    <div class="lg:w-2/3 p-8">
                        
                        {{-- Nama dan Kategori --}}
                        <div class="flex items-start justify-between mb-4">
                            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">
                                {{ $produk->nama_produk }}
                            </h1>
                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-300">
                                {{ $produk->kategori ?? 'Tanpa Kategori' }}
                            </span>
                        </div>
                        
                        {{-- Harga --}}
                        <p class="text-4xl font-bold text-indigo-600 dark:text-indigo-400 mb-6">
                            Rp{{ number_format($produk->harga, 0, ',', '.') }}
                        </p>

                        {{-- Status dan Stok --}}
                        <div class="mb-6 flex space-x-6">
                            @php
                                $stok = $produk->stok;
                                $status_text = ($stok > 0) ? 'Tersedia' : 'Stok Habis';
                                $status_class = ($stok > 0) ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400';
                            @endphp
                            
                            <div class="text-gray-600 dark:text-gray-300">
                                <span class="font-medium">Status:</span> 
                                <span class="{{ $status_class }} font-bold">{{ $status_text }}</span>
                            </div>
                            
                            <div class="text-gray-600 dark:text-gray-300">
                                <span class="font-medium">Stok:</span> 
                                <span class="font-bold">{{ $stok }} unit</span>
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mt-8 mb-3 border-b border-gray-200 dark:border-gray-700 pb-1">Deskripsi Produk</h3>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-line">
                            {{ $produk->deskripsi ?? 'Tidak ada deskripsi yang tersedia untuk produk ini.' }}
                        </p>

                        {{-- Tombol Aksi --}}
                        <div class="mt-10 flex space-x-4">
                            
                            {{-- Tombol Kembali --}}
                            <a href="{{ route('produk.index') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-base font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Kembali ke Daftar
                            </a>
                            
                            {{-- Tombol Admin (Edit & Hapus) --}}
                            @if (Auth::user()->is_admin ?? true)
                                <div class="flex space-x-4">
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('produk.edit', $produk) }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-yellow-500 hover:bg-yellow-600 transition shadow-sm">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        Edit Produk
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('produk.destroy', $produk) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 transition shadow-sm">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Hapus Produk
                                        </button>
                                    </form>
                                </div>
                            @endif
                            
                        </div>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>