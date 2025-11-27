@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    <table class="table table-striped-columns">
                        <thead>
                            <tr>
                              <th scope="col">#</th>
                              <th scope="col">@lang('Carta')</th>
                              <th scope="col">@lang('Força')</th>
                              <th scope="col">@lang('Velocidade')</th>
                              <th scope="col">@lang('Técnica')</th>
                              <th scope="col">@lang('Defesa')</th>
                              <th scope="col">@lang('Ativa?')</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach ($cards as $card )
                            <tr>
                                <th scope="row"><img height="150"
                                     src="{{ asset('storage/' .$card->filepath) }}" 
                                     alt=""> 
                                </th>

                                <td>{{ $card->name}}</td>
                                <td>{{ $card->streght}}</td>
                                <td>{{ $card->speed}}</td>
                                <td>{{ $card->technique}}</td>
                                <td>{{ $card->defense}}</td>
                                <td>{{ $card->active? 'Sim' : 'Não'}}</td>
                              </tr>
                            @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
