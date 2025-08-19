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
        
    <!-- Additional CSS Files -->
   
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
                padding-left : 30px;
                border-radius : 10px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                width : 1000px;
            }
            input, button {
                width: 100%;
                padding : 10px;
                margin-top:10px;
                border:1px solid #ccc;
                border-radius : 5px;
            }
            .drop {
                width:auto;
                padding :8px;
                box-sizing : border-box;
                border : 1px solid #4px;
                border-radius: 4px;
                background-color : #fff;
                
            }
        </style>
    </head>
    <body >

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

<section class="demande">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <div class="section-heading">
            <br>
            <h3>Demande d'audience</h3>
          </div>
        </div>
        <div class="col-lg-10 offset-lg-1">
          @if(session()->has('success'))
                <div class="alert alert-success">
                   <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                    {{ session()->get('success') }}</div>
            @endif

            @if($errors->any())
                <div>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li style="color:red">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
          <form action="{{route('demande.store')}}" method="post" enctype="multipart/form-data">
              @csrf
            <div class="row">  
              <div class="col-lg-6">
                <fieldset>
                  <input type="name" name="nom" id="name" placeholder="Votre Nom..." autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-6">
                <fieldset>
                  <input type="name" name="prenom" id="phone" placeholder="Votre prénom..." autocomplete="on" required>
                </fieldset>
              </div>
              
              <div class="col-lg-6">
                <fieldset>
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Votre E-mail..." required="">
                </fieldset>
              </div>
<br>
              <div class="col-lg-6">
                <fieldset>
                  <input type="phone" name="telephone" id="phone" placeholder="Telephone..." autocomplete="on" required>
                </fieldset>
              </div>
              
              <div class="col-lg-12">
                <br>
                <label for="Choix">Choisissez une option :</label>
                 <select class="drop" name="type_audience" required>
                    <option value="">-- Type d’audience --</option>
                    <option value="Aide">Aide</option>
                    <option value="Plainte">Plainte</option>
                    <option value="Requête">Requête</option>
               </select>
              </div>

                <div class="col-lg-6">
                <fieldset>
                  <input type="name" name="objet" id="phone" placeholder="Objet de la demande..." autocomplete="on" required>
                </fieldset>
              </div>

              <div class="col-lg-3">
                <label>Lettre jointe (PDF ou image) :</label>
                    <input type="file" name="piece_jointe"><br>
              </div>
                 
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="btn btn-primary">Soumettre sa demande</button>
                </fieldset>
              </div>
             
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
<br>
    @include('home.footer')
</body>
<!-- JavaScript -->
        <script src="home/js/jquery-1.12.1.min.js"></script>
        <script src="home/js/bootstrap.min.js"></script>
<script>
  document.getElementById('choix').addEventListener('Change',function(){
    const valeur=this.value;
    if(valeur){
      alert("Vous avez choisi : " + valeur);

    }
  });
</script>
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