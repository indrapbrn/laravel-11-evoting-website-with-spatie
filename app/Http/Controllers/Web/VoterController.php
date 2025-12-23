<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Voter;
use App\Models\User;
use App\Http\Requests\VoterStoreRequest;
use App\Http\Requests\VoterUpdateRequest;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;

class VoterController extends Controller implements hasMiddleware
{   
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('voter-view'), only: ['index', 'show']),
            new Middleware(PermissionMiddleware::using('voter-create'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('voter-update'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('voter-delete'), only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $voters = voter::all();

        return view('pages.app.voter.index', compact('voters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.app.voter.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VoterStoreRequest $request)
    { 
        try {
            $user = User::create([
                'email' => $request->email,
                'password' => bcrypt($request->password)
            ]);

            // KEMUNGKINAN BESAR ERROR TERJADI DISINI ATAU BARIS BERIKUTNYA
            $user->assignRole('voter');

            $user->voter()->create([
                'name'=>$request->name
            ]);

            return redirect()->route('app.voter.index')->with('success', 'voter created successfully.');
        } catch (\Exception $e) {
            // HENTIKAN PROSES DAN TAMPILKAN PESAN ERROR
            dd($e->getMessage()); 
            
            // return back()->withErrors(['error' => 'Failed to create voter, ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $voter = voter::findorFail($id);


        return view('pages.app.voter.edit', compact('voter'));
    }

    /**
     * Update the specified resource in storage
     */
    public function update(VoterUpdateRequest $request, string $id)
    {
         try {
            $user = User::create([
                'email' => $request->email,
                'password' => bcrypt($request->password)
            ]);

            // KEMUNGKINAN BESAR ERROR TERJADI DISINI ATAU BARIS BERIKUTNYA
            $user->assignRole('voter');

            $user->voter()->create([
                'name'=>$request->name
            ]);

            return redirect()->route('app.voter.index')->with('success', 'voter updated successfully.');
        } catch (\Exception $e) {
            // HENTIKAN PROSES DAN TAMPILKAN PESAN ERROR
            dd($e->getMessage()); 
            
            // return back()->withErrors(['error' => 'Failed to create voter, ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

