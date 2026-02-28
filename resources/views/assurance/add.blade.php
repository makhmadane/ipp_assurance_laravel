
@extends('template')
@section('content')
<form action="{{route( $assurance->exists  ? 'updateAssurance' : 'storeAssurance')}}" method="post">
            @csrf
            @method($assurance->exists ? 'put' : 'post')
            <input type="text" name="id" id=""  value="{{$assurance->id}}" hidden=>
            <label>Libelle</label>
            <input type="text" name="libelle" id="" class="form-control"  value="{{$assurance->libelle}}">
            <label>Montant</label>
            <input type="text" name="montant" id="" class="form-control" value="{{$assurance->montant}}">
            <label>Bonus</label>
            <input type="text" name="bonus" id="" class="form-control"  value="{{$assurance->bonus}}">
            <label>Type</label>
            <select name="type_id" class="form-control">
                @foreach($types as $t)
                    <option value="{{$t->id}}">{{$t->libelle}}</option>
                @endforeach
            </select>
            <br>
            <button type="submit" class="btn btn-primary">{{$assurance->exists ? 'Update' : 'Save'}}</button>
        </form>
@endsection
