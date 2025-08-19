<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
     @include('Admin.AgentAdm.css')

     <style type="text/css">
        .div_center{
            text-align: center;
            padding-top : 5px;
        }
        .h2_font{
            font-size : 20px;
            padding-bottom : 20px
        }
     </style>
  </head>
  <body class="bg-light">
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
                <h2 class="h2_font">GESTION DE LA PLAGE HORAIRE</h2>
            </div> 

<div class="container mt-1">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('plageHoraires.store') }}" method="POST">
        @csrf
        <div class="mb-2">
            <label for="jour" class="form-label">Jour</label>
            <input type="text" name="jour" id="jour" class="form-control"  placeholder="Ex: Lundi" required>
        </div>

        <div class="mb-2">
            <label for="heureDebut" class="form-label">Heure début</label>
            <input type="time" name="heureDebut" id="heureDebut" class="form-control" value="{{ old('heureDebut') }}" required>
        </div>

        <div class="mb-2">
            <label for="heureFin" class="form-label">Heure fin</label>
            <input type="time" name="heureFin" id="heureFin" class="form-control" value="{{ old('heureFin') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>

     {{-- Liste des plages horaires --}}
    <h2 class="mt-5">Plages horaires enregistrées</h2>

    @if($plages->isEmpty())
        <p>Aucune plage horaire enregistrée.</p>
    @else
        <table class="table table-bordered mt-2">
            <thead>
                <tr>
                    <th>Jour</th>
                    <th>Heure début</th>
                    <th>Heure fin</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plages as $plage)
                <tr>
                    <td>{{ $plage->jour }}</td>
                    <td>{{ \Carbon\Carbon::parse($plage->heureDebut)->format('H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($plage->heureFin)->format('H:i') }}</td>
                    <td>
                        <form action="{{ route('plageHoraires.destroy', $plage->idPlage) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette plage horaire ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
          </div>
        </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
     @include('Admin.AgentAdm.script')
    <!-- End custom js for this page -->
  </body>
</html>