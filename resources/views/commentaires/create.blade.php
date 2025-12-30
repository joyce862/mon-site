<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

    <body>
    <div> 
    <form method="POST" action="{{ route('commentaires.store') }}">
         @csrf
        
            <label>Name</label>
            <input type="text" name="Name" class="form-control" value="{{ old('Name', $commentaires->Name ?? '') }}" required>
        
        
    <div>
            <label>Firstname</label>
            <input type="text" name="Firstname" class="form-control" value="{{ old('Firstname', $commentaires->Firstname ?? '') }}" required>
    </div>

    <div>
            <label>comment</label>
    <textarea name="comment" id="comment" value="{{ old('comment', $commentaires->comment ?? '') }}" required></textarea>
        </div>
   
    <button type="submit" class="btn btn-success">Submit</button>
        <a href="{{ route('produits.index') }}" class="btn btn-secondary">Annuler</a>
</form>
</div>
</body>
</html>       

