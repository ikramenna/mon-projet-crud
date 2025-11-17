<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1> CRUD Gesion des étudiants</h1>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <div class="container text-center">
  <div class="row">
    <div class="col s12"></div>
    <a href="/ajouter" class="btn btn-primary">Ajouter un Etudiant</a>
   <hr> 
   @if (session('status'))
 <div class="alert alert-success"> 
    {{session('status')  }}
 </div>
@endif
    <table class="table">
<thead>
    <tr>
      <th>ID</th>
        <th>Noms</th>
        <th>Prenom</th>
        <th>Classe</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody>
   @php 
   $ide = 1;
  @endphp
    @foreach($etudiants as $etudiant )
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $etudiant->nom }}</td>
        <td>{{ $etudiant->prenom}}</td>
        <td>{{ $etudiant->classe }}</td>
        <td>
            <a href="/update-etudiant/{{ $etudiant->id }}" class="btn btn-info">Update</a>
            <a href="/delete-etudiant/{{ $etudiant->id }}" class="btn btn-danger">Delete</a>
        </td>
    </tr>
    @php
    $ide += 1;
    @endphp
    
    @endforeach
</tbody>

    </table>

  
  
     {{ $etudiants->links() }}
    </div>
</div>  
</div>
</body>
</html>