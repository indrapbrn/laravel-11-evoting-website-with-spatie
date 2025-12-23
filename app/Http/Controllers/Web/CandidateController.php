<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CandidateStoreRequest;
use App\Http\Requests\CandidateUpdateRequest;
use App\Models\Candidate;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;

class CandidateController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('candidate-view'), only: ['index', 'show']),
            new Middleware(PermissionMiddleware::using('candidate-create'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('candidate-update'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('candidate-delete'), only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $candidates = candidate::all();

        return view('pages.app.candidate.index', compact('candidates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.app.candidate.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CandidateStoreRequest $request)
    {
        try {
            $candidate = candidate::create([
                'name' => $request->name,
                'image' => $request->file('image')->store('candidates', 'public'),
                'chairman' => $request->chairman,
                'vice_chairman' => $request->vice_chairman,
                'vision' => $request->vision,
                'mission' => $request->mission,
                'sort_order' => $request->sort_order,
            ]);

            return redirect()->route('app.candidate.index')->with('success', 'candidate created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create candidate, ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $candidate = candidate::find($id);

        return view('pages.app.candidate.show', compact('candidate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $candidate = Candidate::findorFail($id);


        return view('pages.app.candidate.edit', compact('candidate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CandidateUpdateRequest $request, string $id)
    {
        try {
            $candidate = candidate::findorFail($id);

            $candidate -> update([
                'name' => $request->name,
                'image' => $request->hasFile('image')
                ? $request->file('image')->store('candidates', 'public')
                : $candidate->image,
                'vice_chairman' => $request->vice_chairman,
                'vision' => $request->vision,
                'mission' => $request->mission,
                'sort_order' => $request->sort_order,
            ]);

            return redirect()->route('app.candidate.index')->with('success', 'candidate updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update candidate, ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {     
        try {
            $candidate = candidate::findorFail($id);

            $candidate -> delete();

            Candidate::where('sort_order', '>', $candidate->sort_order)->decrement('sort_order');

            return redirect()->route('app.candidate.index')->with('success', 'candidate updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update candidate, ' . $e->getMessage()]);
        }
    }
}
