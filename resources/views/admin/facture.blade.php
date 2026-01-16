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
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>

       {{-- !START NAVBAR --}}
       <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand text-primary fw-bold"  style="font-size: 17px" href="#">GESTION DES
                FACTURES</a>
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
        <form  method="POST" action="{{ route('facture.update') }}">
            @csrf
<div class="card-body" >
<div style=" display: grid; grid-template-columns: auto auto auto auto;">
<div style="grid-column: 1 / 4;">
<pre style="font-size: 13px;" >
{{-- <span style="font-size: 25px; font-weight: bold;">SHERYL & STRATEGIE SL</span> --}}
<img src="@php echo $pic  @endphp" style="width: 200px; height: 80px;">
{{-- <span style="font-size: 20px; font-weight: bold;">Division Optical</span> --}}
{{$societe->av}}
{{$societe->ed}}
{{$societe->peur}}
{{$societe->mail}}
{{$societe->num}}
</pre>
{{-- <div style="width: 180px;margin-top:100px">
    <p style="font-size: 13px; text-decoration: underline;  margin: 0; height: 25px; line-height: 25px;">Commandé par: </p>
    <p style=" font-size: 13px;">SCORTIS EURL 920479 38 RUE ST DENIS 92700 COLOMBES </p>
</div> --}}
</div>
              {{--! //N de BL --}}
              <div style="display: flex">
                <div style="width: 200px ;margin-right:10px">
                <label for="matricule">MATRICULE</label>
                <input class="form-control"  value="{{$facture->matricule}} "  disabled   name="matricule" type="text" id="matricule">
                @error('matricule')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                </div>
                <div style="width: 160px">
                    <label for="date_facture">DATE DU FACTURE</label>
                    <input class="form-control" value="{{$facture->date_facture}}"  disabled ="date_facture" type="text" id="date_facture">
                    @error('date_facture')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    </div>
           
            </div>

</div>
{{--! parties 2 --}}
<div style=" display: grid; grid-template-columns: auto auto auto auto;">
    {{--! //Livré à --}}
 <div style="margin-lift:10px ; grid-column: 1 / 4;">
     <div style="width: 300px; margin-top: 40px; text-align: left;">
         <label for="commande_par" style="margin-bottom: 10px;  font-size: 13px; text-decoration: underline; font-weight: bold;">COMMANDE PAR:</label>
         <textarea style="height: 100px; padding-bottom: 50px;"  class="form-control" name="commande_par" id="commande_par"> {{$facture->commande_par}}</textarea>
         @error('commande_par')
             <div class="alert alert-danger">{{ $message }}</div>
         @enderror
     </div>
 </div>
  {{--! //Livré à --}}
   {{--! //Information Acheteur --}}
   <div style="margin-right:10px ;">
     <div style="width: 300px; margin-top: 40px; text-align: left;">
         <label for="facture_a" style="margin-bottom: 10px;font-weight: bold;  font-size: 13px; text-decoration: underline;">FACTURE A:</label>
         <textarea  style="height: 100px; padding-bottom: 50px;" class="form-control" name="facture_a" id="facture_a">{{$facture->facture_a}}</textarea>
         @error('facture_a')
             <div class="alert alert-danger">{{ $message }}</div>
         @enderror
     </div>
    </div>
    {{--! //Information Acheteur --}}
</div>

  {{--! //parties2 --}}
  <div style="margin-top: 20px">
    <label for="TVA" class="form-label"> TVA</label>
    <input class="form-control" value="{{$facture->TVA}}" name="TVA" type="Number" id="TVA" >
    {{-- @error('TVA')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror --}}
  </div>
 
{{--! end parties 2 --}}

             {{--! //parties4 --}}
             <div style="margin-top: 60px; display: flex; worp :20 ;align-items: flex-end;">
                <a href="{{route('facture.download') }}" class="btn btn-primary" style="margin-right: 20px" target="_blank"><i
                    class="fa-solid fa-download"></i> TELECHARGER</a>
                <button type="submit" class="btn btn-primary text-light"> SAUVEGARDER LES MODIFICATIONS</button>
            </div>

            
        </form>
    
              
        </div>
    </div>

</body>
</html>