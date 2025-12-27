<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Validator;

class AuthController extends BaseController
{
    public function register(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'c_password' => 'required|same:password'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error', $validator->errors());
        }else{
            $input = $request->all();
            $input['password'] = Hash::make($input['password']);
            $user = User::create($input);
            $success['token'] = $user->createToken('massikatra77easyweasy-@12')->accessToken;
            $success['name'] = $user->name;
            return $this->sendResponse($success, 'Your Account has been created seccussfuly!');
        }
    }

    public function login(Request $request){
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
            $user = Auth::user();
            $success['token'] = $user->createToken('massikatra77easyweasy-@12')->accessToken;
            $success['name'] = $user->name;
            return $this->sendResponse($success, 'Logged in successfuly');
        }else{
            return $this->sendError('wrong username or password', ['error'=>'Unauthorised']);
        }
    }
}
