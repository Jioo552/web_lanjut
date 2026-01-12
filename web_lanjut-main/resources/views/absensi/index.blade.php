<x-app-layout>
    {{-- 1. HEADER HALAMAN --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Manajemen Absensi Karyawan') }}
            </h2>
            {{-- Tombol Daftar Karyawan (buka daftar) --}}
            <button x-data @click="$dispatch('open-modal', 'daftar-karyawan-modal')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 transition duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                Daftar Karyawan
            </button>
        </div>
    </x-slot>

    {{-- 2. KONTEN UTAMA --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Notifications handled by SweetAlert (server can set session('sweet_alert') or legacy keys) --}}
            @if (session('success'))
                <script>document.addEventListener('DOMContentLoaded', () => { window.showAlert({ type: 'success', message: @json(session('success')), duration: 3000 }); });</script>
            @endif
            @if (session('error'))
                <script>document.addEventListener('DOMContentLoaded', () => { window.showAlert({ type: 'error', message: @json(session('error')), duration: 4000 }); });</script>
            @endif
            @if (session('info'))
                <script>document.addEventListener('DOMContentLoaded', () => { window.showAlert({ type: 'info', message: @json(session('info')), duration: 3500 }); });</script>
            @endif

            {{-- Aksi Massal & Reset --}}
            <div class="mb-6 p-4 glass-card flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="text-center sm:text-left">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Aksi Cepat</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Terapkan status absensi untuk semua karyawan yang belum absen.</p>
                </div>
                    <div class="flex items-center gap-2">
                    <form action="{{ route('absensi.semua') }}" method="POST" class="inline-flex" onsubmit="event.preventDefault(); const f=this; window.showAlert({ type: 'warning', title: 'Konfirmasi', message: 'Terapkan status Hadir untuk semua karyawan yang belum absen?', autoClose: false, onConfirm: function(){ f.submit(); } }); return false;">
                        @csrf
                        <input type="hidden" name="status" value="Hadir">
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-green-500 hover:bg-green-600 transition">
                            Hadir Semua
                        </button>
                    </form>
                    <form action="{{ route('absensi.reset') }}" method="POST" onsubmit="event.preventDefault(); const f=this; window.showAlert({ type: 'warning', title: 'Reset Absensi', message: 'Anda yakin ingin mereset semua data absensi hari ini?', autoClose: false, onConfirm: function(){ f.submit(); } }); return false;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-red-500 hover:bg-red-600 transition">
                            Reset Absensi
                        </button>
                    </form>
                </div>
            </div>

            {{-- FORM UTAMA ABSENSI --}}
            <form action="{{ route('absensi.update') }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="glass-card overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-1">Daftar Absensi Hari Ini</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Tanggal: {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</p>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Karyawan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @php
                                        $absensiMap = $absensiHariIni->keyBy('karyawan_id');
                                    @endphp
                                    @forelse ($karyawan as $ky)
                                        @php
                                            $absen = $absensiMap->get($ky->id);
                                        @endphp
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $ky->nama }}</div>
                                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $ky->kode_karyawan }} - {{ $ky->jabatan }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <select name="absensi[{{ $ky->id }}][status]" class="w-full rounded-md shadow-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                    @foreach (['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Cuti', 'Alpha'] as $status)
                                                        <option value="{{ $status }}" @if($absen && $absen->status == $status) selected @endif>{{ $status }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="text" name="absensi[{{ $ky->id }}][keterangan]" value="{{ $absen->keterangan ?? '' }}" placeholder="Opsional" class="w-full rounded-md shadow-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                                Tidak ada data karyawan aktif. Silakan tambahkan karyawan terlebih dahulu.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Simpan Perubahan Absensi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL DAFTAR KARYAWAN --}}
    <x-modal name="daftar-karyawan-modal" focusable>
        <div class="p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Daftar Karyawan</h2>

                <button x-data @click="$dispatch('open-modal', 'tambah-karyawan-modal')" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-green-600 hover:bg-green-700 transition duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Tambah Karyawan
                </button>
            </div>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Daftar karyawan aktif. Gunakan tombol tambah untuk menambahkan karyawan baru.</p>

            <div class="mt-4 overflow-auto max-h-96">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jabatan</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($karyawan as $ky)
                            <tr>
                                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ $ky->nama }}</td>
                                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $ky->kode_karyawan }}</td>
                                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $ky->jabatan }}</td>
                                <td class="px-6 py-3 whitespace-nowrap text-sm text-center">
                                    <div class="inline-flex items-center gap-2">
                                        {{-- Lihat (eye) --}}
                                        <button x-data @click.prevent="(async()=>{ const id={{ $ky->id }}; const res=await fetch('{{ url('/absensi/get-karyawan') }}/'+id); if(res.ok){ const data=await res.json(); window.dispatchEvent(new CustomEvent('open-karyawan-view', { detail: data })); $dispatch('open-modal','lihat-karyawan-modal'); } else { window.showAlert({ type:'error', message:'Gagal memuat data karyawan.' }); } })()" title="Lihat detail" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>

                                        {{-- Edit (pencil) --}}
                                        <button x-data @click.prevent="(async()=>{ const id={{ $ky->id }}; const res=await fetch('{{ url('/absensi/get-karyawan') }}/'+id); if(res.ok){ const data=await res.json(); window.dispatchEvent(new CustomEvent('open-karyawan-edit', { detail: data })); $dispatch('open-modal','edit-karyawan-modal'); } else { window.showAlert({ type:'error', message:'Gagal memuat data karyawan.' }); } })()" title="Edit karyawan" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h6m0 0v6M11 5l9 9-6 6-9-9 6-6z"></path></svg>
                                        </button>

                                        {{-- Cetak slip (printer) --}}
                                        <a href="{{ url('/absensi/cetak-slip/'.$ky->id) }}" target="_blank" title="Cetak slip gaji" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18H4a2 2 0 01-2-2V9a2 2 0 012-2h16a2 2 0 012 2v7a2 2 0 01-2 2h-2"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 14h12v6H6v-6z"></path></svg>
                                        </a>

                                        {{-- Hapus (trash) --}}
                                        <button x-data @click.prevent="(function(){ const f=document.getElementById('hapus-karyawan-{{ $ky->id }}'); window.showAlert({ type:'warning', title:'Hapus Karyawan', message:'Anda yakin ingin menghapus karyawan {{ addslashes($ky->nama) }}?', autoClose:false, onConfirm:function(){ f.submit(); } }); })()" title="Hapus karyawan" class="text-red-500 hover:text-red-700 dark:hover:text-red-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"></path></svg>
                                        </button>

                                        {{-- Hidden delete form --}}
                                        <form id="hapus-karyawan-{{ $ky->id }}" action="{{ route('absensi.hapus-karyawan', $ky->id) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Belum ada karyawan aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Tutup</x-secondary-button>
            </div>
        </div>
    </x-modal>

    {{-- MODAL TAMBAH KARYAWAN --}}
    <x-modal name="tambah-karyawan-modal" :show="$errors->any()" focusable>
        <form method="post" action="{{ route('karyawan.tambah') }}" class="p-6">
            @csrf

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Tambah Karyawan Baru') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Isi formulir di bawah untuk menambahkan data karyawan baru.') }}
            </p>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Kode Karyawan (Otomatis) --}}
                <div>
                    <x-input-label for="kode_karyawan" value="Kode Karyawan" />
                    <x-text-input id="kode_karyawan" name="kode_karyawan" type="text" class="mt-1 block w-full bg-gray-100 dark:bg-gray-800" :value="$nextKode" readonly />
                </div>

                {{-- Nama --}}
                <div>
                    <x-input-label for="nama" value="Nama Lengkap" />
                    <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama')" required autofocus />
                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                </div>

                {{-- Jabatan --}}
                <div>
                    <x-input-label for="jabatan" value="Jabatan" />
                    <select id="jabatan" name="jabatan" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                        @foreach(\App\Models\Karyawan::getJabatanOptions() as $jabatan)
                            <option value="{{ $jabatan }}" {{ old('jabatan') == $jabatan ? 'selected' : '' }}>{{ $jabatan }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('jabatan')" class="mt-2" />
                </div>

                {{-- Gaji Pokok --}}
                <div>
                    <x-input-label for="gaji_pokok" value="Gaji Pokok (per hari)" />
                    <x-text-input id="gaji_pokok" name="gaji_pokok" type="number" class="mt-1 block w-full" :value="old('gaji_pokok')" required />
                    <x-input-error :messages="$errors->get('gaji_pokok')" class="mt-2" />
                </div>

                {{-- Email --}}
                <div class="md:col-span-2">
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Telepon --}}
                <div class="md:col-span-2">
                    <x-input-label for="telepon" value="Nomor Telepon" />
                    <x-text-input id="telepon" name="telepon" type="text" class="mt-1 block w-full" :value="old('telepon')" required />
                    <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
                </div>

                {{-- Alamat --}}
                <div class="md:col-span-2">
                    <x-input-label for="alamat" value="Alamat" />
                    <textarea id="alamat" name="alamat" rows="2" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">{{ old('alamat') }}</textarea>
                    <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                </div>

                {{-- Tempat / Tanggal Lahir --}}
                <div>
                    <x-input-label for="tempat_lahir" value="Tempat Lahir" />
                    <x-text-input id="tempat_lahir" name="tempat_lahir" type="text" class="mt-1 block w-full" :value="old('tempat_lahir')" />
                    <x-input-error :messages="$errors->get('tempat_lahir')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="tanggal_lahir" value="Tanggal Lahir" />
                    <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" :value="old('tanggal_lahir')" />
                    <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-primary-button class="ms-3">
                    {{ __('Simpan Karyawan') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>

    {{-- MODAL LIHAT KARYAWAN --}}
    <x-modal name="lihat-karyawan-modal" focusable>
        <div class="p-6" x-data="{ data: null }" x-on:open-karyawan-view.window="data = $event.detail">
            <template x-if="data">
                <div>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Detail Karyawan</h2>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700 dark:text-gray-300">
                        <div><strong>Nama:</strong> <span x-text="data.nama"></span></div>
                        <div><strong>Kode:</strong> <span x-text="data.kode_karyawan"></span></div>
                        <div><strong>Jabatan:</strong> <span x-text="data.jabatan"></span></div>
                        <div><strong>Email:</strong> <span x-text="data.email"></span></div>
                        <div><strong>Telepon:</strong> <span x-text="data.telepon"></span></div>
                        <div><strong>Masuk:</strong> <span x-text="data.masuk_at || '-' "></span></div>
                        <div class="md:col-span-2"><strong>Alamat:</strong> <div x-text="data.alamat || '-'" class="mt-1"></div></div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <x-secondary-button x-on:click="$dispatch('close')">Tutup</x-secondary-button>
                    </div>
                </div>
            </template>
            <template x-if="!data">
                <div class="text-center text-gray-500">Memuat...</div>
            </template>
        </div>
    </x-modal>

    {{-- MODAL EDIT KARYAWAN --}}
    <x-modal name="edit-karyawan-modal" focusable>
        <form method="post" action="{{ route('absensi.update-karyawan') }}" class="p-6" x-data="{ data: null }" x-on:open-karyawan-edit.window="data = $event.detail; $nextTick(()=>{ if(data){ document.getElementById('edit_id').value = data.id; document.getElementById('edit_nama').value = data.nama; document.getElementById('edit_jabatan').value = data.jabatan; document.getElementById('edit_gaji_pokok').value = data.gaji_pokok; document.getElementById('edit_email').value = data.email; document.getElementById('edit_telepon').value = data.telepon; document.getElementById('edit_alamat').value = data.alamat; document.getElementById('edit_tempat_lahir').value = data.tempat_lahir; document.getElementById('edit_tanggal_lahir').value = data.tanggal_lahir; document.getElementById('edit_status').checked = data.status; } })">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_id" name="id" />

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Edit Karyawan</h2>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="edit_nama" value="Nama Lengkap" />
                    <x-text-input id="edit_nama" name="nama" type="text" class="mt-1 block w-full" required />
                </div>
                <div>
                    <x-input-label for="edit_jabatan" value="Jabatan" />
                    <select id="edit_jabatan" name="jabatan" class="mt-1 block w-full rounded-md">
                        @foreach(\App\Models\Karyawan::getJabatanOptions() as $jabatan)
                            <option value="{{ $jabatan }}">{{ $jabatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="edit_gaji_pokok" value="Gaji Pokok (per hari)" />
                    <x-text-input id="edit_gaji_pokok" name="gaji_pokok" type="number" class="mt-1 block w-full" required />
                </div>
                <div>
                    <x-input-label for="edit_email" value="Email" />
                    <x-text-input id="edit_email" name="email" type="email" class="mt-1 block w-full" required />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="edit_telepon" value="Telepon" />
                    <x-text-input id="edit_telepon" name="telepon" type="text" class="mt-1 block w-full" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="edit_alamat" value="Alamat" />
                    <textarea id="edit_alamat" name="alamat" rows="2" class="mt-1 block w-full"></textarea>
                </div>
                <div>
                    <x-input-label for="edit_tempat_lahir" value="Tempat Lahir" />
                    <x-text-input id="edit_tempat_lahir" name="tempat_lahir" type="text" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="edit_tanggal_lahir" value="Tanggal Lahir" />
                    <x-text-input id="edit_tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" />
                </div>
                <div class="md:col-span-2 flex items-center gap-3">
                    <input type="hidden" id="edit_status_hidden" name="status" value="0">
                    <input type="checkbox" id="edit_status" name="status" value="1" class="h-4 w-4" />
                    <label for="edit_status" class="text-sm text-gray-700 dark:text-gray-300">Aktif</label>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                <x-primary-button class="ms-3">Simpan Perubahan</x-primary-button>
            </div>
        </form>
    </x-modal>

</x-app-layout>