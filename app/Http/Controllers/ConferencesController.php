<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ConferencesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $conference = new Conference;

        return view('conferences.index', ['conferences' => $conference->all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('conferences.create');
    }

    /**
     * Store a newly created resource in storage.
     */
        public function store(Request $request): RedirectResponse
        {
            $request->validate([
                'title'=> 'required|min:5|max:100',
                'date'=> 'required|min:5|max:20',
                'location'=> 'required|min:5|max:100',
                'content'=> 'required|min:5|max:500',

            ]);
            $conference = new Conference;
            $conference->title = $request->input('title');
            $conference->date = $request->input('date');
            $conference->location = $request->input('location');
            $conference->content = $request->input('content');
            $conference->save();

            return redirect()->route('conferences.show', $conference);

        }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('conferences.show', ['conference' => Conference::findOrFail($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
