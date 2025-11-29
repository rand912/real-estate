<?php

namespace App\Http\Controllers;
use App\Models\TypeRealEstatesa;
use App\Http\Requests\StoreTypeRequest;
use App\Http\Requests\UpdateTypeRequest;

use Illuminate\Http\Request;

class TypeRealEstatesaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $type = TypeRealEstatesa::get();
        return view('manager.type', compact('type'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTypeRequest $request)
    {
        $type = new TypeRealEstatesa($request->validated());
        if($type->save()) {
            return redirect()->back()->with(['m-color' => 'success', 'message' => 'type saved successfully', 'm-dir' => 'ltr']);
        } else {
            return redirect()->back()->with(['m-color' => 'danger', 'message' => 'failed to save type', 'm-dir' => 'ltr']);
        }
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(UpdateTypeRequest $request, TypeRealEstatesa $type)
    {
        if($type->update($request->validated())){
            return redirect()->back()->with(['m-color' => 'success', 'message' => 'type updated successfully', 'm-dir' => 'ltr']);
        } else {
            return redirect()->back()->with(['m-color' => 'danger', 'message' => 'failed to update type', 'm-dir' => 'ltr']);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
      public function destroy(TypeRealEstatesa $type)
    {
        if($type->delete()) {
            return redirect()->back()->with(['m-color' => 'success', 'message' => 'type deleted successfully', 'm-dir' => 'ltr']);
        } else {
            return redirect()->back()->with(['m-color' => 'danger', 'message' => 'failed to delete type', 'm-dir' => 'ltr']);
        }
    }
}
