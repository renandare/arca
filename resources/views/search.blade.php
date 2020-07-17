@extends('layouts.app')

@section('content')

<div class="container">
    <div class="col-md-14 col-md-offset-2">
        @forelse ($companies as $company)
        @if($loop->first)
        <h1 class="text-center mb-10 mt-10">Business Finder</h1>    
        <div class="row">
            <div class="col-sm pull-left"><h3>Results for "{{$search}}"</h3></div>
            <div class="col-sm text-right mb-10">
                <a href="{{ route('site.index')}}" class="btn btn-primary btn active" role="button">go back</a>
            </div>
          </div>
        @endif
        <div class="event">
            <div class="img">
                <img alt="Event Image"src="https://img.stpu.com.br/?img=https://s3.amazonaws.com/pu-mgr/default/a0R0f000010ZDNXEA4/5c001711e4b00010cfa42363.jpg&w=800&h=800" />
            </div>
            <div class="desc">
                <h3><a href="{{ route('site.detail', str_slug($company->title) ) }}"> {{ $company->title }}</a></h3>
                <div class="social ">
                    <h6>{{ $company->adress }} - {{ $company->postal }}</h6>
                    <h6>{{ $company->city }}/{{ $company->state }} - <strong>{{ $company->phone }}</strong></h6>
                    @foreach ($company->categories as $category)
                        @if($loop->first)
                        <h5><small>in</small> 
                        @endif
                        {{ $loop->last ? $category->name : $category->name.',' }}
                    @endforeach                    
                    </h5>
                </div>
            </div>
            <div class="date pull-right">
                <div class="day">{{ $loop->index+1 }}</div>
            </div>
        </div>
        @empty
          
          <div id="notfound">
            <div class="notfound">
                <h2>Oopps!</h2>
                <p>The page you are looking for might have been removed or no registers were found.</p>
                <a href="{{ route('site.index')}}">Go To Homepage</a>
                </div>
            </div>
        @endforelse
        <div class="row">
            <div class="col-11 d-flex justify-content-center text-center">
                {{ $companies->links() }}
            </div>
        </div>
    </div>
</div>
@endsection