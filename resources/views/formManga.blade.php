@extends("layouts.master")

@section('content')

    <form method="POST" action="{{route('validManga')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" name="id" value="{{$manga->id_manga}}">

        <h1>@if ($manga->id_manga) Modification @else Ajout @endif d'un Manga</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3"><strong>Titre :</strong> </label>
                <div class="col-md-6">
                    <input type="text" name="titre" value="{{$manga->titre}}" class="form-control @error('titre') border-danger @enderror">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3"><strong>Genre : </strong></label>
                <div class="col-md-6">
                    <select class="form-select @error('genre') border-danger @enderror" name="genre">
                        <option value="" >Sélectionnez un genre</option>
                        @foreach($genres as $genre)
                            <option value="{{$genre->id_genre}}" @if ($manga->id_genre==$genre->id_genre) selected @endif>
                                {{$genre->lib_genre}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3"><strong>Dessinateur : </strong></label>
                <div class="col-md-6">
                    <select class="form-select @error('dessinateur') border-danger @enderror" name="dessinateur">
                        <option value="" disabled selected>Sélectionnez un Dessinateur</option>
                        @foreach($dessinateurs as $dessinateur)
                            <option value="{{$dessinateur->id_dessinateur}}" @if ($manga->id_dessinateur==$dessinateur->id_dessinateur)  selected @endif>
                                {{$dessinateur->nom_dessinateur.' '. $dessinateur->prenom_dessinateur}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3"><strong>Scénariste :</strong> </label>
                <div class="col-md-6">
                    <select class="form-select @error('scenariste') border-danger @enderror" name="scenariste">
                        <option value="" disabled selected>Sélectionnez un Scénariste</option>
                        @foreach($scenaristes as $scenariste)
                            <option value="{{$scenariste->id_scenariste}}" @if ($manga->id_scenariste==$scenariste->id_scenariste)  selected @endif>
                                {{$scenariste->nom_scenariste.' '. $scenariste->prenom_scenariste}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3"><strong>Prix : </strong></label>
                <div class="col-md-3">
                    <input type="number" step="0.01" name="prix" value="{{$manga->prix}}" class="form-control  @error('prix') border-danger @enderror">
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3"><strong>Couverture :</strong> </label>
                <div class="col-md-6">
                    <input type="hidden" name="MAX_FILE_SIZE" value="204800">
                    <input type="file" accept="image/*" name="couv" class="form-control">

                </div>
            </div>

            <hr>
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary"
                            onclick="if (confirm('Annuler la saisie ?')) window.location='{{ url('/') }}'; ">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </form>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
