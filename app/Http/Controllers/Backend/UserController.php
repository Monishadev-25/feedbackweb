<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function storeAgent(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()){
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors(),
            ],422);
        }

        $token = Str::random(20);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'urltoken'=> $token,
        ]);

        return response()->json([
            'status' => 201,
            'message' => 'Agent added successfully',
            'agent' => $user,
        ],201);
    }

    public function agents(){
        $agents = User::where('role','!=','admin')->get();
        return response()->json([
            'status' => '200',
            'agents' => $agents,
        ],200);
    }
}
