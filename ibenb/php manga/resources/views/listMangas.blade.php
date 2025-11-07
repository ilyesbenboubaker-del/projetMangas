@extends('layouts.master')

@section('content')
    <h1></h1>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Couverture</th>
            <th>Titre</th>
            <th>Genre</th>
            <th>Désinnateur</th>
            <th>Scénariste</th>
            <th>Prix</th>
            <th><i class="bi bi-pencil"></i></th>
            <th><i class="bi bi-trash"></i></th>


        </tr>
        </thead>
@foreach($mangas as $manga)


        <tr>
            <td>
                <img class="img-thumbnail" src="{{ url('/assets/images/'.$manga->couverture) }}">
            </td>
            <td>
                {{$manga->titre}}
            </td>
            <td>
                {{$manga->lib_genre}}
            </td>
            <td>
                {{$manga->nom_dessinateur}}
            </td>
            <td>
                {{$manga->nom_scenariste}}
            </td>
            <td>
                {{$manga->prix}}
            </td>

            <td>
                <a href="{{url('/')}}"><i class="bi"></i></a>
            </td>
            <td>
                <a onclick="return confirm('Supprimer ce manga ?')"
                   href="{{url('/')}}"><i class="bi"></i></a>
            </td>
        </tr>
        @endforeach

    </table>
@endsection
