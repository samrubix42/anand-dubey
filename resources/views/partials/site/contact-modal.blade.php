{{-- ───────────── Contact popup (Livewire form) ───────────── --}}
<div
    x-data="{ show: false }"
    x-on:open-contact.window="show = true"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-[60] flex items-end justify-center sm:items-center sm:p-6"
    role="dialog"
    aria-modal="true"
    aria-labelledby="contact-dialog-title"
>
    <div x-show="show" x-transition.opacity.duration.300ms @click="show = false" class="absolute inset-0 bg-secondary/60 backdrop-blur-sm"></div>

    <div
        x-data="{ atTop: true }"
        x-init="$watch('show', value => { if (value) { $nextTick(() => { $refs.modalBody.scrollTop = 0; atTop = true; }); } })"
        x-show="show"
        x-trap.noscroll="show"
        x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="opacity-0 translate-y-6 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="transition duration-200 ease-in"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-6 sm:scale-95"
        class="relative flex max-h-[90svh] w-full max-w-2xl flex-col overflow-hidden rounded-t-2xl border border-border bg-surface text-on-surface shadow-2xl sm:rounded-2xl"
    >
        <div
            :class="atTop ? 'border-transparent' : 'border-border shadow-[0_4px_16px_-8px_rgba(28,25,23,0.08)]'"
            class="flex shrink-0 items-start justify-between gap-6 border-b bg-surface px-6 pt-6 pb-4 transition-[border-color,box-shadow] duration-200 md:px-10 md:pt-8 md:pb-5"
        >
            <div>
                <span class="label-sm text-primary">Get in touch</span>
                <h2 id="contact-dialog-title" class="mt-2 font-display text-4xl uppercase leading-none md:text-5xl">Let’s start a conversation<span class="text-primary">.</span></h2>
            </div>
            <button type="button" @click="show = false" class="flex size-10 shrink-0 items-center justify-center rounded-full border border-border transition-colors hover:border-secondary" aria-label="Close">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
        </div>

        <div
            x-ref="modalBody"
            @scroll="atTop = $el.scrollTop <= 4"
            class="modal-scroll min-h-0 flex-1 overflow-y-auto overscroll-contain scroll-smooth"
        >
            <livewire:contact-form />
        </div>
    </div>
</div>
