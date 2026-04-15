<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

use function PHPUnit\Framework\returnValue;

class LevelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tittle = "Data Level";
        $levels = Level::get();
        return view('level.index', compact('tittle', 'levels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tittle = "Create New Level";
        return view('level.create', compact('tittle'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
        ]);

        Level::create([
            'name' => $request->name,
        ]);

        Alert::success('Success', 'Level created successfully');
        return redirect()->route('level.index');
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
        $tittle = 'Edit Level';
        $level = Level::find($id); //select * from $levels where id='$id'
        return view('level.edit', compact('tittle', 'level'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name,' .$id,
        ]);

        $level = Level::find($id);
        $level->name = $request->name;
        $level->save();

        Alert::success('Success', 'Level updated successfully');
        return redirect()->route('level.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $level = Level::find($id); //select * from level where id= '$id'
        $level->delete();
        Alert::success('Success', 'Level deleted successfully');
        return redirect()->route('level.index');
    }
}
