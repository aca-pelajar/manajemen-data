<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa; // Assuming you have a Siswa model

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Siswa::all(); // Fetch all siswa records
        return view('siswa.index', compact('data')); // Return to a view with the data
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswa.create'); // Return to a form view for creating a new siswa
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Siswa::create($request->all()); // Create a new siswa record with the request data
        return redirect()->route('siswa.index')->with('success', 'Siswa created successfully.'); // Redirect to index with success message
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
        $siswa = Siswa::find($id); // Find the siswa by ID
        return view('siswa.edit', compact('siswa')); // Return to a form view for editing the siswa
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::find($id); // Find the siswa by ID
        $siswa->update($request->all()); // Update the siswa with the request data
        return redirect()->route('siswa.index')->with('success', 'Siswa updated successfully.'); // Redirect to index with success message
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::find($id); // Find the siswa by ID
        return redirect()->route('siswa.index')->with('success', 'Siswa deleted successfully.'); // Redirect to index with success message
    }
}
