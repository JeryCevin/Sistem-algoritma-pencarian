<?php

namespace App\Http\Controllers;

use App\Models\BineriSearch;
use Illuminate\Http\Request;

class BineriSearchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('LS');
    }

    /**
     * Binary Search function
     */
    public static function binarySearch($arr, $x) {
        $left = 0;
        $right = count($arr) - 1;

        while ($left <= $right) {
           // $mid = floor(($left + $right) / 2);
            $mid = ceil(($left + $right) / 2);

            // Jika elemen ditemukan di tengah
            if ($arr[$mid] == $x) {
                return $mid;
            }

            // Jika elemen lebih besar dari nilai tengah, maka cari di sebelah kanan
            if ($arr[$mid] < $x) {
                $left = $mid + 1;
            } else {
                // Jika elemen lebih kecil dari nilai tengah, maka cari di sebelah kiri
                $right = $mid - 1;
            }
        }

        // Jika elemen tidak ditemukan
        return -1;
    }

    /**
     * Search function using binary search
     */
    public function search(Request $request)
    {
        // Validasi input
        $request->validate([
            'arrayy' => 'required|string',
            'search' => 'required|integer'
        ]);

        $arr = array_map('intval', explode(',', $request->input("arrayy")));
        $x = (int) $request->input("search");

        $result = self::binarySearch($arr, $x);

        if ($result == -1) {
            return redirect()->route('home')->with('failed', "Data tidak ada");
        }

        $arrString = implode(', ', $arr);
        return redirect()->route('home')->with('success', "Data berada di array index ke $result dari array [$arrString]");
    }

    // Methods for creating, storing, showing, editing, updating, and destroying resources...
    public function create()
    {
    }

    public function store(Request $request)
    {
        //
    }

    public function show(BineriSearch $binarySearch)
    {
        //
    }

    public function edit(BineriSearch $binarySearch)
    {
        //
    }

    public function update(Request $request, BineriSearch $binarySearch)
    {
        //
    }

    public function destroy(BineriSearch $binarySearch)
    {
        //
    }
}
