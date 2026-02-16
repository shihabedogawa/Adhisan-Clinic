<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WilayahController extends Controller
{
    public function cities($province_id)
    {
        return DB::table('regencies')
            ->where('province_id', $province_id)
            ->orderBy('name')
            ->get();
    }

    public function districts($city_id)
    {
        return DB::table('districts')
            ->where('city_id', $city_id)
            ->orderBy('name')
            ->get();
    }

    public function villages($district_id)
    {
        return DB::table('villages')
            ->where('district_id', $district_id)
            ->orderBy('name')
            ->get();
    }
}
