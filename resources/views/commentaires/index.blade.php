
<div class="container mt-4">
    <h2 class="mb-4">Liste des commentaires</h2>

    <a href="{{ route('produits.index') }}" class="btn btn-primary mb-3">➕ Voir les produits</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
               <!-- <th>ID</th> -->
                <th>Name</th>
                <th>Firstname</th>
                <th>comment</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commentaires as $commentaires)
                <tr>
                    
                    <td>{{ $commentaires->Name }}</td>
                    <td>{{ $commentaires->Firstname }}</td>
                    <td>{{ $commentaires->comment }}</td>
                </tr> 
                   
            @endforeach
        </tbody>
    </table>
</div>

