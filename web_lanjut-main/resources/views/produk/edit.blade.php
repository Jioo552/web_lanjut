<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Produk: ') . $produk->nama_produk }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    {{-- Form untuk UPDATE (panggil route produk.update) --}}
                    <form method="POST" action="{{ route('produk.update', $produk) }}" enctype="multipart/form-data">
                        @csrf
                        @method('patch') {{-- Menggunakan metode PATCH untuk update --}}

                        <!-- Nama Produk -->
                        <div class="mt-4">
                            <x-input-label for="nama_produk" :value="__('Nama Produk')" />
                            <x-text-input id="nama_produk" class="block mt-1 w-full" type="text" name="nama_produk" :value="old('nama_produk', $produk->nama_produk)" required autofocus />
                            <x-input-error :messages="$errors->get('nama_produk')" class="mt-2" />
                        </div>

                        <!-- Kategori -->
                        <div class="mt-4">
                            <x-input-label for="kategori" :value="__('Kategori (Opsional)')" />
                            <x-text-input id="kategori" class="block mt-1 w-full" type="text" name="kategori" :value="old('kategori', $produk->kategori)" />
                            <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                        </div>

                        <!-- Harga dan Stok -->
                        <div class="mt-4 grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="harga" :value="__('Harga (Rp)')" />
                                <x-text-input id="harga" class="block mt-1 w-full" type="number" name="harga" :value="old('harga', $produk->harga)" required min="0" />
                                <x-input-error :messages="$errors->get('harga')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="stok" :value="__('Stok')" />
                                <x-text-input id="stok" class="block mt-1 w-full" type="number" name="stok" :value="old('stok', $produk->stok)" required min="0" />
                                <x-input-error :messages="$errors->get('stok')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mt-4">
                            <x-input-label for="deskripsi" :value="__('Deskripsi Produk (Opsional)')" />
                            <textarea id="deskripsi" name="deskripsi" rows="4" class="block w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 mt-1" >{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                            <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                        </div>
                        
                        <!-- Foto Saat Ini -->
                        @if ($produk->foto)
                        <div class="mt-4">
                            <x-input-label :value="__('Foto Saat Ini')" />
                            <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}" class="w-24 h-24 object-cover rounded-md mt-2 border border-gray-300 dark:border-gray-700">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengganti.</p>
                        </div>
                        @endif

                        <!-- Ganti Foto Produk -->
                        <div class="mt-4">
                            <x-input-label for="foto" :value="__('Ganti Foto Produk (Opsional, Max 2MB)')" />
                            <input id="foto" class="block w-full text-sm text-gray-900 dark:text-gray-100 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 dark:placeholder-gray-400 focus:outline-none p-2 mt-1" type="file" name="foto">
                            <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                        </div>

                        <!-- Promo Percent dan New Flag -->
                        <div class="mt-4 grid grid-cols-2 gap-4 items-center">
                            <div>
                                <x-input-label for="promo_percent" :value="__('Promo (% - Opsional)')" />
                                <x-text-input id="promo_percent" class="block mt-1 w-full" type="number" name="promo_percent" :value="old('promo_percent', $produk->promo_percent ?? '')" min="0" max="100" />
                                <x-input-error :messages="$errors->get('promo_percent')" class="mt-2" />
                            </div>
                            <div class="flex items-center">
                                <input id="is_new" type="checkbox" name="is_new" value="1" {{ old('is_new', $produk->is_new ?? false) ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" />
                                <label for="is_new" class="ml-2 block text-sm text-gray-900 dark:text-gray-100">Tandai sebagai 'Baru'</label>
                            </div>
                        </div>

                        <!-- Low stock threshold -->
                        <div class="mt-4">
                            <x-input-label for="low_stock_threshold" :value="__('Low Stock Threshold (notifikasi)')" />
                            <x-text-input id="low_stock_threshold" class="block mt-1 w-40" type="number" name="low_stock_threshold" :value="old('low_stock_threshold', $produk->low_stock_threshold ?? 5)" min="0" />
                            <p class="text-xs text-gray-500 mt-1">Produk akan dianggap stok rendah ketika jumlah stok &le; nilai ini.</p>
                            <x-input-error :messages="$errors->get('low_stock_threshold')" class="mt-2" />
                        </div>


                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('produk.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 mr-4">
                                {{ __('Batal') }}
                            </a>
                            <x-primary-button>
                                {{ __('Perbarui Produk') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>