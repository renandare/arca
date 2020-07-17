@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="text-center mb-10 mt-10">Business Finder Admin</h1>    
    <div class="col-md-14 col-md-offset-2">
      @if (Session::has ('message') ) 
      <div class="row" style="margin-top: 10px;">
      <div class="alert alert-success col-md-12 col-md-offset-4  alert-dismissible shadow fadeOut" role="alert">
          <a href="#" class="close" data-dismiss="alert" arial-label="close">&times;</a>
          {{ Session::get('message')}}
      </div>
      </div>
      @endif   
         @if(isset($company))
            <form class="form-horizontal" role="form"  method="POST" action="{{ route('admin.update', $company->id) }}">
          @else
              <form class="form-horizontal" role="form"  method="POST" action="{{ route('admin.store') }}">
          @endif
            {{ csrf_field() }}
            <input type="hidden" name="_method" value="{{ isset($company) ? 'PUT' : 'POST' }}">
              <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" class="form-control" placeholder="" required value="{{ isset($company) ? $company->title : old('title') }}" >
              </div>
              <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" name="phone" class="form-control" placeholder="" required value="{{ isset($company) ? $company->phone : old('phone') }}" >
              </div>
              <div class="form-group">
                <label for="adress">Adress</label>
                <input type="text" name="adress" class="form-control" placeholder="" required value="{{ isset($company) ? $company->adress : old('adress') }}" >
              </div>
              <div class="form-group">
                <label for="postal">Zipcode</label>
                <input type="text" name="postal" class="form-control" placeholder="" required value="{{ isset($company) ? $company->postal : old('postal') }}" >
              </div>
              <div class="form-group">
                <label for="city">City</label>
                <select name="city" class="form-control" required>
                    <option value="">City</option>
                    <option value="Botucatu" @if (isset($company) && $company->city == 'Botucatu'  ) { {{ 'selected' }} } @endif>Botucatu</option>
                    <option value="Bauru" @if (isset($company) && $company->city == 'Bauru'  ) { {{ 'selected' }} } @endif>Bauru</option>
                    <option value="Belo Horizonte" @if (isset($company) && $company->city == 'Belo Horizonte'  ) { {{ 'selected' }} } @endif>Belo Horizonte</option>
                    <option value="Florianópolis" @if (isset($company) && $company->city == 'Florianópolis'  ) { {{ 'selected' }} } @endif>Florianópolis</option>
                    <option value="Vilhena" @if (isset($company) && $company->city == 'Vilhena'  ) { {{ 'selected' }} } @endif>Vilhena</option>
                    <option value="Curitiba" @if (isset($company) && $company->city == 'Curitiba'  ) { {{ 'selected' }} } @endif>Curitiba</option>
                </select>              
            </div>
              <div class="form-group">
                <label for="name">State</label>
                <select name="state" class="form-control" required>
                    <option value="">State</option>
                    <option value="SP" @if (isset($company) && $company->state == 'SP'  ) { {{ 'selected' }} } @endif>SP</option>
                    <option value="MG" @if (isset($company) && $company->state == 'MG'  ) { {{ 'selected' }} } @endif>MG</option>
                    <option value="SC" @if (isset($company) && $company->state == 'SC'  ) { {{ 'selected' }} } @endif>SC</option>
                    <option value="RO" @if (isset($company) && $company->state == 'RO'  ) { {{ 'selected' }} } @endif>RO</option>
                    <option value="PR" @if (isset($company) && $company->state == 'PR'  ) { {{ 'selected' }} } @endif>PR</option>
                </select>
              </div>
              <div class="form-group">
                <label for="name">Description</label>
                <textarea  name="description" class="form-control" placeholder="" required value="{{ old('description') }}" required>{{ isset($company) ? $company->description : old('description') }}</textarea>
              </div>
              <div class="form-group">
                <label>Category</label>
                @foreach ($categories as $category)
                  <div class="checkbox">
                    <input type="checkbox" name="category[]" value="{{ $category->id }}" @if ( isset($company) && $company->categories->find($category->id ) ) { {{ 'checked' }} } @endif>  {{ $category->name }}
                  </div>
                @endforeach
              </div>
              <hr />
              <input type="submit" class="btn btn-primary" value="{{ isset($company) ? 'Alterar' : 'Cadastrar'  }}">
              <a class="btn btn-bold btn-link" href="{{ route('admin.index') }}">Cancelar</a>
        </form>
    </div>
</div>
@endsection