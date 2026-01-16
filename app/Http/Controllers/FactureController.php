<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Facture;
use App\Models\Societe;
use App\Models\ListFacture;
use App\Models\BonLivraison;
use Illuminate\Http\Request;
use App\Mail\BonLivraisonMail;
use Illuminate\Support\Facades\Mail;

class FactureController extends Controller

{
    public function generatePDF($bonLivraisons,$facture,$societe)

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
        // $path =base_path('public/images/logo.png');
        // $type=pathinfo($path,PATHINFO_EXTENSION);
        // $data=file_get_contents($path);
        // $pic='data:image/'.$type.';base64,'.base64_encode($data);
        // Créer une instance de Dompdf avec les options par défaut
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
         
        // Générer le contenu HTML pour le bon de livraison
        $html = view('pdf.facture', compact('bonLivraisons','facture','pic','societe'))->render();
    
        // Charger le contenu HTML dans Dompdf
        $dompdf->loadHtml($html);
    
        // (Facultatif) Ajuster les options de mise en page si nécessaire
        $dompdf->setPaper('A4', 'portrait');
    
        // Rendre le PDF
        $dompdf->render();
      
        // Enregistrer le PDF sur le serveur
        $output = $dompdf->output();
        $pdfFilePath = public_path('facture '.$facture->date_facture.'.pdf');
        file_put_contents($pdfFilePath, $output);
    
        return $pdfFilePath;
    }

public function facture(){
    $facture=Facture::get()->first();
    // $path =base_path('public/images/logo.PNG');
    // if (file_exists($path)) {
    //     $type = pathinfo($path, PATHINFO_EXTENSION);
    //     $data = file_get_contents($path);
    //     $pic = 'data:image/' . $type . ';base64,' . base64_encode($data);
    // } else {
    //     // Gérer le cas où le fichier n'existe pas
    //     $pic = ''; // Ou afficher un message d'erreur, par exemple.
    // }
    
    // $type=pathinfo($path,PATHINFO_EXTENSION);
    // $data=file_get_contents($path);
    // $pic='data:image/'.$type.';base64,'.base64_encode($data);

    $path = public_path('images/logo.PNG');

    if (file_exists($path)) {
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$pic = 'data:image/' . $type . ';base64,' . base64_encode($data);
} else {
// Gérer le cas où le fichier n'existe pas
$pic = ''; // Ou afficher un message d'erreur, par exemple.
}
    // $path =base_path('public/images/logo.png');
    // $type=pathinfo($path,PATHINFO_EXTENSION);
    // $data=file_get_contents($path);
    // $pic='data:image/'.$type.';base64,'.base64_encode($data);
    $societe=Societe::find(1);
 return view('admin.facture',compact('facture','pic','societe'));
}

public function update(Request $request){
    $facture=Facture::get()->first();
   
    $facture->commande_par=$request->commande_par;
    $facture->facture_a=$request->facture_a;
    $matricule = now()->format('Ymd') . rand(1,9);
    $facture->matricule = $matricule;
    $facture->date_facture=now();
    $facture->TVA=$request->TVA;
    $facture->save();
    return   redirect()->route('admin.facture');

}


public function download(){
    $facture=Facture::get()->first();
    //
    $finDuMois = now()->endOfMonth()->toDateString();
    // Obtenez la date de début du mois actuel
    $debutDuMois = now()->startOfMonth()->toDateString();
    // Récupérez tous les bons de livraison du mois en cours
    $bonLivraisons = BonLivraison::whereBetween('date_livraison', [$debutDuMois, $finDuMois])->get();
    $prix_ht=0;
    foreach ($bonLivraisons as $bonLivraison) {
        $prix_ht +=$bonLivraison->prix_total;

     }
    if($facture->TVA > 0){
        $prix_ht=$prix_ht + $prix_ht * ($facture->TVA / 100);
    }

    $facture->prix_ht =  $prix_ht;
     $facture->save();
//   ok ok ok 
    // $facture2 = new ListFacture();
    // $facture2->matricule=rand(0,300).now()->format('Ymd');
    // $facture2->save();
    // foreach ($bonLivraisons as $produit) {
    //     $produit->facture_id = $facture2->id;
    //     $produit->save();
    // }
//   ok ok ok 

   $societe=Societe::find(1);
    // $bonLivraisons = BonLivraison::with('category_droitt', 'category_gauchee', 'product_droitt', 'product_gauchee')->get();
    $pdfFilePath = $this->generatePDF($bonLivraisons ,$facture,$societe);

    // $name= $bonLivraisons->name_client.' '.now();
    return response()->download($pdfFilePath,'facture '.$facture->date_facture.'.pdf');
   }

   public function pdf(){
    // $path =base_path('public/images/logo.png');
    // $type=pathinfo($path,PATHINFO_EXTENSION);
    // $data=file_get_contents($path);
    // $pic='data:image/'.$type.';base64,'.base64_encode($data);
    $facture = Facture::get()->first();
    $matricule = now()->format('Ymd') . rand(1, 9);
    $facture->matricule = $matricule;
    $facture->date_facture = now()->format('Y-m-d');
    
    // Obtenez la date du premier jour du mois en cours
    $debutDuMoisEnCours = now()->startOfMonth();
    
    // Clonez cette instance pour obtenir la date du premier jour du mois précédent
    $debutDuMoisPrecedent = clone $debutDuMoisEnCours;
    $debutDuMoisPrecedent->subMonth();
    
    // Obtenez la date de fin du mois précédent
    $finDuMoisPrecedent = $debutDuMoisEnCours->copy()->subDay();
    
    // dd('debutDuMoisEnCours ' . $debutDuMoisEnCours . ' debutDuMoisPrecedent ' . $debutDuMoisPrecedent . ' finDuMoisPrecedent ' . $finDuMoisPrecedent);
    
    // Récupérez tous les bons de livraison du mois précédent
    $bonLivraisons = BonLivraison::whereBetween('date_livraison', [$debutDuMoisPrecedent, $finDuMoisPrecedent])->get();
    //   dd($bonLivraisons);  
        $prix_ht=0;
        foreach ($bonLivraisons as $bonLivraison) {
            $prix_ht +=$bonLivraison->prix_total;
         }
        if($facture->TVA > 0){
            $prix_ht=$prix_ht + $prix_ht * ($facture->TVA / 100);
        }
    
        $facture->prix_ht =  $prix_ht;
         $facture->save();

        // $pdfFilePath = $this->generatePDF($bonLivraisons ,$facture);
        // $name = 'facture '.$facture->date_facture;
        // foreach ($bonLivraisons as $bonLivraison) {
        //     $pdfFilePath = $this->generatePDF($bonLivraison);
        //     $name = $bonLivraison->matricule;
            // Mail::to('mohamed.boukbir@uit.ac.ma')
            //     ->send(new BonLivraisonMail($pdfFilePath, $name));
                // Mail::to('johnattias@hotmail.com')
                // ->send(new BonLivraisonMail($pdfFilePath ,$name));
                // Mail::to('cni.sarlu@gmail.com')
                // ->send(new BonLivraisonMail($pdfFilePath ,$name));
                // Mail::to('mohamed.boukbir@uit.ac.ma')
                // ->send(new BonLivraisonMail($pdfFilePath ,$name));
    return view('pdf',compact('bonLivraisons','facture'));
   }
}
