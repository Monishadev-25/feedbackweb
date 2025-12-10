<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use Illuminate\Support\Str;
use App\Models\User;

class UserController extends Controller
{
    public function agents(){
        $agents = User::where('role','!=','admin')->paginate(10);
        return view('admin.agents',compact('agents'));
    }

    public function storeAgent(Request $request){
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);
        $token = Str::random(20);
        //$url = config('app.url').'/feedback/'.$token;
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'urltoken' => $token,
        ]);
        return redirect()->back()->with('success','Agent added successfully!');
    }

}

