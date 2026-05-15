<?php

namespace App\Http\Controllers;

use App\Models\Assurance;
use App\Models\Type;
use Illuminate\Http\Request;

class AssuranceController extends Controller
{
    public function index(){
        //$assurances = Assurance::all(); //model
        $assurances = Assurance::paginate(5); //model
        return view('assurance.liste', compact('assurances'));
    }

    public function create(){
        $assurance = new Assurance();
        $types = Type::all();
        return view('assurance.add', compact('assurance','types'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'libelle' => 'required|unique:assurances|max:10',
            'montant' => 'required',
            'bonus' => 'required',
            'type_id' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if($request->hasFile('image')){
            $path =  $request->file('image')->store('images','public');
        }
        $validated['image'] = $path;

        Assurance::create($validated);

        /*$assurance = new Assurance();
        $assurance->libelle = $request['libelle'];
        $assurance->montant = $request['montant'];
        $assurance->bonus = $request['bonus'];
        $assurance->type_id = $request['type_id'];
        $assurance->save();*/

        return to_route('assurances')->with('success','Assurance ajoute avec succes');
    }

    public function delete($id){
        $assurance = Assurance::find($id);
        $assurance->delete();
        return to_route('assurances')->with('delete','Assurance supprime avec succes');
    }

    public function edit($id){
        $assurance = Assurance::find($id); //model
        $types = Type::all();
        return view('assurance.add', compact('assurance','types') ); //view
    }

    public function update(Request $request){
        $validated = $request->validate([
            'libelle' => 'required|max:10',
            'montant' => 'required',
            'bonus' => 'required',
        ]);

        $assurance = Assurance::find($request['id']);
        $assurance->libelle = $request['libelle'];
        $assurance->montant = $request['montant'];
        $assurance->bonus = $request['bonus'];
        $assurance->save();

        return to_route('assurances');
    }
}
