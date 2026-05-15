<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Armycorp;

class ArmycorpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        return Armycorp::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
     {
        //
        $request-> validate([
            'denominacion'=>'required|min:3'
        ]);
        $armycorp=Armycorp::create($request->all());
        return response()->json($armycorp,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Armycorp $armycorp)
    {
        //

        return $armycorp;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Armycorp $armycorp)
    {
        //

         $request->validate([
            'denominacion' => 'required|min:3'
        ]);

        $armycorp->update($request->all());

        return response()->json($armycorp);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Armycorp $armycorp)
    {
        //
        $armycorp-> delete();

        return response()->json([
            'message'=>'Armycorp Eliminada'
        ]);


    }
}

