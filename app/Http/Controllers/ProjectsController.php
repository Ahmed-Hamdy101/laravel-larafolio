<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectsController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   $projects = Project::all();
        return view('project.index',compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $skills = Skill::with('project')->get();
        return view('project.create',compact('skills'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $validated = $request->validated();
        
        // Store image if provided
        if($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }
        
        // Assign current user to project
        $validated['user_id'] = auth()->id;

        // Create new project
        Project::create($validated);
        
        return redirect()->route('project.index')->with('success-s', 'Project created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request,Project $projects)
    {
        $projectSingle =Project::find($request->id);
        return view('project.show',compact('projectSingle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request,Project $project)
    {
        $skills = Skill::with('project')->get();
        return view('project.edit',compact(['project','skills']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        // Authorize user
        $this->authorize('update', $project);
        
        $validated = $request->validated();
        
        // Handle image upload
        $imagepath = $project->image;
        if ($request->hasFile('image')) {
            if ($imagepath && Storage::exists($imagepath)) {
                Storage::delete($imagepath);
            }
            $imagepath = $request->file('image')->store('projects', 'public');
        }
        
        $validated['image'] = $imagepath;

        // Update project
        $project->update($validated);

        // Redirect to route > index
        return redirect()->route('project.index')->with('success-u', 'Project updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        // Authorize user
        $this->authorize('delete', $project);
        
        // Delete image if it exists
        if ($project->image && Storage::exists($project->image)) {
            Storage::delete($project->image);
        }
        
        // Delete project
        $project->delete();
        return redirect()->route('project.index')->with('danger-d', 'Project deleted successfully!');
    }
}
