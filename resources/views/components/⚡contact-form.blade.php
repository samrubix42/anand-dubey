<?php

use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    #[Validate('required|string|max:120')]
    public string $name = '';

    #[Validate('required|email|max:190')]
    public string $email = '';

    #[Validate('nullable|string|max:160')]
    public string $organisation = '';

    #[Validate('required|in:hospitality,healthcare,institutional,retail,other')]
    public string $topic = 'hospitality';

    #[Validate('required|string|min:10|max:2000')]
    public string $message = '';

    public bool $sent = false;

    public function send(): void
    {
        $enquiry = $this->validate();

        Log::info('Website enquiry received', $enquiry);

        $this->reset('name', 'email', 'organisation', 'message');
        $this->topic = 'hospitality';
        $this->sent = true;
    }

    public function startOver(): void
    {
        $this->sent = false;
    }
};
?>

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
            <button type="button" wire:click="startOver" class="btn-primary mt-8">Send another message</button>
        </div>
    @else
        <form wire:submit="send" class="rounded-lg bg-surface p-6 text-on-surface md:p-10" novalidate>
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
                    @foreach (['hospitality' => 'Hospitality', 'healthcare' => 'Healthcare', 'institutional' => 'Institutional', 'retail' => 'Retail laundry', 'other' => 'Other'] as $value => $label)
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
                <textarea wire:model.blur="message" rows="5" class="input mt-2 resize-y"></textarea>
                @error('message') <span class="mt-1 block text-sm text-error">{{ $message }}</span> @enderror
            </label>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <button type="submit" class="btn-primary" wire:loading.attr="disabled" wire:target="send">
                    <span wire:loading.remove wire:target="send">Send message</span>
                    <span wire:loading wire:target="send">Sending…</span>
                    <span aria-hidden="true">→</span>
                </button>

            </div>
        </form>
    @endif
</div>
