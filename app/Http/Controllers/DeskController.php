<?php

namespace App\Http\Controllers;

use App\Models\Desk;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class DeskController extends Controller
{
   public function index(): Collection {
        return Desk::get();
   }

     public function store (Request $request): Desk {
        $requestData = $request->all(); 
        return Desk::create($requestData);
   }

    public function update (Request $request,$id): mixed {
        $desk = Desk::find($id);
        $requestData = $request->all(); 
        $desk->update($requestData);
        return $desk;
   }

   public function destroy (Request $request, $id): string {
     $desk = Desk::find($id);
     $desk->delete();
     return "Izbrisano.";//
}
}
