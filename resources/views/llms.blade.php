# Anand Dubey

> {!! \App\Support\Profile::summary() !!} {!! \App\Support\Profile::TAGLINE !!}

Anand Dubey grew up in a farming family in Purebadal, Bhadohi (Uttar Pradesh) and studied at Jawahar Navodaya Vidyalaya, Gyanpur. In 2014 he joined Alliance Laundry Systems as its first employee in India and helped build India's organised retail and commercial laundry sector, from early self-service laundromats to franchise brands such as UClean. In June 2025 he became Country Head – India & South Asia at JENSEN Group, focused on industrial laundry. He has travelled to 33 countries, returned to formal education through the CXO Global Leadership programme at IIM Udaipur, and speaks at business schools and industry conferences. Through NAVUDYAM he aims to mentor young people from small towns and rural India.

## Key facts

@foreach ($facts as $label => $value)
- {!! $label !!}: {!! $value !!}
@endforeach

## Pages

- [Home]({{ route('home') }}): Overview of Anand Dubey's work, expertise, press and gallery.
- [About Anand Dubey]({{ route('about') }}): Full biography — from Navodaya to the world, career chapters and frequently asked questions.
- [Press]({{ route('press') }}): Magazine cover stories, interviews and profiles of Anand Dubey.
- [Gallery]({{ route('gallery') }}): Photos from industry events, IIM Udaipur and laundry equipment factory visits.
- [Certificates & awards]({{ route('certificates') }}): Awards, speaker recognitions and training certificates with dates and issuers.
- [Contact]({{ route('contact') }}): Speaking invitations, media enquiries, industry discussions and collaborations.

## Signature speaking topics

@foreach ($topics as $topic)
- {!! $topic['title'] !!}: {!! $topic['summary'] !!} (Audience: {!! $topic['audience'] !!})
@endforeach

## Awards and recognitions

@foreach ($certificates as $certificate)
- {!! $certificate['title'] !!} — {!! $certificate['issuer'] !!}, {!! $certificate['dateLabel'] !!}, {!! $certificate['location'] !!}
@endforeach

## Press coverage

@foreach ($media as $item)
- [{!! $item['outlet'] !!}: {!! $item['title'] !!}]({{ $item['url'] }}) ({!! $item['date'] !!})
@endforeach

## Profiles

- [LinkedIn]({{ \App\Support\Profile::LINKEDIN }})
