<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SHERYL & STRATEGY SL</title>
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous">
</script> --}}

 {{-- BOOTSTRAP --}}
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
 integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
 integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
 integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"
 integrity="sha384-fbbOQedDUMZZ5KreZpsbe1LCZPVmfTnH7ois6mU1QK+m14rQ1l2bGBq41eYeM/fS" crossorigin="anonymous">
</script>

{{-- FONTAWESOME --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
 integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
 crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/fontawesome.min.css"
 integrity="sha512-SgaqKKxJDQ/tAUAAXzvxZz33rmn7leYDYfBP+YoMRSENhf3zJyx3SBASt/OfeQwBHA1nxMis7mM3EV/oYT6Fdw=="
 crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
     {{-- !START NAVBAR --}}
     <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand text-primary fw-bold" style="font-size: 17px"  href="#">GESTION DES
                BONS DE LIVRAISON</a>
                {{-- <span class="badge bg-primary rounded-pill">0</span> --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav active" aria-current="true">
                    <li class="list-group-item d-flex justify-content-between align-items-start ms-5">
                        <div class="ms-2 me-2">
                            <div class="fw-bold"><a href="{{route('user.show')}}" style="text-decoration: none;">
                                UTILISATEURS</a></div>
                        </div>
                        {{-- <span class="badge bg-primary rounded-pill">0</span> --}}
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-start ms-5">
                        <div class="ms-2 me-2">
                            <div class="fw-bold"><a href="{{route('admin.category')}}" style="text-decoration: none;">
                                CATEGORIES</a></div>
                        </div>
                        {{-- <span class="badge bg-primary rounded-pill">0</span> --}}
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-start ms-5">
                        <div class="ms-2 me-2">
                            <div class="fw-bold"><a href="{{route('admin')}}" style="text-decoration: none;">PRODUITS</a></div>
                            {{-- <a class="nav-link" href="#">Cours</a> --}}
                        </div>
                        {{-- <span class="badge bg-primary rounded-pill">0</span> --}}
                    </li>
    
                    <li class="list-group-item d-flex justify-content-between align-items-start ms-5">
                        <div class="ms-2 me-2">
                            <div class="fw-bold"><a href="{{route('getbondelivresion')}}" style="text-decoration: none;">
                                BONS DE LIVRAISON
                            </a></div>
                        </div>
                        {{-- <span class="badge bg-primary rounded-pill">0</span> --}}
                    </li>
                   
                    <li class="list-group-item d-flex justify-content-between align-items-start ms-5">
                        <div class="ms-2 me-2">
                            <div class="fw-bold"><a href="{{route('listfacture')}}" style="text-decoration: none;">
                                FACTURES</a></div>
                        </div>
                    
                    </li>
                </ul>
            </div>
            <div class=" justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                style="text-decoration: none;">
                                <i class="fa-solid fa-right-from-bracket"></i> {{ __('Se Déconnecter') }}
                            </x-dropdown-link>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    {{-- !END NAVBAR --}}
    <div class="card" style="width: 80%; margin-left: 10%; margin-top: 2%; margin-bottom: 2%;">
        <div style="position: relative; top: 0; right: 0; display: flex; justify-content: flex-end; padding: 10px;">
            <a href="{{route('getbondelivresion')}}" class="btn btn-primary" >RETOUR</a>
        </div>
        <form  method="POST" action="{{ route('bon_de_livraison.update',$bonLivraison->id) }}">
            @csrf
        <div class="card-body" >
           <div style=" display: grid; grid-template-columns: auto auto auto auto;">
            <div style="grid-column: 1 / 4;">
                {{-- <p style="font-size: 25px; font-weight: bold;">SHERYL & STRATEGIE SL</p>
                 --}}
                 <img src="@php echo $pic  @endphp" style="width: 200px; height: 80px;">
                {{-- <p style="font-size: 20px; font-weight: bold;">Division Optical</p> --}}
                <div style="width: 250px;  text-align: center;" >
                     <input  class="form-control" value="{{$societe->av}}"  name="av" type="text"
                        id="av"  >
                    <input  class="form-control" value="{{$societe->ed}}"  name="ed" type="text"
                        id="ed"  >
                    <input  class="form-control" value="{{$societe->peur}}"  name="peur" type="text"
                        id="peur"  >
                    <input  class="form-control" value="{{$societe->mail}}"  name="mail" type="text"
                        id="mail"  >
                    <input  class="form-control" value="{{$societe->num}}"  name="num" type="text"
                        id="num"  > 

                </div>
          
            </div>
           
              {{--! //N de BL --}}
            <div style="display: flex">
                <div style="width: 200px ;margin-right:10px">
                         <label for="matricule">MATRICULE</label>
                <input class="form-control"  value="{{$bonLivraison->matricule}}"     name="matricule" type="text" id="matricule">
                @error('matricule')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                </div>
                <div style="width: 160px">
                    <label for="date_livraison">DATE DU BL</label>
                    <input class="form-control" value="{{$bonLivraison->date_livraison }}" name="date_livraison" type="text" id="date_livraison">
                    @error('date_livraison')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    </div>
           
            </div>

              {{--! //N de BL --}}
           </div>
           {{-- {{ $bonLivraison->livre_a }} --}}
         
           {{--! //parties2 --}}
           <div style=" display: grid; grid-template-columns: auto auto auto auto;">
               {{--! //Livré à --}}
            <div style="margin-lift:10px ; grid-column: 1 / 4;">
                <div style="width: 200px; margin-top: 40px; text-align: center;">
                    <label for="livre_a" style="margin-bottom: 10px;">Livré à</label>
                    <textarea style="height: 100px; padding-bottom: 50px;"  class="form-control" name="livre_a" id="livre_a"> {{$bonLivraison->livre_a}}</textarea>
                    @error('livre_a')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
             {{--! //Livré à --}}
              {{--! //Information Acheteur --}}
              <div style="margin-right:10px ; margin-bottom: 80px;">
                <div style="width: 300px;  text-align: center; height: 160px;">
                    <label for="information_acheteur" style="margin-bottom: 10px;">INFORMATION ACHETEUR</label>
                    {{-- <textarea  style="height: 160px; padding-bottom: 50px;" class="form-control" name="information_acheteur" id="information_acheteur">{{$bonLivraison->information_acheteur}}</textarea>
                    @error('information_acheteur')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror --}}
                    <input class="form-control" value="{{$bonLivraison->information_acheteur_row1}}"  name="information_acheteur_row1" type="text"
                    id="information_acheteur_row1"  >
                    <input class="form-control" value="{{$bonLivraison->information_acheteur_row2}}"  name="information_acheteur_row2" type="text"
                    id="information_acheteur_row2"  >
                    <input class="form-control" value="{{$bonLivraison->information_acheteur_row3}}"  name="information_acheteur_row3" type="text"
                    id="information_acheteur_row3"  >
                    <input class="form-control" value="{{$bonLivraison->information_acheteur_row4}}"  name="information_acheteur_row4" type="text"
                    id="information_acheteur_row4"  >
                    <input class="form-control" value="{{$bonLivraison->information_acheteur_row5}}"  name="information_acheteur_row5" type="text"
                    id="information_acheteur_row5"  >
                    <input class="form-control" value="{{$bonLivraison->information_acheteur_row6}}"  name="information_acheteur_row6" type="text"
                    id="information_acheteur_row6"  >
                </div>
               </div>
               {{--! //Information Acheteur --}}
           </div>

             {{--! //parties2 --}}
           {{--! //parties3 --}}
              {{--! //N de BL --}}
        <div style="display: flex ;margin-top:40px ;gap:40px">
                <div style="width: 300px ;margin-right:10px">
                            <label for="n_commande">N° COMMANDE</label>
                    <input value="{{ $bonLivraison->n_commande }}" class="form-control" name="n_commande" type="text" id="n_commande">
                    @error('n_commande')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div style="width: 300px">
                    <label for="date_commande">DATE DE LA COMMANDE</label>
                    <input class="form-control" value="{{$bonLivraison->date_commande}}"  name="date_commande" type="text" id="date_commande">
                    @error('date_commande')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div style="width: 300px">
                    <label for="code_client">CODE CLIENT</label>
                    <input class="form-control" value="{{$bonLivraison->code_client}}"  name="code_client" type="text" id="code_client">
                    @error('code_client')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
           
        </div>

              {{--! //N de BL --}}
             {{--! //parties3 --}}
             {{--! //parties4 --}}
             <div style="margin-top:40px">
                <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th  style="font-size: 12px ; text-align: center;" scope="col">REFERENCE</th>
                        <th  style="font-size: 12px ; text-align: center;" scope="col">DESIGNATION</th>
                        <th style="font-size: 12px ; text-align: center;"  scope="col">CONDITIONNEMENT</th>
                        <th style="font-size: 12px ; text-align: center;"  scope="col">DIAMETRE</th>
                        <th style="font-size: 12px ; text-align: center;"  scope="col">RAYON</th>
                        <th style="font-size: 12px ; text-align: center;">SPHERE</th>
                        <th style="font-size: 12px ; text-align: center;">CYLINDRE</th>
                        <th style="font-size: 12px ; text-align: center;">AXE</th>
                        <th style="font-size: 12px ; text-align: center;">ŒIL D/G</th>
                        <th  style="font-size: 12px ; text-align: center;">PORTEUR</th>
                        <th style="font-size: 12px ; text-align: center;">QTE</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td style="font-size: 12px ; text-align: center;" >{{$bonLivraison->product_droitt->reference}}</td>
                        <td style="font-size: 12px ; text-align: center;" >{{$bonLivraison->product_droitt->designation}}</td>
                        <td  style="font-size: 12px ; text-align: center;">{{$bonLivraison->product_droitt->conditionnement}}</td>
                        <td  style="font-size: 12px ; text-align: center;" > {{$bonLivraison->diametre_droit}}</td>
                        <td style="font-size: 12px ; text-align: center;" >{{$bonLivraison->rayon_droit}}</td>
                        <td style="font-size: 12px ; text-align: center;" >{{ $bonLivraison->sphere_droit }}</td>
                        <td style="font-size: 12px ; text-align: center;" >{{ $bonLivraison->cylindre_droit }}</td>
                        <td  style="font-size: 12px ; text-align: center;">{{ $bonLivraison->axe_droit }}</td>
                        <td  style="font-size: 12px ; text-align: center;">Droit</td>
                        <td style="font-size: 12px ; text-align: center;">{{$bonLivraison->porteur_droit}}</td>
                        <td style="font-size: 12px ; text-align: center;" > {{ $bonLivraison->quantite_droit }}</td>
                      </tr>
                      <tr>
                        <td style="font-size: 12px ; text-align: center;" >{{$bonLivraison->product_gauchee->reference}}</td>
                        <td  style="font-size: 12px ; text-align: center;">{{$bonLivraison->product_gauchee->designation}}</td>
                        <td style="font-size: 12px ; text-align: center;">{{$bonLivraison->product_gauchee->conditionnement}}</td>
                        <td  style="font-size: 12px ; text-align: center;" >{{$bonLivraison->diametre_gauche}}</td>
                        <td  style="font-size: 12px ; text-align: center;" >{{$bonLivraison->rayon_gauche}}</td>
                        <td style="font-size: 12px ; text-align: center;" >{{ $bonLivraison->sphere_gauche }}</td>
                        <td  style="font-size: 12px ; text-align: center;">{{ $bonLivraison->cylindre_gauche }}</td>
                        <td style="font-size: 12px ; text-align: center;">{{ $bonLivraison->axe_gauche}}</td>
                        <td  style="font-size: 12px ; text-align: center;">Gauche</td>
                        <td style="font-size: 12px ; text-align: center;" >{{$bonLivraison->porteur_gauche}}</td>
                        <td  style="font-size: 12px ; text-align: center;" >{{ $bonLivraison->quantite_gauche }}</td>
                      </tr>
                      <tr>
                        <td colspan="11">   <button type="button" class="btn btn-primary text-light  w-100" data-bs-toggle="modal"
                            data-bs-target="#updateModal{{ $bonLivraison->id }}"><i
                                class="fa-solid fa-pen"></i> MODIFIER LE PRODUIT</button> </td>
                      </tr>
                    
                    </tbody>
                  </table>
             </div>
             {{--! //parties4 --}}
             <div style="margin-top: 60px; display: flex; flex-direction: column; align-items: flex-end;">
                <button type="submit" class="btn btn-primary text-light"> SAUVEGARDER LES MODIFICATIONS</button>
            </div>
        </form>
          {{--? // modal --}}
          <div class="modal modal-lg fade" id="updateModal{{ $bonLivraison->id }}" data-bs-backdrop="static"
            tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
            data-bs-keyboard="false">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">MODIFIER LE PRODUIT</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('bon_de_livraison.updateProduct', $bonLivraison->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <p>L' ŒIL DROIT</p>
                            {{--! //ligne 1 --}}
                            <div class="row">
                                <div class="col-md-4">
                                        <label for="designation" class="form-label">DESIGNATION</label>
                                        <input class="form-control" disabled value="{{$bonLivraison->product_droitt->designation}}" name="designation" type="text"
                                            id="designation" >
            
                                </div>
                                <div class="col-md-4">
                                    <label for="conditionnement_doit" class="form-label">CONDITIONNEMENT</label>
                                    <input class="form-control" disabled value="{{$bonLivraison->product_droitt->conditionnement}}" name="conditionnement_doit" type="text"
                                        id="conditionnement_doit" >
                            
                                </div>
                               <div class="col-md-4">
                                <label for="diametre_droit" class="form-label">DIAMETRE</label>
                                <input class="form-control" value="{{$bonLivraison->diametre_droit}}" name="diametre_droit" type="text"
                                    id="diametre_droit" >
                               
                             </div>
                              
                            </div>
                              {{--! // end ligne 1 --}}
                               {{--! // ligne 2 --}}
                               <div class="row">
                                <div class="col-md-4">
                                        <label for="rayon_droit" class="form-label">RAYON</label>
                                        <input class="form-control" value="{{$bonLivraison->rayon_droit}}" name="rayon_droit" type="text"
                                            id="rayon_droit" >
                                       
                                </div>
                                <div class="col-md-4">
                                    <label for="sphere_droit" class="form-label">SPHER</label>
                                    <input class="form-control" value="{{$bonLivraison->sphere_droit}}" name="sphere_droit" type="text"
                                        id="sphere_droit" >
                                   
                                </div>
                                    <div class="col-md-4">
                                        <label for="cylindre_droit" class="form-label">CYLINDREE</label>
                                        <input class="form-control" value="{{$bonLivraison->cylindre_droit }}" name="cylindre_droit" type="text"
                                            id="cylindre_droit" >
                                     
                                    </div>
                                        
                            </div>
                                {{--! // end ligne 2 --}}
                                 {{--! // ligne 3 --}}
                                 <div class="row">
                                        <div class="col-md-4">
                                                <label for="axe_droit" class="form-label">AXE </label>
                                                <input class="form-control" value="{{$bonLivraison->axe_droit}}" name="axe_droit" type="text"
                                                    id="axe_droit" >
                                               
                                        </div>
                                        <div class="col-md-4">
                                            <label for="porteur_droit" class="form-label">PORTEUR</label>
                                            <input class="form-control" value="{{$bonLivraison->porteur_droit}}" name="porteur_droit" type="text"
                                                id="porteur_droit" >
                                        </div>
                                    <div class="col-md-4">
                                        <label for="quantite_droit" class="form-label">QTT</label>
                                        <input class="form-control" value="{{$bonLivraison->quantite_droit}}" name="quantite_droit" type="text"
                                            id="quantite_droit" >
                                       
                                    </div>
                                  
                                </div>
                                {{--! // end ligne 3 --}}

                                {{--! gauch  // --}}
                                <p style="margin-top: 20px">L' ŒIL GAUCHE</p>
                                {{--! //ligne 4 --}}
                                <div class="row">
                                    <div class="col-md-4">
                                            <label for="designation" class="form-label">DESIGNATION</label>
                                            <input class="form-control" disabled value="{{$bonLivraison->product_gauchee->designation}}" name="designation" type="text"
                                                id="designation" >
                
                                    </div>
                                    <div class="col-md-4">
                                        <label for="conditionnement_doit" class="form-label">CONDITIONNEMENT</label>
                                        <input class="form-control" disabled value="{{$bonLivraison->product_gauchee->conditionnement}}" name="conditionnement_doit" type="text"
                                            id="conditionnement_doit" >
                                
                                    </div>
                                   <div class="col-md-4">
                                    <label for="diametre_gauche" class="form-label">DIAMETRE</label>
                                    <input class="form-control" value="{{$bonLivraison->diametre_gauche}}" name="diametre_gauche" type="text"
                                        id="diametre_gauche" >
                                   
                                 </div>
                                  
                                </div>
                                  {{--! // end ligne 4 --}}
                                   {{--! // ligne 5 --}}
                                   <div class="row">
                                    <div class="col-md-4">
                                            <label for="rayon_gauche" class="form-label">RAYON</label>
                                            <input class="form-control" value="{{$bonLivraison->rayon_gauche}}" name="rayon_gauche" type="text"
                                                id="rayon_gauche" >
                                           
                                    </div>
                                    <div class="col-md-4">
                                        <label for="sphere_gauche" class="form-label">SPHER</label>
                                        <input class="form-control" value="{{$bonLivraison->sphere_gauche}}" name="sphere_gauche" type="text"
                                            id="sphere_gauche" >
                                       
                                    </div>
                                        <div class="col-md-4">
                                            <label for="cylindre_gauche" class="form-label">CYLINDRE</label>
                                            <input class="form-control" value="{{$bonLivraison->cylindre_gauche }}" name="cylindre_gauche" type="text"
                                                id="cylindre_gauche" >
                                         
                                        </div>
                                            
                                </div>
                                    {{--! // end ligne 5 --}}
                                     {{--! // ligne 6 --}}
                                     <div class="row">
                                            <div class="col-md-4">
                                                    <label for="axe_gauche" class="form-label">AXE </label>
                                                    <input class="form-control" value="{{$bonLivraison->axe_gauche}}" name="axe_gauche" type="text"
                                                        id="axe_gauche" >
                                                   
                                            </div>
                                            <div class="col-md-4">
                                                <label for="porteur_gauche" class="form-label">PORTEUR</label>
                                                <input class="form-control" value="{{$bonLivraison->porteur_gauche}}" name="porteur_gauche" type="text"
                                                    id="porteur_gauche" >
                                            </div>
                                        <div class="col-md-4">
                                            <label for="quantite_gauche" class="form-label">QTT</label>
                                            <input class="form-control" value="{{$bonLivraison->quantite_gauche}}" name="quantite_gauche" type="text"
                                                id="quantite_gauche" >
                                           
                                        </div>
                                      
                                    </div>
                                    {{--! // end ligne 6 --}}
                            <div class="row mt-2">
                                <div class="col-12">
                                    <button  style="margin-top: 20px" class="btn btn-primary w-100" type="submit">SAUVEGARDER</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
           {{--? // modal --}}
              
        </div>
    </div>


    

</body>
</html>