<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\Auth\RegisterRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::get();
        return view('manager.users', compact('users'));
    }

  
    /**
     * Store a newly created resource in storage.
     */
   public function store(RegisterRequest $request)
    {
        if($user = new User($request->validated())){

       
            return redirect()->route('manger.user')->with(['m-color' => 'success', 'message' => 'user stored successfully', 'm-dir' => 'ltr']);
        } else {
            return redirect()->back()->with(['m-color' => 'danger', 'message' => 'failed to store user', 'm-dir' => 'ltr']);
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if($user->delete()){
            return redirect()->back()->with(['m-color' => 'success', 'message' => 'user deleted successfully', 'm-dir' => 'ltr']);
        } else {
            return redirect()->back()->with(['m-color' => 'danger', 'message' => 'failed to delete user', 'm-dir' => 'ltr']);
        }
    }
}
