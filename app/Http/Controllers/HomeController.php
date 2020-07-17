<?php

namespace App\Http\Controllers;

use App\Company;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
    
    // Search businesses method
    public function search(Request $request){

        $search = $request->q;
        $companies = Company::where('title', 'like', '%'. $request->q .'%')
                    ->orWhere('adress', 'like', '%'. $request->q.'%')
                    ->orWhere('postal', 'like', '%'. $request->q.'%')
                    ->orWhere('city', 'like', '%'. $request->q.'%')
                    ->orWhere('state', 'like', '%'. $request->q.'%')
                    ->with('categories')
                    ->orWhereHas('categories', function($query) use ($request){
                            $query->Where('categories.name', 'like', '%'.$request->q.'%');
                    })
                    ->paginate(3)
                    ->appends(request()->query());

        return view('search', compact('companies', 'search'));
    }

    public function detail($title){
        $company = Company::where('title', '=', str_replace('-', ' ', $title))->first();
        
        if($company){
            return view('detail', compact('company'));
        }else{
            session()->flash('message','Business not found!');
            return redirect()->route('site.index');
            
        }
    }
    
}
