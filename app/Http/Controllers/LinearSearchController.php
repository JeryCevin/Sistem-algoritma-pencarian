<?php

namespace App\Http\Controllers;

use App\Models\linearSearch;
use Illuminate\Http\Request;

class LinearSearchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('LS');
    }

    public function linearSearch($arr, $x) {
        $n = count($arr);
        for ($i = 0; $i < $n; $i++) {
            if ($arr[$i] == $x) {
                return $i;
            }
        }
        return -1;
    }

    public function cari(Request $request){
        $arr = explode(',', $request->input("array"));
        $x = $request->input("cari");
        $result = $this->linearSearch($arr, $x);
        if ($result == -1) {
            return redirect()->route('home')->with('failed',"Data tidak ada");
        }
        $arrString = implode(', ', $arr); 
        return redirect()->route('home')->with('success', "Data berada di array index ke $result dari array [$arrString]");

        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(linearSearch $linearSearch)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(linearSearch $linearSearch)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, linearSearch $linearSearch)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(linearSearch $linearSearch)
    {
        //
    }
}
