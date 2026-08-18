<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateSkillRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SkillController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   $skills =Skill::paginate(10);
        return view('skills.index',compact('skills'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // go to create view
        return view('skills.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSkillRequest $request)
    {
        $validated = $request->validated();
        
        // Store image if provided
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('skills', 'public');
        }
        
        // Assign current user to skill
        $validated['user_id'] = auth()->id;

        // Create skill
        Skill::create($validated);

        return redirect()->route('skills.index')->with('success', 'Skill created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Skill $skill)
    {
        $findSkills = Skill::find($skill);
        return view('skills.show',compact('findSkills'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill)
    {
        return view('skills.edit',compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSkillRequest $request, Skill $skill)
    {
        // Authorize user
        $this->authorize('update', $skill);
        
        $validated = $request->validated();

        // Delete old image if new one is uploaded
        $image = $skill->image;
        if ($request->hasFile('image')) {
            if ($skill->image && Storage::exists($skill->image)) {
                Storage::delete($skill->image);
            }
            $image = $request->file('image')->store('skills', 'public');
        }

        $validated['image'] = $image;
        $skill->update($validated);
        
        return redirect()->route('skills.index')->with('success', 'Skill updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill)
    {
        // Authorize user
        $this->authorize('delete', $skill);
        
        // Delete image if it exists
        if ($skill->image && Storage::exists($skill->image)) {
            Storage::delete($skill->image);
        }
        
        // Delete skill
        $skill->delete();
        return redirect()->route('skills.index')->with('success', 'Skill deleted successfully!');
    }

}
