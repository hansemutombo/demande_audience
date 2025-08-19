<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
     @include('Admin.GouvAdmin.css')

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
     @include('Admin.GouvAdmin.slidebar')
      <!-- partial -->
      @include('Admin.GouvAdmin.header')
        <!-- partial -->

        <div class="main-panel">
          <div class="content-wrapper">

            <div class="div_center">
                <h2 class="h2_font">Demande d'audiences Acceptées</h2>
                @if(session()->has('success'))
                    <div class="alert alert-success">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                        {{ session()->get('success') }}</div>
                @endif
            
              <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Nom</th>
                          <th>Prénom</th>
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
                    <button 
                        class="btn btn-primary btn-sm btn-planifier" 
                        data-id="{{ $demande->id_demande }}"
                        data-nom="{{ $demande->nom }}"
                        data-prenom="{{ $demande->prenom }}">
                        Planifier audience
                    </button>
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
          </div>
        </div>

        <!-- Modal -->
<div class="modal fade" id="planifierModal" tabindex="-1" aria-labelledby="planifierModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('audiences.store') }}">
        @csrf
        <input type="hidden" name="id_demande" id="id_demande">

        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="planifierModalLabel">Planifier Audience</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Date Audience</label>
                    <input type="date" name="dateAudience" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Heure</label>
                    <input type="time" name="heure" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Lieu</label>
                    <input type="text" name="lieu" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
              <label>Plage horaire</label>
              <select name="idPlage" class="form-control" required>
                  <option value="">-- Sélectionner --</option>
                  @foreach($plages as $plage)
                      <option value="{{ $plage->idPlage }}">
                          {{ $plage->jour }} - {{ \Carbon\Carbon::parse($plage->heureDebut)->format('H:i') }} 
                          à {{ \Carbon\Carbon::parse($plage->HeureFin)->format('H:i') }}
                      </option>
                  @endforeach
              </select>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success">Enregistrer</button>
            </div>
            
        </div>
    </form>
  </div>
</div>

 <!-- script javascript -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.btn-planifier');
    buttons.forEach(btn => {
        btn.addEventListener('click', function () {
            let id = this.dataset.id;
            document.getElementById('id_demande').value = id;
            new bootstrap.Modal(document.getElementById('planifierModal')).show();
        });
    });
});
</script>


    <!-- container-scroller -->
    <!-- plugins:js -->
     @include('Admin.GouvAdmin.script')
    <!-- End custom js for this page -->
  </body>
</html>