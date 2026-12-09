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
