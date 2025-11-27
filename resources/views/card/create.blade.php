@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    <form enctype = "multipart/form-data" method="POST">
                        @csrf
                        <h1>Create Post</h1>
 
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                     @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                          <label for="name" class="form-label">
                            @lang('Nome da Carta')</label>
                          <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}">
                        </div>

                        <div class="mb-3">
                            <label for="strength" class="form-label">
                              @lang('Força')</label>
                            <input type="number" class="form-control" id="strength" name="strength" value="{{ old('strenght') }}">
                          </div>

                          <div class="mb-3">
                            <label for="speed" class="form-label">
                              @lang('Velocidade')</label>
                            <input type="number" class="form-control" id="speed" name="speed" value="{{ old('speed') }}">
                          </div>

                          <div class="mb-3">
                            <label for="technique" class="form-label">
                              @lang('Técnica')</label>
                            <input type="number" class="form-control" id="technique" name="technique" value="{{ old('technique') }}">
                          </div>

                          <div class="mb-3">
                            <label for="defense" class="form-label">
                              @lang('Defesa')</label>
                            <input type="number" class="form-control" id="defense" name="defense" value="{{ old('defense') }}">
                          </div>

                          <div class="mb-3">
                            <label for="File" class="form-label">Imagem da Carta</label>
                            <input class="form-control" type="file" id="formFile" name="file" value="{{ old('file') }}">
                          </div>
                          
                          <button type="submit" class="btn btn-primary">Salvar</button>
                      </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection