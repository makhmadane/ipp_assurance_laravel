@extends('template')

@section('content')
    <a class="btn btn-success" >Add</a>
    <br>
    <table class="table table-striped">
        <tr>
            <td>ID</td>
            <td>libelle</td>
            <td>Options</td>
        </tr>

        @foreach ($types as $t)
            <tr>
                <td>{{$t->id}}</td>
                <td>{{$t->libelle}}</td>

                <td>
                        <button class="btn btn-danger">Delete</button>
                        <button class="btn btn-primary">Update</button>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
