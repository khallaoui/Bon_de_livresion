<?php

namespace App\Http\Controllers;


use Carbon\Carbon;

use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Product;

use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\BonLivraison;
use Illuminate\Http\Request;
use App\Mail\BonLivraisonMail;
use App\Models\Societe;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;


class BonLiveraisonController extends Controller

{

    public function generatePDF($bonLivraison,$societe)

    {
        $path = public_path('images/logo.PNG');

        if (file_exists($path)) {
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = file_get_contents($path);
    $pic = 'data:image/' . $type . ';base64,' . base64_encode($data);
} else {
    // Gérer le cas où le fichier n'existe pas
    $pic = ''; // Ou afficher un message d'erreur, par exemple.
}
        // Créer une instance de Dompdf avec les options par défaut
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
    
        // Générer le contenu HTML pour le bon de livraison
        $html = view('pdf.bonLivraison', compact('bonLivraison','pic','societe'))->render();
    
        // Charger le contenu HTML dans Dompdf
        $dompdf->loadHtml($html);
    
        // (Facultatif) Ajuster les options de mise en page si nécessaire
        $dompdf->setPaper('A4', 'portrait');
    
        // Rendre le PDF
        $dompdf->render();
    
        // Enregistrer le PDF sur le serveur
        $output = $dompdf->output();
        $pdfFilePath = public_path('bon_de_livraison.pdf');
        file_put_contents($pdfFilePath, $output);
    
        return $pdfFilePath;
    }


     public function add(){
        $products = Product::with('category')->get();
        $categories =Category::get();
        return view('admin.addBondelivraison',compact('products','categories'));
     }
   public function addBonLivraison(Request $request){
    
    $currentDate = Carbon::now();

// Définissez la date cible à laquelle vous souhaitez déconnecter l'utilisateur
$dateToLogout = Carbon::create(2024, 1, 28);

// Comparez la date actuelle avec la date cible
if ($currentDate->greaterThan($dateToLogout)) {
    Auth::logout();
    return back();
}

    $request->validate([
        'name_client' => ['required'],
        'category_droit'=>['required'],
        'product_droit'=>['required'],
        'sphere_droit'=>['required'],
        'cylindre_droit'=>['required'],
        'axe_droit'=>['required'],
        'quantite_droit'=>['required'],
        'category' => ['required'],
        'product'=>['required'],
        'sphere'=>['required'],
        'cylindre'=>['required'],
        'axe'=>['required'],
        'quantite'=>['required'],
    ]);

$productDroit=Product::find($request->product_droit);
$productGauche=Product::find($request->product);
$prix_total=$productDroit->prix *$request->quantite_droit + $productGauche->prix* $request->quantite;
 // add bon livraison
 $bonLivraison=new BonLivraison();
 $bonLivraison->name_client=$request->name_client;
 $bonLivraison->porteur_droit=$request->name_client;
 $bonLivraison->porteur_gauche=$request->name_client;
 //
 $bonLivraison->category_droit=$request->category_droit;
 $bonLivraison->product_droit=$request->product_droit;
 $bonLivraison->sphere_droit=$request->sphere_droit;
 $bonLivraison->cylindre_droit=$request->cylindre_droit;
 $bonLivraison->axe_droit=$request->axe_droit;
 $bonLivraison->quantite_droit=$request->quantite_droit;
 $bonLivraison->category_gauche=$request->category;
 $bonLivraison->product_gauche=$request->product;
 $bonLivraison->sphere_gauche=$request->sphere;
 $bonLivraison->cylindre_gauche=$request->cylindre;
 $bonLivraison->axe_gauche=$request->axe;
 $bonLivraison->quantite_gauche=$request->quantite;
 $bonLivraison->prix_total=$prix_total;
 $matricule = now()->format('Ymd') . rand(0,300);
$bonLivraison->matricule = $matricule;
$bonLivraison->n_commande = now()->format('Ymd') . rand(0,300);

$joursFeries = [
    '01-01', // Jour de l'an
    '01-06', // Épiphanie
    '03-29',
    '05-01', // Fête du Travail
    '08-15',
    '10-12', // Fête nationale
    '11-01', // Armistice de 1918
    '12-06', // Armistice de 1918
    '12-09', // Armistice de 1918
    '12-25', // Noël
    // Ajoutez d'autres jours fériés au besoin
];

// Initialisez la date pour demain
$dateLivraison = Carbon::tomorrow();
// $dateLivraison = Carbon::parse('2023-12-22');

while (in_array($dateLivraison->format('m-d'), $joursFeries)|| $dateLivraison->isWeekend()) {
    if(in_array($dateLivraison->format('m-d'), $joursFeries)){
        $dateLivraison->addDay(1);
    }
    // dd($dateLivraison->format('m-d'));
    if ($dateLivraison->dayOfWeek == Carbon::SATURDAY) {
        // Si c'est samedi, ajoutez deux jours.
        $dateLivraison->addDays(2);
        // dd($dateLivraison->format('m-d'));
    } elseif ($dateLivraison->dayOfWeek == Carbon::SUNDAY) {
        // Si c'est dimanche, ajoutez un jour.
        $dateLivraison->addDays(1);
       
    }
    

}
// $societe=new Societe();
// $societe->save();

// Affectez la date calculée au bon de livraison
$bonLivraison->date_livraison = $dateLivraison->toDateString();
//  $bonLivraison->date_livraison=now()->addDay()->toDateString();
 $bonLivraison->date_commande = now();
 $bonLivraison->save();

//  $pdfFilePath = $this->generatePDF($bonLivraison);
   // Envoyer l'e-mail avec le PDF en pièce jointe
//    Mail::to('mohamed.boukbir@uit.ac.ma')
//    ->send(new BonLivraisonMail($pdfFilePath));

//    Mail::send();
   
   return back()->with('success','le bon de livraison a été bien ajouter');


//  return response()->download($pdfFilePath, 'bon_de_livraison.pdf');
   }
   public function download($id){
    $bonLivraison = BonLivraison::with('category_droitt', 'category_gauchee', 'product_droitt', 'product_gauchee')->find($id);
    $societe=Societe::find(1);
    $pdfFilePath = $this->generatePDF($bonLivraison,$societe);
    $name= $bonLivraison->name_client.' '.now();
    return response()->download($pdfFilePath, $name . '.pdf');
   }

