<div x-data="{ toasts: $store.ui.toasts }" class="fixed inset-0 pointer-events-none z-50">
    <div class="max-w-xs mx-auto mt-6 space-y-2">
        <template x-for="t in $store.ui.toasts" :key="t.id">
            <div x-text="t.message" x-bind:class="{'bg-green-500': t.type=='success', 'bg-indigo-600': t.type=='info', 'bg-red-500': t.type=='error'}" class="pointer-events-auto px-4 py-2 rounded-md text-white shadow-lg glass-strong mx-4"></div>
        </template>
    </div>
</div>
