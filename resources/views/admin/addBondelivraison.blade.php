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
            <a class="navbar-brand text-primary fw-bold" style="font-size: 17px"  href="#">GESTION DES
                BONS DE LIVRAISON </a>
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
        {{-- <div style="position: relative; top: 0; right: 0; display: flex; justify-content: flex-end; padding: 10px;">
         
                <a href="{{route('getbondelivresion')}}" class="btn btn-primary" >Retour</a>
        </div> --}}
        <div style="padding: 10px;">
            @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
           @endif
        </div>
        <div class="card-body" >
           
            <form action="{{route('admin.addBonLivraison')}}" method="POST">  
                @csrf
            {{-- !Name client --}}
            <div style="display: flex; align-items: center;">
                <div class="mb-3" style="flex-grow: 1;  margin-right:25px">
                    <label for="name_client" class="form-label"> NOM CLIENT</label>
                    <input class="form-control" name="name_client" type="text" id="name_client" required>
                    @error('name_client')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
             {{-- ! end Name client --}}
             {{--! RIGHT EYE --}}
            <div  style="margin-top:5px" >
                L'OEIL DROIT
                 <div style="display: flex; align-items: center; margin-top:5px" >
                   {{--!test ajax droit --}}
                <div class="col-md-2" style="margin-right: 10px;">
                    <label for="category_droit" class="form-label">Catégorie</label>
                    <select class="form-select" name="category_droit" id="category_droit" required>
                        <option value="">Choose</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_droit')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-3" style="margin-right: 10px;">
                    <label for="product_droit" class="form-label">Produit</label>
                    <select class="form-select" name="product_droit" id="product_droit" required>
                        <option value="">Choose</option>
                    </select>
                    @error('product_droit')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                  {{--! end test ajax --}}
                       {{-- !combo --}}
                    <div class="col-md-2" style="margin-right:10px">
                        <label for="sphere_droit" class="form-label">Sphere</label>
                        <select class="form-select" name="sphere_droit"
                            aria-label="Default select example" required>
                            <option value="">Choose</option>
                            <option value="-6">-6</option>
                            <option value="-5.75"> -5.75</option>
                            <option value="-5,5">-5,5</option>
                            <option value="-5,25"> -5,25</option>
                            <option value="-5">-5</option>
                            <option value="-4.75"> -4.75</option>
                            <option value="-4,5">-4,5</option>
                            <option value="-4,25"> -4,25</option>
                            <option value="-4"> -4</option>
                            <option value="-3,75"> -3,75</option>
                            <option value="-3,5"> -3,5</option>
                            <option value="-3,25"> -3,25</option>
                            <option value="-3"> -3</option>
                            <option value="-2,75"> -2,75</option>
                            <option value="-2,5"> -2,5</option>
                            <option value="-2,25"> -2,25</option>
                            <option value="-2"> -2</option>
                            <option value="-1,75"> -1,75</option>
                            <option value="-1,5"> -1,5</option>
                            <option value="-1,25"> -1,25</option>
                            <option value="-1"> -1</option>
                            <option value="-0,75"> -0,75</option>
                            <option value="-0,5"> -0,5</option>
                            <option value="-0,25"> -0,25</option>
                            <option value="0"> 0</option>
                            <option value="0,25"> 0,25</option>
                            <option value="0,5"> 0,5</option>
                            <option value="0,75"> 0,75</option>
                            <option value="1"> 1</option>
                            <option value="1,25"> 1,25</option>
                            <option value="1,5"> 1,5</option>
                            <option value="1,75"> 1,75</option>
                            <option value="2"> 2</option>
                            <option value="2,25"> 2,25</option>
                            <option value="2,5"> 2,5</option>
                            <option value="2,75"> 2,75</option>
                            <option value="3"> 3</option>
                            <option value="3,25"> 3,25</option>
                            <option value="3,5"> 3,5</option>
                            <option value="3,75"> 3,75</option>
                            <option value="4"> 4</option>
                            <option value="4,25"> 4,25</option>
                            <option value="4,5"> 4,5</option>
                            <option value="4,75"> 4,75</option>
                            <option value="5"> 5</option>
                            <option value="5,25"> 5,25</option>
                            <option value="5,5"> 5,5</option>
                            <option value="5,75"> 5,75</option>
                            <option value="6"> 6</option>
                        </select>
                        @error('sphere_droit')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                     {{-- ! end combo --}}
                       {{-- !combo --}}
                    <div class="col-md-2" style="margin-right:10px">
                        <label for="cylindre_droit" class="form-label">Cylindre</label>
                        <select class="form-select" name="cylindre_droit"
                            aria-label="Default select example" required>
                            <option value="">Choose</option>
                            <option value="-3"> -3</option>
                            <option value="-2,75"> -2,75</option>
                            <option value="-2,5"> -2,5</option>
                            <option value="-2,25"> -2,25</option>
                            <option value="-2"> -2</option>
                            <option value="-1,75"> -1,75</option>
                            <option value="-1,5"> -1,5</option>
                            <option value="-1,25"> -1,25</option>
                            <option value="-1"> -1</option>
                            <option value="-0,75"> -0,75</option>
                            <option value="-0,5"> -0,5</option>
                            <option value="-0,25"> -0,25</option>
                            <option value="0"> 0</option>
                        </select>
                        @error('cylindre_droit')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                     {{-- ! end combo --}}
                       {{-- !combo --}}
                    <div class="col-md-2" style="margin-right:10px">
                        <label for="axe_droit" class="form-label">Axe</label>
                        <select class="form-select" name="axe_droit"
                            aria-label="Default select example" required>
                            <option value="">Choose</option>
                            <option value="0">0</option>
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="20">20</option>
                            <option value="25">25</option>
                            <option value="30">30</option>
                            <option value="35">35</option>
                            <option value="40">40</option>
                            <option value="45">45</option>
                            <option value="50">50</option>
                            <option value="55">55</option>
                            <option value="60">60</option>
                            <option value="65">65</option>
                            <option value="70">70</option>
                            <option value="75">75</option>
                            <option value="80">80</option>
                            <option value="85">85</option>
                            <option value="90">90</option>
                            <option value="95">95</option>
                            <option value="100">100</option>
                            <option value="105">105</option>
                            <option value="110">110</option>
                            <option value="115">115</option>
                            <option value="120">120</option>
                            <option value="125">125</option>
                            <option value="130">130</option>
                            <option value="135">135</option>
                            <option value="140">140</option>
                            <option value="145">145</option>
                            <option value="150">150</option>
                            <option value="155">155</option>
                            <option value="160">160</option>
                            <option value="165">165</option>
                            <option value="170">170</option>
                            <option value="175">175</option>
                            <option value="180">180</option>
                        </select>
                        @error('axe_droit')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                     {{-- ! end combo --}}
                     
                 </div>
                 {{-- !quantite --}}
                 <div style="display: flex; margin-top: 30px; margin-left: 20px; margin-right:20px">
                    <label for="quantite_droit" class="form-label" style="margin-right: 30px;" > QUANTITE</label>
                    <select class="form-select" name="quantite_droit"
                            aria-label="Default select example" required>
                            <option value="">Choose</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4"> 4</option>
                            <option value="5">5</option>
                            <option value="6"> 6</option>
                            <option value="7">7</option>
                            <option value="8"> 8</option>
                            <option value="9">9</option>
                            <option value="10"> 10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                            <option value="13">13</option>
                            <option value="14"> 14</option>
                            <option value="15">15</option>
                        </select>
                    @error('quantite_droit')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                 {{-- !end quantite --}}

            </div>
              {{--!  end RIGHT EYE --}}
               {{--! Lift EYE --}}
            <div  style="margin-top:40px" >
                L'OEIL GAUCHE
                <div style="display: flex; align-items: center; margin-top:5px" >
                    {{--!test ajax --}}
                    <div class="col-md-2" style="margin-right: 10px;">
                        <label for="category" class="form-label">Catégorie</label>
                        <select class="form-select" name="category" id="category" required>
                            <option value="">Choose</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3" style="margin-right: 10px;">
                        <label for="product" class="form-label">Produit</label>
                        <select class="form-select" name="product" id="product" required>
                            <option value="">Choose</option>
                        </select>
                        @error('product')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                      {{--! end test ajax --}}
                      {{-- !combo --}}
                       
                   <div class="col-md-2" style="margin-right:10px">
                       <label for="sphere" class="form-label">Sphere</label>
                       <select class="form-select" name="sphere"
                           aria-label="Default select example" required>
                           <option value="">Choose</option>
                           <option value="-6">-6</option>
                           <option value="-5.75"> -5.75</option>
                           <option value="-5,5">-5,5</option>
                           <option value="-5,25"> -5,25</option>
                           <option value="-5">-5</option>
                           <option value="-4.75"> -4.75</option>
                           <option value="-4,5">-4,5</option>
                           <option value="-4,25"> -4,25</option>
                           <option value="-4"> -4</option>
                           <option value="-3,75"> -3,75</option>
                           <option value="-3,5"> -3,5</option>
                           <option value="-3,25"> -3,25</option>
                           <option value="-3"> -3</option>
                           <option value="-2,75"> -2,75</option>
                           <option value="-2,5"> -2,5</option>
                           <option value="-2,25"> -2,25</option>
                           <option value="-2"> -2</option>
                           <option value="-1,75"> -1,75</option>
                           <option value="-1,5"> -1,5</option>
                           <option value="-1,25"> -1,25</option>
                           <option value="-1"> -1</option>
                           <option value="-0,75"> -0,75</option>
                           <option value="-0,5"> -0,5</option>
                           <option value="-0,25"> -0,25</option>
                           <option value="0"> 0</option>
                           <option value="0,25"> 0,25</option>
                           <option value="0,5"> 0,5</option>
                           <option value="0,75"> 0,75</option>
                           <option value="1"> 1</option>
                           <option value="1,25"> 1,25</option>
                           <option value="1,5"> 1,5</option>
                           <option value="1,75"> 1,75</option>
                           <option value="2"> 2</option>
                           <option value="2,25"> 2,25</option>
                           <option value="2,5"> 2,5</option>
                           <option value="2,75"> 2,75</option>
                           <option value="3"> 3</option>
                           <option value="3,25"> 3,25</option>
                           <option value="3,5"> 3,5</option>
                           <option value="3,75"> 3,75</option>
                           <option value="4"> 4</option>
                           <option value="4,25"> 4,25</option>
                           <option value="4,5"> 4,5</option>
                           <option value="4,75"> 4,75</option>
                           <option value="5"> 5</option>
                           <option value="5,25"> 5,25</option>
                           <option value="5,5"> 5,5</option>
                           <option value="5,75"> 5,75</option>
                           <option value="6"> 6</option>
                       </select>
                       @error('sphere')
                           <div class="alert alert-danger">{{ $message }}</div>
                       @enderror
                   </div>
                    {{-- ! end combo --}}
                      {{-- !combo --}}
                   <div class="col-md-2" style="margin-right:10px">
                       <label for="cylindre" class="form-label">Cylindre</label>
                       <select class="form-select" name="cylindre"
                           aria-label="Default select example" required>
                           <option value="">Choose</option>
                           <option value="-3"> -3</option>
                           <option value="-2,75"> -2,75</option>
                           <option value="-2,5"> -2,5</option>
                           <option value="-2,25"> -2,25</option>
                           <option value="-2"> -2</option>
                           <option value="-1,75"> -1,75</option>
                           <option value="-1,5"> -1,5</option>
                           <option value="-1,25"> -1,25</option>
                           <option value="-1"> -1</option>
                           <option value="-0,75"> -0,75</option>
                           <option value="-0,5"> -0,5</option>
                           <option value="-0,25"> -0,25</option>
                           <option value="0"> 0</option>
                       </select>
                       @error('cylindre')
                           <div class="alert alert-danger">{{ $message }}</div>
                       @enderror
                   </div>
                    {{-- ! end combo --}}
                      {{-- !combo --}}
                   <div class="col-md-2" style="margin-right:10px">
                       <label for="axe" class="form-label">Axe</label>
                       <select class="form-select" name="axe"
                           aria-label="Default select example" required>
                           <option value="">Choose</option>
                           <option value="0">0</option>
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="20">20</option>
                            <option value="25">25</option>
                            <option value="30">30</option>
                            <option value="35">35</option>
                            <option value="40">40</option>
                            <option value="45">45</option>
                            <option value="50">50</option>
                            <option value="55">55</option>
                            <option value="60">60</option>
                            <option value="65">65</option>
                            <option value="70">70</option>
                            <option value="75">75</option>
                            <option value="80">80</option>
                            <option value="85">85</option>
                            <option value="90">90</option>
                            <option value="95">95</option>
                            <option value="100">100</option>
                            <option value="105">105</option>
                            <option value="110">110</option>
                            <option value="115">115</option>
                            <option value="120">120</option>
                            <option value="125">125</option>
                            <option value="130">130</option>
                            <option value="135">135</option>
                            <option value="140">140</option>
                            <option value="145">145</option>
                            <option value="150">150</option>
                            <option value="155">155</option>
                            <option value="160">160</option>
                            <option value="165">165</option>
                            <option value="170">170</option>
                            <option value="175">175</option>
                            <option value="180">180</option>
                       </select>
                       @error('axe')
                           <div class="alert alert-danger">{{ $message }}</div>
                       @enderror
                   </div>
                    {{-- ! end combo --}}
                    
                </div>
                  {{-- !quantite --}}
                  <div style="display: flex; margin-top: 30px; margin-left: 20px; margin-right:20px">
                    <label for="quantite" class="form-label" style="margin-right: 30px;" > QUANTITE</label>
                    <select class="form-select" name="quantite"
                            aria-label="Default select example" required>
                            <option value="">Choose</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4"> 4</option>
                            <option value="5">5</option>
                            <option value="6"> 6</option>
                            <option value="7">7</option>
                            <option value="8"> 8</option>
                            <option value="9">9</option>
                            <option value="10"> 10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                            <option value="13">13</option>
                            <option value="14"> 14</option>
                            <option value="15">15</option>
                        </select>
                    @error('quantite')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                 {{-- !end quantite --}}
           </div>
             {{--!  end Lift EYE --}}
             {{--! save --}}
             <div style="display: flex; justify-content: flex-end; margin-top: 10px;  margin-right:20px">
                <button type="submit" class="btn btn-primary">SAUVEGARDER</button>
            </div>
            
             {{--!  end save --}}
            </form>
              
        </div>
    </div>


    {{-- !droit --}}
    {{-- <script>
        document.getElementById('category_droit').addEventListener('change', function() {
            var categoryId = this.value;
            var productDroitSelect = document.getElementById('product_droit');
            productDroitSelect.innerHTML = '<option value="">Choose</option>'; // Réinitialisez les produits
            
            if (categoryId) {
                axios.get(`/get-products-droit/${categoryId}`)
                    .then(function(response) {
                        var productsDroit = response.data;
                        productsDroit.forEach(function(productDroit) {
                            var option = document.createElement('option');
                            option.value = productDroit.id;
                            option.textContent = productDroit.designation + ' -- ' + productDroit.conditionnement;
                            productDroitSelect.appendChild(option);
                        });
                    })
                    .catch(function(error) {
                        console.error(error);
                    });
            }
        });
    </script>
    <script>
        document.getElementById('category').addEventListener('change', function() {
            var categoryId = this.value;
            var productSelect = document.getElementById('product');
            productSelect.innerHTML = '<option value="">Choose</option>'; // Réinitialisez les produits
            
            if (categoryId) {
                axios.get(`/get-products/${categoryId}`)
                    .then(function(response) {
                        var products = response.data;
                        products.forEach(function(product) {
                            var option = document.createElement('option');
                            option.value = product.id;
                            option.textContent = product.designation +' -- ' +product.conditionnement ; // Assurez-vous que c'est le champ correct pour la désignation du produit
                            productSelect.appendChild(option);
                        });
                    })
                    .catch(function(error) {
                        console.error(error);
                    });
            }
        });

    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function updateProductOptions(categoryId, productSelect) {
                productSelect.innerHTML = '<option value="">Choose</option>'; // Réinitialisez les produits
                
                if (categoryId) {
                    axios.get(`/dashboard/Bon_De_Livraison/get-products/${categoryId}`)
                        .then(function(response) {
                            var products = response.data;
                            products.forEach(function(product) {
                                var option = document.createElement('option');
                                option.value = product.id;
                                option.textContent = product.designation + ' -- ' + product.conditionnement;
                                productSelect.appendChild(option);
                            });
                        })
                        .catch(function(error) {
                            console.error(error);
                        });
                }
            }
    
            document.getElementById('category_droit').addEventListener('change', function() {
                var categoryIdDroit = this.value;
                var productDroitSelect = document.getElementById('product_droit');
                updateProductOptions(categoryIdDroit, productDroitSelect);
            });
    
            document.getElementById('category').addEventListener('change', function() {
                var categoryId = this.value;
                var productSelect = document.getElementById('product');
                updateProductOptions(categoryId, productSelect);
            });
        });
    </script>

</body>
</html>