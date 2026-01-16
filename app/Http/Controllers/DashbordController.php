<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashbordController extends Controller
{
    public function logincontrole()
    {

        $user=auth()->user();
        // dd($user);
        try{
           
            switch ($user) {
                case $user->hasRole('admin'):
                    return redirect()->route('admin');
                    break;
                case $user->hasRole('user'):
                    return redirect()->route('user');
                    break;
                default:
                Auth::logout();
                return back();
            }
       
        }catch(Exception $e){
            return back();
               
            }
 }
}
