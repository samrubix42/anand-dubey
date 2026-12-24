<?php

use App\Support\Profile;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view()->layoutData(['seo' => new Seo(
            title: 'About Anand Dubey — From Navodaya to the World | Laundry Industry Leader',
            description: 'Anand Dubey’s story: from Jawahar Navodaya Vidyalaya in rural Uttar Pradesh to Country Head – India & South Asia at JENSEN Group. Laundry industry leader since 2014, speaker and mentor.',
            canonical: route('about'),
            pageType: 'ProfilePage',
            image: Profile::PORTRAIT,
            imageAlt: 'Portrait of Anand Dubey',
            type: 'profile',
            breadcrumbs: [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'About', 'url' => route('about')],
            ],
        )]);
    }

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
            'facts' => [
                'Current role' => 'Country Head – India & South Asia, JENSEN Group',
                'Laundry industry' => 'Since 2014',
                'Countries explored' => '33',
                'Hometown' => 'Purebadal, Bhadohi (Uttar Pradesh)',
            ],
            'brands' => Profile::brands(),
            'quote' => ['text' => 'भ्रमण से भ्रम दूर होता है।', 'translation' => 'Travel removes misconceptions.'],

            'chapters' => [
                ['id' => 'roots', 'title' => 'Rooted in Navodaya', 'body' => 'My story began in rural Uttar Pradesh. Studying at Jawahar Navodaya Vidyalaya, Gyanpur, Bhadohi, taught me independence, discipline and the power of education — and gave me the confidence to imagine a world beyond my surroundings.'],
                ['id' => 'laundry', 'title' => 'An unconventional industry', 'body' => 'In 2014 I joined Alliance Laundry Systems as its first employee in India. Where others saw a household chore, I saw an industry with enormous entrepreneurial potential — and watched it grow into laundromats, franchises and modern industrial operations.'],
                ['id' => 'industrial', 'title' => 'Industrial leadership', 'body' => 'In June 2025 I joined JENSEN Group as Country Head – India & South Asia, connecting global industrial laundry technology with the needs of the Indian market.'],
                ['id' => 'world', 'title' => 'The world as my classroom', 'body' => 'Travelling across 33 countries has shown me different cultures, industries and ways of doing business. Every conversation has challenged an assumption.'],
                ['id' => 'student', 'title' => 'A student again', 'body' => 'Learning has no retirement age. In my forties I returned to formal education through the CXO Global Leadership programme at IIM Udaipur, and later spoke at IIM Sambalpur.'],
                ['id' => 'navudyam', 'title' => 'Giving back through NAVUDYAM', 'body' => 'Through NAVUDYAM — Learn. Connect. Grow. — I aim to connect professionals, educators and entrepreneurs with young people from small towns and rural India.'],
            ],

            'expertise' => [
                ['title' => 'Laundry', 'body' => 'Retail, commercial, industrial and sustainable laundry — and the future of the Indian laundry ecosystem.'],
                ['title' => 'Traditional industries', 'body' => 'Fresh thinking for the everyday businesses that serve millions — and the opportunities hidden inside them.'],
                ['title' => 'Leadership & mentoring', 'body' => 'Entrepreneurship, lifelong learning and helping young minds look beyond conventional careers.'],
            ],

            'questions' => [
                ['question' => 'Who is Anand Dubey?', 'answer' => Profile::SUMMARY.' He grew up in Purebadal, Bhadohi, and studied at Jawahar Navodaya Vidyalaya, Gyanpur.'],
                ['question' => 'What does Anand Dubey do at JENSEN Group?', 'answer' => 'Since June 2025 he has been Country Head – India & South Asia at JENSEN Group, leading its industrial laundry business for hospitality, healthcare and institutional customers.'],
                ['question' => 'What does Anand Dubey speak about?', 'answer' => 'Opportunities in traditional industries, the transformation of India’s laundry sector, careers beyond conventional choices, leadership and lifelong learning. His flagship keynote is “The Next Big Idea May Be Hiding in Plain Sight”.'],
                ['question' => 'How can I invite Anand Dubey to speak?', 'answer' => 'Send an invitation through the contact page with your event, audience and preferred date.'],
            ],
        ];
    }
};
