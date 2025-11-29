<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Addres;
use App\Http\Requests\StoreAddressRequest;
use App\Http\Requests\UpdateAddressRequest;


class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $address = Addres::get();
        return view('manager.address', compact('address'));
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
    public function store(StoreAddressRequest $request)
    {
        $address = new Addres($request->validated());
        if($address->save()) {
            return redirect()->back()->with(['m-color' => 'success', 'message' => 'address saved successfully', 'm-dir' => 'ltr']);
        } else {
            return redirect()->back()->with(['m-color' => 'danger', 'message' => 'failed to save address', 'm-dir' => 'ltr']);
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
    public function update(UpdateAddressRequest $request, Addres $address)
    {
        if($address->update($request->validated())){
            return redirect()->back()->with(['m-color' => 'success', 'message' => 'address updated successfully', 'm-dir' => 'ltr']);
        } else {
            return redirect()->back()->with(['m-color' => 'danger', 'message' => 'failed to update address', 'm-dir' => 'ltr']);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
      public function destroy(Addres $address)
    {
        if($address->delete()) {
            return redirect()->back()->with(['m-color' => 'success', 'message' => 'address deleted successfully', 'm-dir' => 'ltr']);
        } else {
            return redirect()->back()->with(['m-color' => 'danger', 'message' => 'failed to delete address', 'm-dir' => 'ltr']);
        }
    }
}
