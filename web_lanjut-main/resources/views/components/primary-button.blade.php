<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[color:var(--accent-600)] hover:bg-[color:var(--accent-400)] text-white rounded-full font-semibold text-sm tracking-wide shadow-md transition transform active:scale-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[color:var(--accent-600)]']) }}>
    <span class="mr-2 flex items-center">
        <svg class="w-4 h-4 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"></path></svg>
    </span>
    {{ $slot }}
</button>
