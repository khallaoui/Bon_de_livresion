<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Product;
use App\Models\Category;
use App\Models\BonLivraison;
use Illuminate\Http\Request;
use App\Models\LigneDeLivraison;

class ProductController extends Controller
{
    // crud product
 public function index(){
    $products = Product::with('category')->get();
    $categories =Category::get();
    return view('admin.dashboard',compact('products','categories'));
 }

 public function add(Request $request){
   $request->validate([
      'category'=>['required'],
      'designation'=>['required'],
      'conditionnement'=>['required'],
      'prix'=>['required','numeric'],
  ]);
  $product=new Product();
  $product->reference="P" . strval(rand(0, 300)) . chr(rand(65, 90)) . strval(rand(0, 300));
  $product->category_id=$request->category;
  $product->designation=$request->designation;
  $product->conditionnement="Boite de ".$request->conditionnement;
  $product->prix=$request->prix;
  $product->save();
  return back();
 }
 public function destroy( $id){
     
    $product=Product::find($id);
    $product->delete();
    return redirect()->back()->with('success', 'Produit a été bien supprimé !!');

 }

 //end crud product


 public function user(){
    $categories=Category::get();
    return view('user',compact('categories'));
 }


 public function getProducts($category_id) {
    $products = Product::where('category_id', $category_id)->get();
    return response()->json($products);}
    
    public function getProductsDroit($category_id)
    {
        $productsDroit = Product::where('category_id', $category_id)->get();
        return response()->json($productsDroit);
    }
  
 public function addProductToSession(Request $request, $productId){
    $product = [
        'productId'=>$productId,
        'name' => $request->name,
        'prix' => $request->prix,
        'qnt' => $request->qnt,
        'ville_client' => $request->ville_client,
        'name_client' => $request->name_client,
    ];

    session()->push('selectedProducts', $product);
    //  dd('nadi');
    // Rediriger l'utilisateur après l'ajout du produit à la session
    return redirect()->back()->with('success', 'Product added to session.');
 }

 public function deleteProductFromSession($index){
    // Remplacez ceci par l'ID du produit à supprimer
session()->forget('selectedProducts.' . $index);
return redirect()->back()->with('success', 'Product delete from session.');
 }


 // bon livresion 

//  public function bon_de_livresion()
//  {
//      $selectedProducts = session('selectedProducts', []);
 
//      if (!empty($selectedProducts)) {
//          $totalPrice = 0;
//          foreach ($selectedProducts as $product) {
//              $totalPrice += $product['prix'] * $product['qnt'];
//          }
 
//          BonLivraison::create([
//              'date_livraison' => now(), // Mettez la date de livraison appropriée
//              'quantite_livre' => count($selectedProducts),
//              'prix_total' => $totalPrice,
//              'name_client' => $selectedProducts[0]['name_client'], // Exemple : prenez le nom du premier produit
//              'ville_client' => $selectedProducts[0]['ville_client'], // Exemple : prenez la ville du premier produit
//              'product_id' => $selectedProducts[0]['product_id'], // Exemple : prenez l'ID du premier produit
//          ]);
 
//          // Effacez les produits de la session après validation
//          session()->forget('selectedProducts');
//      }
 
//      return redirect()->route('route_name')->with('success', 'Bon de livraison créé avec succès.');
//  }
// version 2
public function bon_de_livraison()
{
    $selectedProducts = session('selectedProducts', []);

    if (!empty($selectedProducts)) {
      $totalPrice = 0;
      $quantite_Totale=0;

         foreach ($selectedProducts as $product) {
             $totalPrice += $product['prix'] * $product['qnt'];
             $quantite_Totale +=$product['qnt'];
         }
        $bonLivraison = BonLivraison::create([
         'name_client' => $selectedProducts[0]['name_client'], // Exemple : prenez le nom du premier produit
         'ville_client' => $selectedProducts[0]['ville_client'],
         'date_livraison' => now(),
         'prix_total' => $totalPrice,
         'quantite_Totale'=>$quantite_Totale,
            
        ]);

        foreach ($selectedProducts as $product) {
            LigneDeLivraison::create([
                'livraison_id' => $bonLivraison->id,
                'product_id' => $product['productId'],
                'quantite_product' => $product['qnt'],
                'prix_product' => $product['prix'],
                // Ajoutez d'autres informations spécifiques à la ligne de livraison
            ]);
        }

        // Effacez les produits de la session après validation
        session()->forget('selectedProducts');
      return redirect()->route('getbondelivresion');
    }
  
    return redirect()->back();
}

 public function getBonDeLivresion(){
   $bon_de_livraisons=BonLivraison::get();
   return view('livraison',compact('bon_de_livraisons'));
 }
}
