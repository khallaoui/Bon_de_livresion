
 {{-- version 2 --}}
 
 <!DOCTYPE html>
 <html>
 <head>
     <style>
         body {
             font-family: Arial, sans-serif;
         }
 
         .bon-de-livraison {
             width: 750px;
             /* border: 1px solid #000; */
         }
         .bodybon-de-livraison{
             margin: 20px;
             margin-left: -20px;
             margin-top: -20px;
         }
         .bon-de-livraison h1 {
             text-align: center;
         }
 
         .bon-de-livraison p {
             margin: 5px 0;
         }
 
     </style>
 </head>
 <body>
     <div class="bon-de-livraison">
        <div class="bodybon-de-livraison">
         {{-- <h1>Facture</h1> --}}
         <table style="width: 100%;">
             <tr style=" margin: 0 ;">
                 <td style=" width: 60%;">
                     <div style="margin-bottom: 50px;">
                         
 <pre style="font-size: 13px; margin-top:-20px" >
 <p style="font-size: 25px; font-weight: bold;">SHERYL & STRATEGIE SL</p>
 {{-- <img src="@php echo $pic  @endphp" style="width: 200px; height: 80px;"> --}}
 <p style="font-size: 20px; font-weight: bold;">Division Optical</p>
 <p>Av Naciones Unidas</p>
 <p>Ed Cristamar 30,</p>
 <p>Puerto Banus 29660</p>
 <p>Mail:</p>
 <p>Numero IVA: ESB06835052</p>
 </pre>
 </div>
 <div style="width: 180px;  border: 1px solid #000;">
 <p style="font-size: 13px; background-color: #807d7d; text-align: center; margin: 0; height: 25px; line-height: 25px;">Commandé par: </p>
 <p style=" font-size: 13px; text-align: center;">{{$facture->commande_par}} </p>
                     </div>
                 </td>
                 <td>
                     
                 </td>
                 <td style="">
                     <div class="ndlivraison" style="margin-bottom: 260px;">
                         {{-- <table style="width: 100%;">
                             <tr>
 <th ><img src="@php echo $pic  @endphp" style="width: 60px; height: 60px;"></th>
  <th style=" text-align: left; font-size: 9px; ">
 <pre>
 Document  détail de facture N° :{{$facture->matricule}} 
 du {{$facture->date_facture}}
 N° TVA:FR7657767 
 Mode de paiement :Virement  bancaire
 Date d'échéance : du {{$facture->date_facture}}
 <hr>
 </pre>
 
 ADHERENT : AD8
 
  </th>
 </tr>
         
 </table> --}}
 
 <table style="border-collapse: collapse; margin: 0; width: 100%; border: 1px solid #000; text-align: center;">
     <tr>
         <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d; font-size: 13px; ">Matricule</th>
         <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d; font-size: 13px; ">Date Du Facture</th>
     </tr>
     <tr>
         <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 13px;">{{$facture->matricule}} </td>
         <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 13px;">{{$facture->date_facture}}</td>
     </tr>
 </table>
 </div>
  <div style="width: 180px;  border: 1px solid #000;">
 <p style=" font-size: 13px; background-color: #807d7d; text-align: center; margin: 0; height: 25px; line-height: 25px;"> Facturé à:</p>
  <p style="font-size: 13px; text-align: center;"> {{$facture->facture_a}}  </p>
 </div>
                 </td>
             </tr>
         </table>
 {{--! // end head    --}}
        <!-- tabel product -->
        <table style="border-collapse: collapse; margin-top: 30px;  width: 100%; border: 1px solid #000; text-align: center;">
         <tr>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Référence</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Désignation</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px; ">Conditionnement</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Sphèr</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Cylindre</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Axe</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Œil D/G</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Porteur</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">QTT</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">prix</th>
             <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">prix totale</th>
         </tr>
         @foreach ($bonLivraisons as $bonLivraison)
         <tr>
             <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 11px;">{{$bonLivraison->product_droitt->reference}}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_droitt->designation}}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_droitt->conditionnement}}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->sphere_droit }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->cylindre_droit }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 11px;">{{ $bonLivraison->axe_droit }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">Droit</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->porteur_droit }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->quantite_droit }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_droitt->prix}}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_droitt->prix * $bonLivraison->quantite_droit }}</td>
         </tr>
         <tr>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_gauchee->reference}}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_gauchee->designation}}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_gauchee->conditionnement}}</td>
            
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->sphere_gauche }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->cylindre_gauche }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->axe_gauche}}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">Gauche</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->porteur_gauche }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->quantite_gauche }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->product_gauchee->prix }}</td>
             <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->product_gauchee->prix * $bonLivraison->quantite_gauche }}</td>
         </tr>
         @endforeach
       
         
     </table>
     {{--! tablaue2 --}}
     <div style="margin:2px ; margin-top:15px ">
         <table style="border-collapse: collapse; margin-top: 10px;  width: 100%; border: 1px solid #000; ">
             <tr style="text-align:center;">
                 <th style="border: 1px solid #000; margin: 0; padding: 0;  background-color: #807d7d;   font-size: 12px; "> TVA</th>
                 <th style="border: 1px solid #000; margin: 0; padding: 0;  background-color: #807d7d;  font-size: 12px; "> Montant Totale</th>
             </tr>
             <tr style="text-align:center;">
                 <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 12px; "> {{$facture->TVA}}%</td>
                 <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 12px; ">{{$facture->prix_ht}}</td>
             </tr>
             </table>
     </div>
       <p style="margin-top: 20px"> L'expedition s'effectue conformément à nos conditions générale de vente.</p>
        </div>
        <p style="margin-top: 115px ;text-align:center; font-size: 11px; ">NIF:B06835052 - N° IVA : ESB06835052</p>
      
         
     
 
      
  
       {{-- <p style="margin-top: 20px"> L'expedition s'effectue conformément à nos conditions générale de vente.</p> --}}
        </div>
 {{-- <p style="margin-top: 50px ; "> --}}
 {{-- <pre style="font-size: 6px;">
 Tout défaut de paiement à échéance entraînera l'application de plein de droit :
  - de pénalités de retard fixées à cinq (5) fois le taux d'intérêt légal à compter de la date de règlement jusqu'au complet paiement de la somme;
  - ainsi qu'une indemnité forfaitaire pour un frais de recouvrement d'un montant de quarante (40) euros en application de l'article L.441-6 du Code de commerce 
   Pas d'escompte pour paiement anticipé
 </pre> --}}
       
         {{-- </p> --}}
     </div>
 </body>
 </html>
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 