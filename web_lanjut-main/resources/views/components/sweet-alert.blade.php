@props(['id' => 'sweetAlert'])

<div
    x-data="sweetAlert"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @sweet-alert.window="showAlert($event.detail)"
    class="fixed inset-0 z-[100] overflow-y-auto"
    x-cloak
>
    <div class="flex min-h-screen items-center justify-center p-4">
        <!-- Backdrop -->
        <div
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/60 backdrop-blur-sm"
            @click="autoClose ? (show = false) : null"
        ></div>

        <!-- Modal -->
        <div
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative w-full max-w-sm transform overflow-hidden rounded-2xl text-left shadow-2xl transition-all"
            style="background: rgba(30, 41, 59, 0.95); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px);"
        >
            <!-- Gradient top border -->
            <div class="absolute top-0 left-0 right-0 h-1" :class="{
                'bg-gradient-to-r from-emerald-400 to-emerald-600': type === 'success',
                'bg-gradient-to-r from-rose-400 to-rose-600': type === 'error',
                'bg-gradient-to-r from-violet-400 to-violet-600': type === 'info',
                'bg-gradient-to-r from-amber-400 to-amber-600': type === 'warning'
            }"></div>

            <div class="p-6">
                <div class="flex items-start gap-4">
                    <!-- Icon -->
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center" :class="{
                        'bg-emerald-500/20': type === 'success',
                        'bg-rose-500/20': type === 'error',
                        'bg-violet-500/20': type === 'info',
                        'bg-amber-500/20': type === 'warning'
                    }">
                        <template x-if="type === 'success'">
                            <svg class="w-6 h-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </template>
                        <template x-if="type === 'error'">
                            <svg class="w-6 h-6 text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </template>
                        <template x-if="type === 'info'">
                            <svg class="w-6 h-6 text-violet-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                        </template>
                        <template x-if="type === 'warning'">
                            <svg class="w-6 h-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </template>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <h3 x-text="title" class="text-lg font-semibold text-white"></h3>
                        <p x-text="message" class="mt-1 text-sm text-slate-400"></p>
                    </div>

                    <!-- Close button for non-warning -->
                    <template x-if="type !== 'warning' && autoClose">
                        <button @click="show = false" class="flex-shrink-0 p-1 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </template>
                </div>

                <!-- Actions for warning type -->
                <template x-if="type === 'warning'">
                    <div class="mt-6 flex justify-end gap-3">
                        <button
                            @click="show = false"
                            type="button"
                            class="px-4 py-2 rounded-xl text-sm font-medium text-slate-300 bg-white/5 border border-white/10 hover:bg-white/10 transition-colors"
                        >
                            Batal
                        </button>
                        <button
                            @click="onConfirm ? onConfirm() : null; show = false;"
                            type="button"
                            class="px-4 py-2 rounded-xl text-sm font-medium text-white bg-gradient-to-r from-rose-500 to-rose-600 hover:from-rose-600 hover:to-rose-700 shadow-lg shadow-rose-500/25 transition-all"
                        >
                            Ya, Lanjutkan
                        </button>
                    </div>
                </template>
            </div>

            <!-- Progress bar -->
            <div
                x-show="autoClose && type !== 'warning'"
                class="absolute bottom-0 left-0 h-1 transition-all duration-100"
                :class="{
                    'bg-emerald-500': type === 'success',
                    'bg-rose-500': type === 'error',
                    'bg-violet-500': type === 'info',
                    'bg-amber-500': type === 'warning'
                }"
                :style="{ width: `${progress}%` }"
            ></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('sweetAlert', () => ({
        show: false,
        type: 'success',
        title: '',
        message: '',
        duration: 3000,
        progress: 100,
        autoClose: true,
        onConfirm: null,
        interval: null,
        
        showAlert(data) {
            // Clear any existing interval
            if (this.interval) {
                clearInterval(this.interval);
            }
            
            this.type = data.type || 'success';
            this.title = data.title || this.getDefaultTitle(this.type);
            this.message = data.message;
            this.duration = data.duration || 3000;
            this.autoClose = data.autoClose !== undefined ? data.autoClose : true;
            this.onConfirm = data.onConfirm || null;
            this.progress = 100;
            this.show = true;

            if (this.autoClose && this.type !== 'warning') {
                const startTime = Date.now();
                const duration = this.duration;
                
                this.interval = setInterval(() => {
                    const elapsed = Date.now() - startTime;
                    this.progress = Math.max(0, 100 - (elapsed / duration * 100));
                    
                    if (elapsed >= duration) {
                        clearInterval(this.interval);
                        this.show = false;
                    }
                }, 16);
            }
        },

        getDefaultTitle(type) {
            const titles = {
                success: 'Berhasil!',
                error: 'Oops!',
                info: 'Info',
                warning: 'Konfirmasi'
            };
            return titles[type] || 'Notifikasi';
        }
    }));
});
</script>