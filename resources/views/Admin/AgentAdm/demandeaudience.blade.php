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
                <h2 class="h2_font">Liste de demandes d'audience</h2>
                 @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                 @endif

                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Nom</th>
                          <th>Prénom</th>
                          <th>Email</th>
                          <th>Téléphone</th>
                          <th>Type</th>
                          <th>Objet</th>
                          <th>Code Suivi</th>
                          <th>Pièce jointe</th> <!-- Nouvelle colonne -->
                          <th>Statut</th>
                          <th>Action</th>
                    </tr>
                    <tbody>
                       @foreach($demandes as $demande)
                <tr>
                    <td>{{ $demande->nom }}</td>
                    <td>{{ $demande->prenom }}</td>
                    <td>{{ $demande->email }}</td>
                    <td>{{ $demande->telephone }}</td>
                    <td>{{ $demande->type_audience }}</td>
                    <td>{{ $demande->objet }}</td>
                    <td>{{ $demande->code_suivi }}</td>
                      <td>
                    @if($demande->piece_jointe)
                          @if(Str::endsWith($demande->piece_jointe, ['.jpg','.jpeg','.png']))
                              <a href="{{ asset('pieces_jointes/' . $demande->piece_jointe) }}" target="_blank">
                              <img src="{{ asset('pieces_jointes/' . $demande->piece_jointe) }}" width="200"></a>
                          @elseif(Str::endsWith($demande->piece_jointe, '.pdf'))
                              <a href="{{ asset('pieces_jointes/' . $demande->piece_jointe) }}" target="_blank">Voir le PDF</a>
                          @endif
                      @endif
                </td>

                <td>
                    <strong class="{{ $demande->statut == 'Acceptée' ? 'text-success' : ($demande->statut == 'Refusée' ? 'text-danger' : 'text-warning') }}">
                        {{ $demande->statut }}
                    </strong>
                </td>

                <td>
                    @if($demande->statut == 'En attente')
                        <form action="{{ route('demandes.updateStatut', $demande->id_demande) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <input type="hidden" name="statut" value="Acceptée">
                            <button class="btn btn-success btn-sm">Accepter</button>
                        </form>

                        <form action="{{ route('demandes.updateStatut', $demande->id_demande) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <input type="hidden" name="statut" value="Refusée">
                            <button class="btn btn-danger btn-sm">Refuser</button>
                        </form>
                    @else
                        <em>N/A</em>
                    @endif
                </td>
            </tr>
        @endforeach

        
    </tbody>
</table>
<br>
            </div>
            <div>
{{$demandes->links('pagination::Bootstrap-5')}}
            </div>
            

          </div>
        </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
     @include('Admin.AgentAdm.script')
    <!-- End custom js for this page -->
  </body>
</html>