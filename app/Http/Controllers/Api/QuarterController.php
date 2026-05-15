<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quarter;

class QuarterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        return Quarter::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
     {
        //
        $request-> validate([
            'nombre'=>'required|min:3',
            'ubicacion'=>'required'
        ]);
        $quarter=Quarter::create($request->all());
        return response()->json($quarter,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Quarter $quarter)
    {
        //

        return $quarter;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quarter $quarter)
    {
        //

         $request->validate([
            'nombre' => 'required|min:3'
        ]);

        $quarter->update($request->all());

        return response()->json($quarter);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quarter $quarter)
    {
        //
        $quarter-> delete();

        return response()->json([
            'message'=>'Quarter Eliminada'
        ]);


    }
}