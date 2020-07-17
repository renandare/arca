@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-10 mt-10">Business Finder Admin</h1>    
    <div class="col-md-14 col-md-offset-2">
        @forelse ($companies as $company)
        @if ($loop->first)
        <div class="row">
            <div class="col-sm pull-left"><h3>Businesses</h3></div>
            <div class="col-sm text-right mb-10">
                <a href="{{ route('admin.create')}}" class="btn btn-primary btn active" role="button">add business</a>
            </div>
          </div>
          @if (Session::has ('message') ) 
          <div class="row" style="margin-top: 10px;">
          
          <div class="alert alert-success col-md-12 col-md-offset-4  alert-dismissible shadow fadeOut" role="alert">
              <a href="#" class="close" data-dismiss="alert" arial-label="close">&times;</a>
              {{ Session::get('message')}}
          </div>
          
          </div>
          @endif   
        @endif
        <div class="event">
            <div class="desc">
                <h3><a href="{{ route('admin.edit', $company->id)}}"> {{ $company->title }}</a></h3>
            </div>
            <div class="date pull-right">
                <div class="day">{{ $company->id }}</div>
            </div>
        </div>
        @empty
        
        @endforelse
        <div class="row">
            <div class="col-11 d-flex justify-content-center text-center">
                {{ $companies->links() }}
            </div>
        </div>
    </div>
</div>
@endsection