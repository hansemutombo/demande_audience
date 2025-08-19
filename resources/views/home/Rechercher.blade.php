<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">
        <title>Construction - Free HTML Bootstrap Template</title>
        <!-- Mobile Specific Meta -->
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <!-- Custom Fonts -->
        <link rel="stylesheet" href="home/custom-font/fonts.css" />
        <!-- Bootstrap -->
        <link rel="stylesheet" href="home/css/bootstrap.min.css" />
        <!-- Font Awesome -->
        <link rel="stylesheet" href="home/css/font-awesome.min.css" />
        <!-- Bootsnav -->
        <link rel="stylesheet" href="home/css/bootsnav.css">
        <!-- Fancybox -->
        <link rel="stylesheet" type="text/css" href="home/css/jquery.fancybox.css?v=2.1.5" media="screen" />	
        <!-- Custom stylesheet -->
        <link rel="stylesheet" href="home/css/custom.css" />
        <!--[if lt IE 9]>
                <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->
        <style>
           body{
               /* margin :0;
                height : 100vh;
                display : flex;
                justify-content : center;
                align-items : center;*/
                background-color : #f7eaeaff;
            }
            .form-container{
                background-color :white;
                padding : 30px;
                border-radius : 10px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                width : 100%;
            }
            input, button {
                width: 100%;
                padding : 10px;
                margin-top:10px;
                border:1px solid #ccc;
                border-radius : 5px;
            }
            button {
                background-color : #007BFF;
                color : white;
                border : none;
                cursor: pointer;
            }
            .titre{
                align:center;
            }
        </style>
    </head>
    <body>

        <!-- Preloader -->

        <div id="loading">
            <div id="loading-center">
                <div id="loading-center-absolute">
                    <div class="object"></div>
                    <div class="object"></div>
                    <div class="object"></div>
                    <div class="object"></div>
                    <div class="object"></div>
                    <div class="object"></div>
                    <div class="object"></div>
                    <div class="object"></div>
                    <div class="object"></div>
                    <div class="object"></div>
                </div>
            </div>
        </div>

@include('home.header')

<div class="content-wrapper">
  <div style="margin:auto; padding-bottom:30px;"> 
   <form action="{{url('search')}}" method="get"> 
      <h3 class="titre">Rechercher la demande (Par Code_suivi, nom,email ou par N°Téléphone)</h3>
     @csrf 
      <input type="text" name="search" placeholder="Rechercher une commande"> 
      <input type="submit" value="Rechercher" class="btn btn-primary"> 
    </form> 
</div> <br>
     <table class="table table-bordered">
                  <thead>
                    <tr>
                          <th>Nom</th>
                          <th>Prénom</th>
                          <th>Email</th>
                          <th>Téléphone</th>
                          <th>Type</th>
                          <th>Date</th>
                          <th>Code Suivi</th>
                          <th>Statut</th>
                    </tr>
                  </thead>
               <tbody>
                @forelse($dmd as $dmd)
                <tr>
                    <td>{{$dmd->nom}}</td>
                    <td>{{$dmd->prenom}}</td>
                    <td>{{$dmd->email}}</td>
                    <td>{{$dmd->telephone}}</td>
                    <td>{{$dmd->type_audience}}</td>
                    <td>{{$dmd->date_dmd}}</td>
                    <td>{{$dmd->code_suivi}}</td>
                    <td >{{$dmd->statut}}</td>
                </tr>
                @empty
                <tr> 
                  <td colspan="16">Pas de données trouvées</td> 
                </tr> 
                @endforelse
          </tbody>
  
</table>

</div>
    @include('home.footer')
</body>
<!-- JavaScript -->
        <script src="home/js/jquery-1.12.1.min.js"></script>
        <script src="home/js/bootstrap.min.js"></script>

        <!-- Bootsnav js -->
        <script src="home/js/bootsnav.js"></script>

        <!-- JS Implementing Plugins -->
        <script src="home/js/isotope.js"></script>
        <script src="home/js/isotope-active.js"></script>
        <script src="home/js/jquery.fancybox.js?v=2.1.5"></script>

        <script src="home/js/jquery.scrollUp.min.js"></script>

        <script src="home/js/main.js"></script>
    </body>	
</html>