   public function edit($id){

    $currentDate = Carbon::now();

// Définissez la date cible à laquelle vous souhaitez déconnecter l'utilisateur
$dateToLogout = Carbon::create(2024, 10, 28);

// Comparez la date actuelle avec la date cible
if ($currentDate->greaterThan($dateToLogout)) {
    Auth::logout();
    return back();
}
    // dd($id);
    $bonLivraison=BonLivraison::find($id);
    $path =base_path('public/images/logo.PNG');
    if (file_exists($path)) {
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $pic = 'data:image/' . $type . ';base64,' . base64_encode($data);
    } else {
        // Gérer le cas où le fichier n'existe pas
        $pic = ''; // Ou afficher un message d'erreur, par exemple.
    }
    $societe=Societe::find(1);
    return view('admin.editBondeLivraison',compact('bonLivraison','pic','societe'));

   }
   public function update(Request $request ,$id){
    $bonLivraison=BonLivraison::find($id);
    $bonLivraison->code_client=$request->code_client;
    $bonLivraison->date_commande=$request->date_commande;
    $bonLivraison->n_commande=$request->n_commande;
    $bonLivraison->matricule = $request->matricule;
    $bonLivraison->date_livraison=$request->date_livraison;
    $bonLivraison->information_acheteur_row1=$request->information_acheteur_row1;
    $bonLivraison->information_acheteur_row2=$request->information_acheteur_row2;
    $bonLivraison->information_acheteur_row3=$request->information_acheteur_row3;
    $bonLivraison->information_acheteur_row4=$request->information_acheteur_row4;
    $bonLivraison->information_acheteur_row5=$request->information_acheteur_row5;
    $bonLivraison->information_acheteur_row6=$request->information_acheteur_row6;
    $bonLivraison->livre_a=$request->livre_a;

    //societe
    $societe=Societe::find(1);
    // dd($request->av);
    $societe->av=$request->av;
    $societe->ed=$request->ed;
    $societe->peur=$request->peur;
    $societe->mail=$request->mail;
    $societe->num=$request->num;
    $societe->save();
    $bonLivraison->save();
    return back();
   }


   public function updateProduct(Request $request ,$id){
    $bonLivraison=BonLivraison::find($id);
    $bonLivraison->cylindre_droit=$request->cylindre_droit;
    $bonLivraison->axe_droit=$request->axe_droit;
    $bonLivraison->quantite_droit=$request->quantite_droit;
    $bonLivraison->diametre_droit=$request->diametre_droit;
    $bonLivraison->rayon_droit=$request->rayon_droit;
    $bonLivraison->porteur_droit=$request->porteur_droit;
    $bonLivraison->sphere_gauche=$request->sphere_gauche;
    $bonLivraison->cylindre_gauche=$request->cylindre_gauche;
    $bonLivraison->axe_gauche=$request->axe_gauche;
    $bonLivraison->quantite_gauche=$request->quantite_gauche;
    $bonLivraison->diametre_gauche=$request->diametre_gauche;
    $bonLivraison->rayon_gauche=$request->rayon_gauche;
    $bonLivraison->porteur_gauche=$request->porteur_gauche;
    $bonLivraison->save();
    return back();
   }
   public function pdf(){
    $bonLivraison=BonLivraison::find(1);
    return view('pdf',compact('bonLivraison'));
   }
   public function destroy( $id){
     
    $bon_de_livraison=BonLivraison::find($id);
    $bon_de_livraison->delete();
    return redirect()->back()->with('success', 'Bon de Livraison a été bien supprimé !!');

 }


 public function livraisonUser(){
    $bon_de_livraisons=BonLivraison::get();
    return view('livraisonUser',compact('bon_de_livraisons'));
  }
}
