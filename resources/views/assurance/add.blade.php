
@extends('template')
@section('content')


<form action="{{route( $assurance->exists  ? 'updateAssurance' : 'storeAssurance')}}" method="post" enctype="multipart/form-data">
            @csrf
            @method($assurance->exists ? 'put' : 'post')
            <input type="text" name="id" id=""  value="{{$assurance->id}}" hidden=>
            <label for="image">Image:</label>
            <input type="file" name="image" id="image" class="form-control">
            <label>Libelle</label>
            <input type="text" name="libelle" id="" class="form-control @error('libelle') is-invalid @enderror"  value="{{$assurance->exists ? $assurance->libelle : old('libelle')}}">
            @error('libelle')
            <div class="text text-danger">{{ $message }}</div>
            @enderror
            <label>Montant</label>
            <input type="text" name="montant" id="" class="form-control @error('montant') is-invalid @enderror" value="{{$assurance->exists ? $assurance->montant : old('montant')}}">
            @error('montant')
            <div class="text text-danger">{{ $message }}</div>
            @enderror
            <label>Bonus</label>
            <input type="text" name="bonus" id="" class="form-control @error('bonus') is-invalid @enderror"  value="{{$assurance->exists ? $assurance->bonus : old('bonus')}}">
            @error('bonus')
            <div class="text text-danger">{{ $message }}</div>
            @enderror
            <label>Type</label>
            <select name="type_id" class="form-control">
                <option value="">Selectionner une valeur</option>
                @foreach($types as $t)
                    <option {{old('type_id') == $t->id ? 'selected' : ''}} {{$assurance->type_id == $t->id ? 'selected' : ''}} value="{{$t->id}}">{{$t->libelle}}</option>
                @endforeach
            </select>
            @error('type_id')
            <div class="text text-danger">{{ $message }}</div>
            @enderror
            <br>
            <button type="submit" class="btn btn-primary">{{$assurance->exists ? 'Update' : 'Save'}}</button>
        </form>
@endsection
