<?php

use App\Support\Profile;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('About Anand Dubey — Country Head, JENSEN Group India & South Asia')] class extends Component
{
    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'pageUrl' => route('about'),
            'homeUrl' => route('home'),
            'navigation' => Profile::navigation(),
            'footerLinks' => Profile::footerLinks(),
            'facts' => Profile::facts(),
            'brands' => Profile::brands(),
            'contactLinks' => [
                'LinkedIn' => Profile::LINKEDIN,
                'JENSEN Group' => 'https://www.jensen-group.com',
            ],
        ];
    }
};
