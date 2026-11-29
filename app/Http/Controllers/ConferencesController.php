<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoreConferenceRequest;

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
        public function store(StoreConferenceRequest $request, Conference $conference): RedirectResponse
        {
            $validated=$request->validated();
            
            $conference = new Conference;
            $conference->title = $validated['title'];
            $conference->date = $validated['date'];
            $conference->location = $validated['location'];
            $conference->content = $validated['content'];
            $conference->save();
            
            return redirect()
                ->route('conferences.index')
                ->with('status', 'Conference created successfully!');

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
        return view('conferences.edit', ['conference' => Conference::findOrFail($id)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreConferenceRequest $request, Conference $conference): RedirectResponse
    {

        $validated = $request->validated();

        $conference->update($validated);

        return redirect()->route('conferences.index')
                     ->with('success', 'Conference updated!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) : RedirectResponse
    {
        $conference = Conference::findOrFail($id);
        $conference->delete();

        return redirect()->route('conferences.index')->with('success','Conference deleted!');


    }
}
