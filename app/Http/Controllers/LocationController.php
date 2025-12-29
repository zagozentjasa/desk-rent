<?php

namespace App\Http\Controllers;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller {
    public function index() { return Location::all(); }
    public function offices(Location $location) { return $location->offices()->get(); }
    
}