
{{-- verion 1 --}}
{{-- <!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .bon-de-livraison {
            width: 700px;
            /* margin: 0 10px;
            padding: 20px; */
            border: 1px solid #000;
        }
        .bodybon-de-livraison{
            margin: 20px;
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
        <h1>Bon de Livraison</h1>



        <table style="width: 100%;">
            <tr style=" margin: 0 ;">
                <td style=" vertical-align: top; width: 60%;">
                    <div style="margin-bottom: 50px;">
                        <p>SHERYL & STRATEGIE SL</p>
                        <p>Division Optical</p>
                        <p>Av Naciones Unidas</p>
                        <p>Ed cristamar 30,</p>
                        <p>Puerto Banus 29660</p>
                        <p>Mail:</p>
                        <p>Numero IVA: ESB06835052</p>
                        
                    </div>
                    <div style="width: 180px; margin-left: 5px; border: 1px solid #000;">
                        <p style="background-color: #807d7d; text-align: center; margin: 0; height: 25px; line-height: 25px;">Livré à</p>
                        <p style="margin: 5px; text-align: center;">SCORTIS OPTIC 2000 38 rue Saint Denis 92700 COLOMBES FRANCE</p>
                    </div>
                </td>
                <td style=" vertical-align: top;  margin: 0 ;">
                    <div class="ndlivraison" style="margin-bottom: 170px;">
                        <table style="border-collapse: collapse; margin: 0; width: 100%; border: 1px solid #000; text-align: center;">
                            <tr>
                                <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d; ">N de BL</th>
                                <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d; ">Date Du BL</th>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #000; margin: 0; padding: 0;">BL13092022 18</td>
                                <td style="border: 1px solid #000; margin: 0; padding: 0;">9/13/2022</td>
                            </tr>
                        </table>
                    </div>
                    <div style="width: 250px; border: 1px solid #000;">
                        <p style="background-color: #807d7d; text-align: center; margin: 0; height: 25px; line-height: 25px;">Information Acheteur</p>
                        <p style="margin: 5px; text-align: center;">SCORTIS OPTIC 2000 38 rue Saint Denis 92700 COLOMBES FRANCE  N° de TVA Intracommunautaire : FR75479118911  Code client :  0147853314 </p>
                    </div>
                </td>
            </tr>
        </table>
        
        <table style="border-collapse: collapse; margin-top: 70px;  width: 100%; border: 1px solid #000; text-align: center;">
            <tr>
                <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;" colspan="5">Information</th>
            </tr>
            <tr>
                <td style="border: 1px solid #000; margin: 0; padding: 0;">N° Bon de livraison</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;">Date du Bon de Livraison</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;">N° Commande</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;">Date de la Commande</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;">Code client</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; margin: 0; padding: 0;">BL13092022 18</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;"></td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;"></td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;"></td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;">0147853314</td>
            </tr>
        </table>
       <!-- tabel product -->
       <table style="border-collapse: collapse; margin-top: 30px;  width: 100%; border: 1px solid #000; text-align: center;">
        <tr>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">Référence</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">Désignation</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px; ">Conditionnement</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">Diamètre</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">Rayon</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">Sphèr</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">Cylindre</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">Axe</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">Œil D/G</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">Porteur</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 13px;">QTT</th>
        </tr>
        <tr>
            <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">{{$bonLivraison->product_droitt->designation}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">{{$bonLivraison->product_droitt->conditionnement}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">{{ $bonLivraison->sphere_droit }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">{{ $bonLivraison->cylindre_droit }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 13px;">{{ $bonLivraison->axe_droit }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">Droit</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;"></td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">{{$bonLivraison->product_gauchee->designation}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">{{$bonLivraison->product_gauchee->conditionnement}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">{{ $bonLivraison->sphere_gauche }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">{{ $bonLivraison->cylindre_gauche }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">{{ $bonLivraison->axe_gauche}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;">Gauche</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 13px;"></td>
        </tr>
        <tr >
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px; font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px; font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px; font-size: 13px;"> &nbsp; </td>
        </tr>
        
    </table>
      <p style="margin-top: 20px"> L'expedition s'effectue conformément à nos conditions générale de vente.</p>
       </div>
       <p style="margin-top: 110px ;text-align:center; font-size: 11px; ">NIF:B06835052 - N° IVA : ESB06835052</p>
     
    </div>
</body>
</html> --}}

{{-- // version 2 --}}
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .bon-de-livraison {
            width: 700px;
            border: 1px solid #000;
        }
        .bodybon-de-livraison{
            margin: 20px;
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
        {{-- <h1>Bon de Livraison</h1> --}}

        <table style="width: 100%;">
            <tr style=" margin: 0 ;">
                <td style=" vertical-align: top; width: 60%;">
                    <div style="margin-bottom: 50px;">
                        {{-- <p style="font-size: 25px; font-weight: bold;">SHERYL & STRATEGIE SL</p> --}}
                        <img src="@php echo $pic  @endphp" style="width: 200px; height: 80px;">
                        {{-- <p style="font-size: 20px; font-weight: bold;">Division Optical</p> --}}
                        <p>{{$societe->av}}</p>
                        <p>{{$societe->ed}}</p>
                        <p>{{$societe->peur}}</p>
                        <p>{{$societe->mail}}</p>
                        <p>{{$societe->num}}</p>
                        
                    </div>
                    <div style="width: 180px; margin-left: 5px; border: 1px solid #000;">
                        <p style="background-color: #807d7d; text-align: center; margin: 0; height: 25px; line-height: 25px;">Livré à</p>
                        <p style="margin: 5px; text-align: center;">{{ $bonLivraison->livre_a }}</p>
                    </div>
                </td>
                <td style=" vertical-align: top;  margin: 0 ;">
                    <div class="ndlivraison" style="margin-bottom: 170px;">
                        <table style="border-collapse: collapse; margin: 0; width: 100%; border: 1px solid #000; text-align: center;">
                            <tr>
                                <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d; font-size: 13px; ">N°BL</th>
                                <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d; font-size: 13px; ">DATE </th>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 13px;">{{ $bonLivraison->matricule }}</td>
                                <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 13px;">{{$bonLivraison->date_livraison }}</td>
                            </tr>
                        </table>
                    </div>
                    <div style="width: 250px; border: 1px solid #000;">
                        <p style="background-color: #807d7d; text-align: center; margin: 0; height: 25px; line-height: 25px;">Information Acheteur</p>
{{-- <p style="margin: 5px; text-align: center;"> --}}
<pre style="margin-top: -7px; text-align: center;">
{{ $bonLivraison->information_acheteur_row1 }} 
{{ $bonLivraison->information_acheteur_row2 }}
{{ $bonLivraison->information_acheteur_row3 }}
{{ $bonLivraison->information_acheteur_row4 }} 
{{ $bonLivraison->information_acheteur_row5 }} 
{{$bonLivraison->information_acheteur_row6}}
</pre>
{{-- </p> --}}
                    </div>
                </td>
            </tr>
        </table>
        
        <table style="border-collapse: collapse; margin-top: 70px;  width: 100%; border: 1px solid #000; text-align: center;">
            <tr>
                <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;" colspan="5">Information</th>
            </tr>
            <tr>
                <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 13px;">N°BL</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 13px;">DATE BL</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;font-size: 13px;">N° CMDE</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;font-size: 13px;">DATE CMDE</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;font-size: 13px;">CODE CLIENT </td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 13px;">{{ $bonLivraison->matricule }}</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;font-size: 13px;">{{ $bonLivraison->date_livraison }}</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;font-size: 13px;"> {{ $bonLivraison->n_commande }}</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;font-size: 13px;">{{ $bonLivraison->date_commande }}</td>
                <td style="border: 1px solid #000; margin: 0; padding: 0;font-size: 13px;">{{ $bonLivraison->code_client }}</td>
            </tr>
        </table>
       <!-- tabel product -->
       <table style="border-collapse: collapse; margin-top: 30px;  width: 100%; border: 1px solid #000; text-align: center;">
        <tr>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Référence</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Désignation</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px; ">Conditionnement</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Diamètre</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Rayon</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Sphère</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Cylindre</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Axe</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Œil D/G</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">Porteur</th>
            <th style="border: 1px solid #000; margin: 0; padding: 0; background-color: #807d7d;  font-size: 11px;">QTE</th>
        </tr>
        <tr>
            <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 11px;">{{$bonLivraison->product_droitt->reference}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_droitt->designation}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_droitt->conditionnement}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->diametre_droit }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->rayon_droit }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->sphere_droit }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->cylindre_droit }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0; font-size: 11px;">{{ $bonLivraison->axe_droit }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">Droit</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->porteur_droit }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->quantite_droit }}</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_gauchee->reference}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_gauchee->designation}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{$bonLivraison->product_gauchee->conditionnement}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->diametre_gauche }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->rayon_gauche }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->sphere_gauche }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->cylindre_gauche }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->axe_gauche}}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">Gauche</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->porteur_gauche }}</td>
            <td style="border: 1px solid #000; margin: 0; padding: 0;  font-size: 11px;">{{ $bonLivraison->quantite_gauche }}</td>
        </tr>
        <tr >
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px; font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0; padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px;  font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px; font-size: 13px;"></td>
            <td style="border: 1px solid #000; margin: 0;  padding-bottom: 120px; font-size: 13px;"> &nbsp; </td>
        </tr>
        
    </table>
      <p style="margin-top: 20px"> L'expedition s'effectue conformément à nos conditions générale de vente.</p>
       </div>
       <p style="margin-top: 115px ;text-align:center; font-size: 11px; ">NIF:B06835052 - N° IVA : ESB06835052</p>
     
    </div>
</body>
</html>


























