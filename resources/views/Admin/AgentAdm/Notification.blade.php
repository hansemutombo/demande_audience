<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
     @include('Admin.AgentAdm.css')

     <style type="text/css">
        .div_center{
            text-align: center;
            padding-top : 10px;
        }
        .h2_font{
            font-size : 20px;
            padding-bottom : 20px
        }
     </style>
  </head>
  <body>
    <div class="container-scroller">
      <div class="row p-0 m-0 proBanner" id="proBanner">
        <div class="col-md-12 p-0 m-0">
          <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
            <div class="ps-lg-1">
              <div class="d-flex align-items-center justify-content-between">
                <p class="mb-0 font-weight-medium me-3 buy-now-text">Free 24/7 customer support, updates, and more with this template!</p>
                <a href="https://www.bootstrapdash.com/product/corona-free/?utm_source=organic&utm_medium=banner&utm_campaign=buynow_demo" target="_blank" class="btn me-2 buy-now-btn border-0">Get Pro</a>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
              <a href="https://www.bootstrapdash.com/product/corona-free/"><i class="mdi mdi-home me-3 text-white"></i></a>
              <button id="bannerClose" class="btn border-0 p-0">
                <i class="mdi mdi-close text-white me-0"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- partial:partials/_sidebar.html -->
     @include('Admin.AgentAdm.slidebar')
      <!-- partial -->
      @include('Admin.AgentAdm.header')
        <!-- partial -->

        <div class="main-panel">
          <div class="content-wrapper">

            <div class="div_center">
                <h2 class="h2_font">Envoi de Message au citoyen</h2>
                @if(session()->has('success'))
                    <div class="alert alert-success">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                        {{ session()->get('success') }}</div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
  <table class="table table-bordered">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Jour</th>
            <th>Heure</th>
            <th>Lieu</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($audiences as $audience)
        <tr>
            <td>{{ $audience->nom }}</td>
            <td>{{ $audience->prenom }}</td>
            <td>{{ $audience->email }}</td>
            <td>{{ $audience->telephone }}</td>
            <td>{{ $audience->jour }}</td>
            <td>{{ \Carbon\Carbon::parse($audience->heure)->format('H:i') }}</td>
            <td>{{ $audience->lieu }}</td>
            <td><span class="badge bg-warning">{{ $audience->statut }}</span></td>
            <td>
                <form action="{{ route('audiences.envoyerMessage', $audience->idAudience) }}" method="POST">
                    @csrf
                    <button class="btn btn-primary btn-sm">Notifier citoyen</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

            </div> 

          </div>
        </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
     @include('Admin.AgentAdm.script')
    <!-- End custom js for this page -->
  </body>
</html>