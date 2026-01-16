<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
class UserController extends Controller
{
    public function index(){
        $users=User::get();
        return view('admin.addUser',compact('users'));
        
     }
     public function destroy( $id){
     
        $user=User::find($id);
        $user->delete();
        return redirect()->back()->with('success', 'user a été bien supprimé !!');
  
     }

     public function add(Request $request){
      $request->validate([
        //  'username' => ['required', 'string', 'max:255'],
         'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
         'password' => ['required', 'confirmed', Rules\Password::defaults()],
     ]);

     $user = User::create([
         'username' => $request->username,
        //  'email' => $request->email,
         'password' => Hash::make($request->password),
     ]);
     $user->attachRole('user');
     return back();
     }


     public function update(Request $request , User $user ){
 
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
            'email' => 'required',
        ]);
    
        $user=User::find(auth()->user()->id);
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }
        $user->password = Hash::make($request->password);
        $user->username=$request->username;
        $user->email=$request->email;
        $user->save();
        $users=User::get();
        return redirect()->back()->with('success', 'MOTE DE PASS  A ETE BIEN MODIFIER ');
    
    }
}
