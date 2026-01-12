<x-app-layout>
    <div class="space-y-8 mt-20">
        <!-- Header -->
        <div class="max-w-4xl mx-auto mb-12">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-violet-500 to-cyan-500 flex items-center justify-center">
                    <i data-lucide="info" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Tentang Kami</h1>
                    <p class="text-slate-400 text-sm">Mengenal lebih dekat {{ config('app.name', 'Store') }}</p>
                </div>
            </div>
        </div>

        <!-- Card 1: Mengenal Lebih Dekat -->
        <div class="max-w-4xl mx-auto glass-panel rounded-2xl p-8 border border-white/10 mb-8">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-violet-500/20 border border-violet-500/50 mb-6">
                <i data-lucide="sparkles" class="w-4 h-4 text-violet-400"></i>
                <span class="text-sm font-semibold text-violet-400">Sejak 2025</span>
            </div>

            <h2 class="text-4xl font-bold text-white mb-4">
                Mengenal Lebih Dekat <span class="bg-gradient-to-r from-violet-500 to-cyan-500 bg-clip-text text-transparent">{{ config('app.name', 'Store') }}</span>
            </h2>

            <h3 class="text-xl text-slate-300 font-semibold mb-6">Menghubungkan Keinginan, Menghadirkan Kualitas.</h3>

            <p class="text-slate-300 leading-relaxed">
                Di era digital yang bergerak cepat, belanja bukan lagi sekadar transaksi antara penjual dan pembeli. Bagi kami di {{ config('app.name', 'Store') }}, setiap pesanan yang Anda buat adalah sebuah amanah yang kami jaga dengan penuh integritas.
            </p>
        </div>

        <!-- Card 2: Perjalanan Kami -->
        <div class="max-w-4xl mx-auto glass-panel rounded-2xl p-8 border border-white/10 mb-8">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-lg bg-amber-500/20 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="package" class="w-6 h-6 text-amber-400"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white mb-4">Perjalanan Kami</h2>
                    <p class="text-slate-300 leading-relaxed mb-3">
                        Didirikan pada tahun 2025, {{ config('app.name', 'Store') }} bermula dari sebuah ide sederhana: <span class="italic">Bagaimana cara memberikan akses produk berkualitas kepada semua orang tanpa hambatan geografis dan harga yang melambung tinggi?</span>
                    </p>
                    <p class="text-slate-300 leading-relaxed">
                        Berawal dari tim kecil yang memiliki gairah di bidang Home & Living atau lebih spesifiknya lagi masuk ke kategori Bedding & Linen, kami kini tumbuh menjadi salah satu destinasi belanja pilihan bagi ribuan pelanggan di seluruh Indonesia.
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Why Choose Us Card -->
        <div class="max-w-4xl mx-auto glass-panel rounded-2xl p-8 border border-white/10 mb-8">
            <!-- Title with Icon -->
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-lg bg-violet-500/20 flex items-center justify-center">
                    <i data-lucide="help-circle" class="w-5 h-5 text-violet-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-white">Mengapa Memilih Kami?</h2>
            </div>

            <!-- Description -->
            <p class="text-slate-300 leading-relaxed mb-8">
                Kami memahami bahwa di luar sana ada ribuan pilihan. Namun, {{ config('app.name', 'Store') }} berdiri di atas tiga pilar utama yang menjadi jati diri kami:
            </p>

            <!-- Three Pillars Grid -->
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Pilar 1: Kurasi Tanpa Kompromi -->
                <div class="glass-panel rounded-xl p-6 border border-white/10 hover:border-violet-500/50 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-violet-500/20 flex items-center justify-center mb-4">
                        <i data-lucide="shield" class="w-6 h-6 text-violet-400"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-3">Kurasi Tanpa Kompromi</h3>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        Kami tidak sekadar menjual barang. Setiap produk yang masuk ke katalog kami telah melalui proses seleksi ketat untuk memastikan standar kualitas, ketahanan, dan kegunaannya benar-benar terjamin.
                    </p>
                </div>

                <!-- Pilar 2: Keamanan & Kenyamanan -->
                <div class="glass-panel rounded-xl p-6 border border-white/10 hover:border-cyan-500/50 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-cyan-500/20 flex items-center justify-center mb-4">
                        <i data-lucide="lock" class="w-6 h-6 text-cyan-400"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-3">Keamanan & Kenyamanan</h3>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        Kami menginvestasikan teknologi terbaik untuk memastikan data pribadi dan transaksi Anda terlindungi dengan enkripsi tingkat tinggi. Belanja di sini berarti belanja tanpa rasa khawatir.
                    </p>
                </div>

                <!-- Pilar 3: Layanan Sepenuh Hati -->
                <div class="glass-panel rounded-xl p-6 border border-white/10 hover:border-rose-500/50 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-rose-500/20 flex items-center justify-center mb-4">
                        <i data-lucide="heart" class="w-6 h-6 text-rose-400"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-3">Layanan Sepenuh Hati</h3>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        Tim Customer Experience kami bukan sekadar bot. Kami adalah manusia yang siap mendengarkan kendala Anda, memberikan solusi, dan memastikan pengalaman belanja Anda berakhir dengan senyuman.
                    </p>
                </div>
            </div>
        </div>

        <!-- Visi & Misi Section -->
        <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-6 mb-8">
            <!-- Visi Kami -->
            <div class="glass-panel rounded-2xl p-8 border border-white/10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-lg bg-cyan-500/20 flex items-center justify-center">
                        <i data-lucide="eye" class="w-6 h-6 text-cyan-400"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Visi Kami</h2>
                </div>
                <p class="text-slate-300 leading-relaxed">
                    Menjadi platform perdagangan paling tepercaya yang menginspirasi gaya hidup modern melalui produk-produk inovatif berkualitas tinggi.
                </p>
            </div>

            <!-- Misi Kami -->
            <div class="glass-panel rounded-2xl p-8 border border-white/10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-lg bg-violet-500/20 flex items-center justify-center">
                        <i data-lucide="target" class="w-6 h-6 text-violet-400"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Misi Kami</h2>
                </div>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5"></i>
                        <p class="text-slate-300 text-sm">Memberdayakan produsen lokal dan global untuk menjangkau pasar yang lebih luas.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5"></i>
                        <p class="text-slate-300 text-sm">Menyediakan ekosistem belanja yang transparan, mudah digunakan, dan adaptif terhadap perkembangan teknologi.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5"></i>
                        <p class="text-slate-300 text-sm">Memberikan nilai tambah bagi pelanggan melalui edukasi produk dan harga yang kompetitif.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Terima Kasih Section -->
        <div class="max-w-4xl mx-auto glass-panel rounded-2xl p-12 border border-white/10 text-center">
            <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-rose-500/20 flex items-center justify-center">
                <i data-lucide="heart" class="w-8 h-8 text-rose-400"></i>
            </div>
            <p class="text-slate-300 text-lg leading-relaxed">
                Terima kasih telah menjadi bagian dari perjalanan kami. Kepercayaan Anda adalah bahan bakar bagi kami untuk terus memberikan yang terbaik.
            </p>
        </div>
    </div>
</x-app-layout>


