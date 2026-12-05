<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    public function create(){
        return view('properties.create');
    }
    public function store(Request $request){
        $request->validate([
            'title'=>'required|max:255',
            'description'=>'required',
            'location'=>'required|max:255',
            'price'=>'required|numeric|min:0',
            'contact_number'=>'required|digits_between:10,20',
            'property_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $imagePath = null;
        if($request->hasFile('property_image')){
            $imagePath = $request->file('property_image')
            ->store('property_images','public');
        }

        Property::create([
            'user_id'=>auth()->id(),
            'title'=> $request->title,
            'description'=> $request->description,
            'location'=> $request->location,
            'price'=> $request->price,
            'contact_number'=> $request->contact_number,
            'property_image'=>$imagePath,
        ]);
        return redirect('/properties/create');
    }

    public function index(){
        $properties = Property::with('user')->get();
        return view('properties.index',compact('properties'));
    }

    public function myProperties(){
        $properties = Property::where('user_id',auth()->id())->get();
        return view('properties.my-properties',compact('properties'));
    }

    public function edit(Property $property){
        if($property->user_id !== auth()->id()){
            abort(403);
        }
        return view('properties.edit',compact('property'));
    }

    public function update(Request $request,Property $property
    ){
        if($property->user_id !== auth()->id()){
            abort(403);
        }
         $request->validate([
            'title'=>'required|max:255',
            'description'=>'required',
            'location'=>'required|max:255',
            'price'=>'required|numeric|min:0',
            'contact_number'=>'required|digits_between:10,20',
            'property_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

         $imagePath = $property->property_image;;
        if($request->hasFile('property_image')){
            $imagePath = $request->file('property_image')
            ->store('property_images','public');
        }

        $property->update([
            'title'=> $request->title,
            'description'=> $request->description,
            'location'=> $request->location,
            'price'=> $request->price,
            'contact_number'=> $request->contact_number,
            'property_image'=>$imagePath,
        ]);
        return redirect('/my-properties');
    }

    public function destroy(Property $property){
        if($property->user_id !== auth()->id()){
            abort(403);
        }
        $property->delete();
        return redirect('/my-properties');
    }

}
