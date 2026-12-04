<?php

namespace App\Http\Controllers;

class CalendarController extends Controller
{
    /**
     * Booking calendar page.
     *
     * The calendar itself is a GoHighLevel / LeadConnector booking widget
     * embedded in the view, so nothing is posted to this application and
     * there is no store() counterpart. Bookings land in GoHighLevel.
     */
    public function show()
    {
        return view('calendar');
    }
}
