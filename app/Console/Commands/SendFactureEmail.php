<?php

namespace App\Console\Commands;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\User;
use App\Models\Facture;
use App\Models\BonLivraison;
use App\Mail\BonLivraisonMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendFactureEmail extends Command
{
    public function generatePDF($bonLivraisons,$facture)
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
        $html = view('pdf.facture', compact('bonLivraisons','facture','pic'))->render();
    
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
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:facture';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoyer un email de facture';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $facture = Facture::get()->first();
        $matricule = now()->format('Ymd') . rand(1, 9);
        $facture->matricule = $matricule;
        $facture->date_facture = now();
        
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
           
            $prix_ht=0;
            foreach ($bonLivraisons as $bonLivraison) {
                $prix_ht +=$bonLivraison->prix_total;
             }
            if($facture->TVA > 0){
                $prix_ht=$prix_ht + $prix_ht * ($facture->TVA / 100);
            }
        
            $facture->prix_ht =  $prix_ht;
             $facture->save();
             $user =User::whereRoleIs('admin');
            $pdfFilePath = $this->generatePDF($bonLivraisons ,$facture);
            $name = 'facture '.$facture->date_facture;
            // foreach ($bonLivraisons as $bonLivraison) {
            //     $pdfFilePath = $this->generatePDF($bonLivraison);
            //     $name = $bonLivraison->matricule;
                // Mail::to('mohamed.boukbir@uit.ac.ma')
                //     ->send(new BonLivraisonMail($pdfFilePath, $name));
                    // Mail::to('johnattias@hotmail.com')
                    // ->send(new BonLivraisonMail($pdfFilePath ,$name));
                    // Mail::to('cni.sarlu@gmail.com')
                    // ->send(new BonLivraisonMail($pdfFilePath ,$name));
                    Mail::to($user->email)
                    ->send(new BonLivraisonMail($pdfFilePath ,$name));
        
                $this->info('facture '. $facture->date_facture. ' envoyé avec succès.');
            // }
    }
}
