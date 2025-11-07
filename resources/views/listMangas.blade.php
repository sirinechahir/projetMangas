@extends('layouts.master')
<link rel="stylesheet" href="{{ asset('assets/css/mangas.css') }}">
@section('content')
    <h1>{{$titre}}</h1>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Couverture</th>
            <th>Titre</th>
            <th>Genre</th>
            <th>Dessinateur</th>
            <th>Scénariste</th>
            <th>Prix</th>
            <th><i class="bi bi-pencil"></i></th>
            <th><i class="bi bi-trash"></i></th>
        </tr>
        </thead>

        @foreach($mangas as $manga)
        <tr>
            <td>
                <img class="img-thumbnail" src="{{ url('assets/images/'.$manga->couverture) }}">
            </td>
            <td>{{$manga->titre}}</td>
            <td>{{$manga->lib_genre}}</td>
            <td>{{$manga->nom_dessinateur}}</td>
            <td>{{$manga->nom_scenariste}}</td>
            <td>{{$manga->prix}}</td>
            <td>
                <a href="{{route('editManga',$manga->id_manga)}}"><i class="bi bi-pencil"></i></a>
            </td>
            <td>
                <a onclick="return confirm('Supprimer ce manga ?')"
                   href="{{route('removeManga',$manga->id_manga)}}"><i class="bi bi-trash"></i></a>
            </td>
        </tr>
        @endforeach
    </table>
@endsection
