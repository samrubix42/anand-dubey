<div>
    @if ($sent)
        <div
            x-data="{ shown: false }"
            x-init="requestAnimationFrame(() => shown = true)"
            :class="shown ? 'opacity-100 scale-100' : 'opacity-0 scale-95'"
            class="rounded-lg bg-surface p-8 text-on-surface transition duration-500 ease-out md:p-10"
        >
            <span class="label-sm text-primary">Message received</span>
            <p class="mt-4 font-serif text-3xl leading-tight md:text-headline-md">Thank you — Anand’s team will be in touch shortly.</p>
            <button type="button" wire:click="startOver" class="rs-btn mt-8">Send another message</button>
        </div>
    @else
        <form wire:submit="send" class="bg-surface px-6 pt-2 pb-6 text-on-surface md:px-10 md:pt-3 md:pb-8" novalidate>
            <div class="grid gap-5 md:grid-cols-2">
                <label class="block">
                    <span class="label-sm text-on-surface/70">Name</span>
                    <input type="text" wire:model.blur="name" class="input mt-2" autocomplete="name">
                    @error('name') <span class="mt-1 block text-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block">
                    <span class="label-sm text-on-surface/70">Email</span>
                    <input type="email" wire:model.blur="email" class="input mt-2" autocomplete="email">
                    @error('email') <span class="mt-1 block text-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="block md:col-span-2">
                    <span class="label-sm text-on-surface/70">Organisation <span class="normal-case tracking-normal">(optional)</span></span>
                    <input type="text" wire:model.blur="organisation" class="input mt-2" autocomplete="organization">
                    @error('organisation') <span class="mt-1 block text-sm text-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <fieldset class="mt-6">
                <legend class="label-sm text-on-surface/70">Topic</legend>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach (['speaking' => 'Speaking invitation', 'media' => 'Media & podcasts', 'industry' => 'Laundry industry', 'collaboration' => 'Collaboration & NAVUDYAM', 'other' => 'Other'] as $value => $label)
                        <label wire:key="topic-{{ $value }}" class="cursor-pointer">
                            <input type="radio" wire:model.live="topic" value="{{ $value }}" class="peer sr-only">
                            <span class="chip border border-transparent transition-colors peer-checked:bg-secondary peer-checked:text-tertiary peer-focus-visible:border-primary hover:border-secondary">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('topic') <span class="mt-1 block text-sm text-error">{{ $message }}</span> @enderror
            </fieldset>

            <label class="mt-6 block">
                <span class="label-sm text-on-surface/70">Message</span>
                <textarea wire:model.blur="message" rows="4" class="input mt-2 resize-y"></textarea>
                @error('message') <span class="mt-1 block text-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <button type="submit" class="rs-btn disabled:opacity-50" wire:loading.attr="disabled" wire:target="send">
                    <span wire:loading.remove wire:target="send">Send message</span>
                    <span wire:loading wire:target="send">Sending…</span>
                    <span aria-hidden="true">➜</span>
                </button>

            </div>
        </form>
    @endif
</div>