@extends('layouts.app')

@section('content')

<div class="container">
    <h1 class="text-center mb-10 mt-10">Business Finder</h1>    
    <div class="col-md-14 col-md-offset-2">
        <div class="row">
            <div class="col-sm text-right mb-10">
                <a href="{{ route('site.index')}}" class="btn btn-primary btn active" role="button">go back</a>
            </div>
          </div>
        @if($company)
        <div class="event" style="height: auto !important;">
            
            <div class="desc">
                <h3>{{ $company->title }}</h3>
                <div class="social mb-10">
                    <h6><small>in</small> 
                    @foreach ($company->categories as $category)
                        {{ $loop->last ? $category->name : $category->name.',' }}
                    @endforeach                    
                    </h6>
                </div>
                <h3>About</h3>
                <h6>{{ $company->description }}</h6>
                <h6>Adress: {{ $company->adress }} - {{ $company->city }} - {{ $company->state }}, {{ $company->postal }}</h6>
                <h6>Phone: <strong>{{ $company->phone }}</strong></h6>

            </div>
            
        </div>
        @endif
    </div>
</div>
@endsection