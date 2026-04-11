@extends('template')
@section('content')
       <a class="btn btn-success" href="{{route('createAssurance')}}">Add</a>
       <br>

       @if(session('success'))
           <div class="alert alert-success">{{session('success')}}</div>
       @endif

       @if(session('delete'))
           <div class="alert alert-danger">{{session('delete')}}</div>
       @endif

       <table class="table table-striped">
           <tr>
               <td>ID</td>
               <td>libelle</td>
               <td>Montant</td>
               <td>Bonus</td>
               <td>Type</td>
               <td>Options</td>
           </tr>

           @foreach ($assurances as $a)
               <tr>
                   <td>{{$a->id}}</td>
                   <td>{{$a->libelle}}</td>
                   <td>{{$a->montant}}</td>
                   <td>{{$a->bonus}}</td>
                   <td>{{$a->type->libelle}}</td>
                   <td>
                       <form action="{{route('deleteAssurance',[$a->id])}}" method="post">
                           @csrf
                           @method('delete')
                           <button class="btn btn-danger">Delete</button>
                       </form>

                       <a class="btn btn-primary" href="{{route('editAssurance',[$a->id])}}">Update</a>
                   </td>
               </tr>
           @endforeach
       </table>
        {{$assurances->links()}}
@endsection

