<?php

namespace App\Http\Controllers;

use App\Models\Listing;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\Support\Facades\Session;

class ListingController extends Controller
{
    //

    public function index(){
        return view('listings.index', ['listings' => Listing::latest()->filter(request(['tag', 'search']))->paginate(6)]);
    }

    public function create(){
        return view('listings.create');
    }

    public function store(Request $request){
        $formFields = $request->validate([
            'title' => ['required'],
            'company' => [ValidationRule::unique('listings'), 'required'],
            'location' => 'required',
            'website' => 'required',
            'email' => ['email', 'required' ],
            'tags' => 'required',
            'description' => 'required'
        ]);

        if($request->hasFile('logo')){
            $formFields['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $formFields['user_id'] = auth()->id();

        Listing::create($formFields);

        Session::flash('message', 'Listing Created');

        return redirect('/');
    }


    public function show(Listing $listing){
        if($listing){
            return view('listings.show', ['listing' => $listing]);
        } else {
        abort('404');
        }
    }

    public function edit(Listing $listing){
        return view('listings.edit', ['listing' => $listing]);
    }

    public function update(Request $request, Listing $listing){

        if($listing->user_id != auth()->id()){
            abort(403, 'Unauthorized action');
        }
         $formFields = $request->validate([
            'title' => ['required'],
            'company' => ['required'],
            'location' => 'required',
            'website' => 'required',
            'email' => ['email', 'required' ],
            'tags' => 'required',
            'description' => 'required'
        ]);

        if($request->hasFile('logo')){
            $formFields['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $listing->update($formFields);

        Session::flash('message', 'Listing updated');

        return back();
    }


    public function destroy(Listing $listing){
        $listing->delete();

        return redirect('/')->with('message', 'Listing deleted successfully');
    }


    public function manage(){
        return view('listings.manage', ['listings' => Auth::user()->listings()->get()]);
    }
}
