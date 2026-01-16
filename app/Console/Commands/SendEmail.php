<?php

namespace App\Console\Commands;

use App\Models\BonLivraison;
use Illuminate\Console\Command;
use App\Mail\BonLivraisonMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Dompdf\Dompdf;
use Dompdf\Options;

class SendEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:bondelivraison';
    protected $description = 'Envoyer un email de bon de livraison';
    /**
     * The console command description.
     *
     * @var string
     */

    /**
     * 
     * 
     * Execute the console command.
     *
     * @return int
     */

     public function generatePDF($bonLivraison)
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
         $html = view('pdf.bonLivraison', compact('bonLivraison','pic'))->render();
     
         // Charger le contenu HTML dans Dompdf
         $dompdf->loadHtml($html);
     
         // (Facultatif) Ajuster les options de mise en page si nécessaire
         $dompdf->setPaper('A4', 'portrait');
     
         // Rendre le PDF
         $dompdf->render();
     
         // Enregistrer le PDF sur le serveur
         $output = $dompdf->output();
         $pdfFilePath = public_path($bonLivraison->name_client.'.pdf');
         file_put_contents($pdfFilePath, $output);
     
         return $pdfFilePath;
     }
    public function handle()
    {   $dateCourante = now()->toDateString(); // Obtient la date actuelle sous forme de chaîne YYYY-MM-DD
        $bonLivraisons = BonLivraison::where('date_livraison', $dateCourante)->get();
        $user =User::whereRoleIs('admin');
        if( $bonLivraisons ){
            foreach ($bonLivraisons as $bonLivraison) {
      
                $pdfFilePath = $this->generatePDF($bonLivraison);
                $name=$bonLivraison->name_client;
                // Mail::to('johnattias@hotmail.com')
                // ->send(new BonLivraisonMail($pdfFilePath ,$name));
                // Mail::to('cni.sarlu@gmail.com')
                // ->send(new BonLivraisonMail($pdfFilePath ,$name));

                Mail::to($user->email)
                ->send(new BonLivraisonMail($pdfFilePath ,$name));
        
                $this->info($bonLivraison->matricule.' envoyé avec succès.');
            }
        } 
    }

    /// mois 
    // public function handle()
    // {
    //     // Obtenez la date du premier jour du mois suivant
    //     $debutDuMoisSuivant = now()->startOfMonth()->addMonth();
    
    //     // Soustrayez un jour pour obtenir la date de fin du mois en cours
    //     $finDuMois = $debutDuMoisSuivant->subDay()->toDateString();
    
    //     // Obtenez la date de début du mois en cours
    //     $debutDuMois = now()->startOfMonth()->toDateString();
    
    //     // Récupérez tous les bons de livraison du mois en cours
    //     $bonLivraisons = BonLivraison::whereBetween('date_livraison', [$debutDuMois, $finDuMois])->get();
    
    //     foreach ($bonLivraisons as $bonLivraison) {
    //         $pdfFilePath = $this->generatePDF($bonLivraison);
    //         $name = $bonLivraison->matricule;
    //         Mail::to('mohamed.boukbir@uit.ac.ma')
    //             ->send(new BonLivraisonMail($pdfFilePath, $name));
    
    //         $this->info($bonLivraison->matricule . ' envoyé avec succès.');
    //     }
    // }
    
    // end mois 
}
