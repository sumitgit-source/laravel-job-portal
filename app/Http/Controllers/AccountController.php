<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function PHPUnit\Framework\returnSelf;

class AccountController extends Controller
{
    // This Method Will Show user Registration Page
    public Function registration(){
        return view('front.account.registration');
    }
    
    //this method will save a user

        public function processregistration(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:5|same:confirm_password',
                'confirm_password' => 'required',
            ]);
        
            if ($validator->passes()) {

                $user = new user();
                $user->name = $request->name;
                $user->email = $request->email;
                $user->password = Hash::make($request->Password);
                $user->save();

                session()->flash('success','you have registered succefully.');


                // Handle successful validation
            } else {
                return response()->json([
                    'status' => false,
                    'error' => $validator->errors()
                ]);
            }
        }
    

    // This Method will show user login Page
    public Function login(){
     return view('front.account.login');   
    }


    public Function authenticate(Request $request){
     $validator = Validator::make($request->all(),[
       'email' => 'required|email',
       'password' => 'required',                
    ]);

    if($validator->passes()){

        if(Auth::attempt(['email' => $request->email,'password' => $request->password])){
            return redirect()->route('account.profile');
        }else{
            return redirect()->route('account.login')->with('error','either email/passowrd is incorrect');
        }

    }else{
        return redirect()->route('account.login')
        ->withErrors($validator)
        ->withInput($request->only('email'));
    }

}
      
// 18 : 8 video start

public function profile(){
    return view('front.account.profile');
}


}