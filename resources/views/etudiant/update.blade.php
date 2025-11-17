<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container ">
  <div class="row">
    <div class="col s12"></div>
    <h1> Modifier un étudiant </h1>
   <hr> 

@if (session('status'))
 <div class="alert alert-success"> 
    {{session('status')  }}
 </div>
@endif
<ul>
@foreach ($errors->all() as $error )
<li class="alert alert-danger">{{$error}}</li>
</ul>


@endforeach
    <form action="/update/traitement" method="post" class="form--group">
 @csrf
 <input type="text" name="id" style="display: none;" value="{{ $etudiants->id}}">
        <div class="form--group">
    <label for="Nom" >Nom : </label>
    <input type="text" class="form-control" id="Nom" name="nom" value="{{ $etudiants->nom }}">
 
</div>

  <div class="form--group">
    <label for="Prenom" >Prenom : </label>
    <input type="text" class="form-control" id="Prenom" name="prenom" value="{{ $etudiants->prenom }}">
 </div>
  <div class="form--group">
    <label for="Classe" >Classe : </label>
    <input type="text" class="form-control" id="Classe" name="classe"value="{{ $etudiants->classe }}">
 </div>
  <button type="submit" class="btn btn-success">Modifier un étudiant</button>
<br> <br>
<a href="/etudiant" class="btn btn-danger">Revenir à la liste des étudiants</a>
</form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
     
    </div>
    
   
    
  
</div>  
</div>
</body>
</html>