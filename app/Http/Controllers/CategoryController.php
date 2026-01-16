<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
   public function index(){
    $categories=Category::get();
    return view('admin.category',compact('categories'));
   }

   public function add(Request $request){
      $request->validate([
         'name'=>['required'],
     ]);
     $category=new Category();
     $category->name=$request->name;
     $category->save();
     return back();
   }
   public function destroy( $id){
     
      $category=Category::find($id);
      $category->delete();
      return redirect()->back()->with('success', 'Category a été bien supprimé !!');

   }
}
