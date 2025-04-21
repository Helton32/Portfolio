<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects.
     */
    public function index()
    {
        $projects = Project::latest()->get();
        return view('portfolio', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category' => 'nullable|string|max:50',
            'url' => 'nullable|url',
            'completion_date' => 'nullable|date',
            'technologies' => 'nullable|string',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/portfolio'), $imageName);
            $data['image_path'] = $imageName;
        }

        Project::create($data);

        return redirect()->route('portfolio')->with('success', 'Project created successfully');
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category' => 'nullable|string|max:50',
            'url' => 'nullable|url',
            'completion_date' => 'nullable|date',
            'technologies' => 'nullable|string',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            // Delete old image
            if ($project->image_path && file_exists(public_path('images/portfolio/' . $project->image_path))) {
                unlink(public_path('images/portfolio/' . $project->image_path));
            }

            // Upload new image
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/portfolio'), $imageName);
            $data['image_path'] = $imageName;
        }

        $project->update($data);

        return redirect()->route('portfolio')->with('success', 'Project updated successfully');
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project)
    {
        // Delete image if exists
        if ($project->image_path && file_exists(public_path('images/portfolio/' . $project->image_path))) {
            unlink(public_path('images/portfolio/' . $project->image_path));
        }

        $project->delete();

        return redirect()->route('portfolio')->with('success', 'Project deleted successfully');
    }
}
