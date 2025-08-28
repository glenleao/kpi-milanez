@extends('eventos.template.layout')
@section('title', 'Comercial 01 ')
@section('content')

  <!-- inicio esq -->
    <div class="col-md-6 border">
		<div class="row g-2 px-3">
			<h1>teste</h1>				
            @include('eventos.modalexpo')
		</div>
	</div>
    <!-- fim esq -->

    <!-- inicio dir -->
    <div class="col-md-6 border">
		<div class="row g-2 px-3">
			
       texto qualquer
				
		</div>
	</div>
    <!-- fim dir -->

@endsection('content')