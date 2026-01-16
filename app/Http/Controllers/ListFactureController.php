<?php

namespace App\Http\Controllers;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Societe;
use App\Models\ListFacture;
use App\Models\BonLivraison;
use Illuminate\Http\Request;

class ListFactureController extends Controller
{
    public function indexfacture(){
        $factures=ListFacture::get();
        return view('admin.listfacture',compact('factures'));
      }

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


      public function listdownload($facture_id){
        $facture=ListFacture::find($facture_id);
      
        $bonLivraisons = BonLivraison::where('facture_id', $facture->id)->get();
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
    //  }
    
    //   ok ok ok 
    
     $societe=Societe::find(1);
        // $bonLivraisons = BonLivraison::with('category_droitt', 'category_gauchee', 'product_droitt', 'product_gauchee')->get();
        $pdfFilePath = $this->generatePDF($bonLivraisons ,$facture,$societe);
    
        // $name= $bonLivraisons->name_client.' '.now();
        return response()->download($pdfFilePath,'facture '.$facture->date_facture.'.pdf');
       }

       public function destroy( $id){
     
        $facture=ListFacture::find($id);
        $facture->delete();
        return redirect()->back()->with('success', 'Facture a été bien supprimé !!');
    
     }

     public function update($id,Request $request){
        $request->validate([
            'commande_par'=>['required'],
            'facture_a'=>['required'],
            'date_facture'=>['required'],
            'TVA'=>['required'],
        ]);
        $facture=ListFacture::find($id);
        $facture->commande_par=$request->commande_par;
        $facture->facture_a=$request->facture_a;
        $facture->date_facture=$request->date_facture;
        $facture->TVA=$request->TVA;
        $facture->save();
      
        $facture->save();
        return   redirect()->back();
    
    }
}
