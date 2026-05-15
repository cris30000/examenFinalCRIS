<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Soldier;

class SoldierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        return Soldier::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
     {
        //
        $request-> validate([
            'nombre'=>'required|min:3',
            'apellido'=>'required',
            'grado'=>'required'

        ]);
        $soldier=Soldier::create($request->all());
        return response()->json($soldier,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Soldier $soldier)
    {
        //

        return $soldier;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Soldier $soldier)
    {
        //

         $request->validate([
            'nombre' => 'required|min:3',
            'apellido'=>'required',
            'grado'=>'required'
        ]);

        $soldier->update($request->all());

        return response()->json($soldier);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Soldier $soldier)
    {
        //
        $soldier-> delete();

        return response()->json([
            'message'=>'Soldado  Eliminado'
        ]);


    }
}