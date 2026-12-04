@extends('layouts.front')
@section('content')

    <!--====== Calendar Breadcrumb Part ======-->
    @include('partials.page-hero', [
        'title'       => 'Book an Appointment',
        'subtitle'    => 'Pick a day and a time that suits you. Choose a slot below and your booking is confirmed straight away.',
        'image'       => 'assets/abreco/images/newonce/contactheader.jpg',
        'breadcrumbs' => [['label' => 'Book an Appointment']],
    ])

    <!--====== CALENDAR PART START ======-->
    {{-- Everest Caravans — Booking calendar (GoHighLevel widget)
         Layout lives in css/calendar.css. Fonts are the site pair
         (Space Grotesk + Poppins), already loaded by the hero above. --}}
    @php $calCss = 'css/calendar.css'; @endphp
    @if (file_exists(public_path($calCss)))
        <link rel="stylesheet" href="{{ asset($calCss) }}?v={{ filemtime(public_path($calCss)) }}">
    @else
        <!-- EVEREST: public/{{ $calCss }} not found -->
    @endif

    @php
        // ===================== EDIT HERE =====================
        $cal = [
            'eyebrow' => 'Book a time',
            'title'   => 'Choose a time that works for you tex000t',
            'text'    => 'Our team will confirm your appointment by email as soon as you book. If you cannot find a slot that suits, give us a call and we will make one work.',

            // GoHighLevel booking widget. The id must match the calendar in GHL.
            'widget'  => 'RhyL2afBMjTgJpcMKr4y',
        ];
        // =====================================================
    @endphp

    <section class="ev-cal" aria-labelledby="evCalTitle">
        {{-- Contour marks behind the content, same motif as the home page --}}
        <span class="ev-cal__topo ev-cal__topo--top" aria-hidden="true"></span>
        <span class="ev-cal__topo ev-cal__topo--bottom" aria-hidden="true"></span>

        <div class="ev-cal__inner">

            <header class="ev-cal__head">
                <p class="ev-cal__eyebrow">{{ $cal['eyebrow'] }}</p>
                <h2 class="ev-cal__title" id="evCalTitle">{{ $cal['title'] }}</h2>
                <p class="ev-cal__text">{{ $cal['text'] }}</p>
            </header>

            <div class="ev-cal__card">
                {{--
                    GoHighLevel / LeadConnector booking calendar.

                    form_embed.js (loaded in js_after, below) does a resize
                    handshake with this frame at page load and sets its real
                    height, so the height in calendar.css is only a starting
                    point for before the script answers.

                    DO NOT add loading="lazy" here. The same embed on the
                    Warrior landing page renders zero controls and stays stuck
                    at its start height when lazy-loaded, because the resize
                    handshake runs at page load and a frame that has not
                    loaded yet never answers it.

                    allow="payment" is kept from the supplied snippet — GHL
                    needs it for calendars that take a deposit at booking.
                --}}
                <iframe
                    src="https://ghllinks.sharktech.com.au/widget/booking/{{ $cal['widget'] }}"
                    id="{{ $cal['widget'] }}_1796360698495"
                    class="ev-cal__embed"
                    allow="payment"
                    title="Book an appointment with Everest Caravans"
                    scrolling="no"></iframe>
            </div>

        </div>
    </section>
    <!--====== CALENDAR PART END ======-->

@endsection

@section('js_after')
    {{-- Resizes the booking iframe to the calendar's real height. Must load
         on the page, not lazily — see the note on the iframe above. --}}
    <script src="https://ghllinks.sharktech.com.au/js/form_embed.js" type="text/javascript"></script>
@endsection
