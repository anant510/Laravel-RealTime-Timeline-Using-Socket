<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
 use App\Models\Event;

class TimelineController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Check if a user is currently logged in.
        if (!auth()->user()) {
            // If not logged in, redirect to the login page.
            // You can customize the redirect path as needed.
            return redirect()->route('login')->with('error', 'You must be logged in to view the timeline.');
        }

        // Assign the authenticated user to the $user variable.
        $user = auth()->user();

        // Load all events for the user grouped by day
        $events = Event::where('user_id', $user->id)
            ->orderBy('time')
            ->get()
            ->groupBy('day_of_week');

        $days = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

        // Return the view with the necessary data.
        return view('timeline', compact('events', 'days'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
