@extends('eventos.template.layout')
@section('title', 'Cachoeiro Stone Fair')
  @section('content')
  <div class="col-md-4 divcentro">
							<div class="text-center"><img class="img-fluid" src="{{ asset('src/img/cach_logo.png') }}"></div>
			      </div>

						<div class="col-md-8">
							<div class="row gx-2 px-3">

								<div class="card card-shadow mb-2 border-light text-center col-md-6">
             
						      <div class="card-body">
						        <h5 class="font-weight-bold">Faltam <br> 
						        <span class="dias text-black">249</span><br> 
						        dias </h5>
						          <div class="h5 font-weight-bold text-uppercase my-2">Vendas do Dia</div>
						          <h2 class="font-weight-bold text-black">R$ 39.840,00</h2>
						      </div>
						    </div>
			             
								<div class="card card-shadow border-light mb-2 text-center col-md-6">
									    <div class="card-body">
									        <h5 class="font-weight-bold">Faltam <br> 
									        <span class="dias text-black">31</span> <br>
									        dias fim do ciclo</h5>
									        <div class="h5 font-weight-bold text-uppercase my-2">Vendas da Semana</div>
									            <h2 class="font-weight-bold text-black">R$ 46.140,00</h2>
									    </div>
								</div>
								
							</div>
						</div>

					</div>

					

			<div class="container-fluid">
                  
          <div class="card card-shadow border-light mb-2 text-center pt-2">
            <div class="card-body"><h5 class="mb-0">Última venda</h5><hr>
              <h3 class=" ">Portocel</h3></div>  
          </div>
       
      </div>

      <!-- primeira linha -->
       <div class="container-fluid">
          <div class="row g-2">

              <div class="col-md-6">
                <div class="card card-shadow border-light mb-2 text-center py-2">
                  <h5 class="mb-0">Mensal | Venda de Área</h5>
                    <hr>
                    <div class=" h3 mb-0 font-weight-bold text-black">0</div>
                    <div class="progresso-bar p-b-vsf" style="--progress: 0"></div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="card card-shadow border-light mb-2 text-center py-2">
                  <h5 class="mb-0">Anual | Venda de Área</h5>
                  <hr>
                  <div class=" h3 mb-0 font-weight-bold text-black"> 4,40%</div>
                  <div class="progresso-bar p-b-vsf" style="--progress: 4.40"></div>
                </div>
              </div>
              
          </div>
        </div>


        <div class="container-fluid">
          <div class="row g-2">
            <div class="col-md-3"><div class="card card-shadow border-light mb-2 text-center py-1"><p class="mb-0">Merchandising</p><hr>
                              <div class=" h3 mb-0 font-weight-bold text-black"> 10,50%</div>
                              <div class="progresso-bar p-b-vsf" style="--progress: 10.50"></div></div></div>
            <div class="col-md-3"><div class="card card-shadow border-light mb-2 text-center py-1"><p class="mb-0">Acumulado | Venda de Área</p><hr>
                              <div class=" h3 mb-0 font-weight-bold text-black"> 13,72%</div>
                              <div class="progresso-bar p-b-vsf" style="--progress: 13.72"></div></div></div>
            <div class="col-md-3"><div class="card card-shadow border-light mb-2 text-center py-1"><p class="mb-0">Ciclo</p><hr>
                              <div class=" h3 mb-0 font-weight-bold text-black"> 10,22%</div>
                              <div class="progresso-bar p-b-vsf" style="--progress: 10.22"></div></div></div>
            <div class="col-md-3"><div class="card card-shadow border-light mb-2 text-center py-1"><p class="mb-0">Evento (Global)</p><hr>
                              <div class=" h3 mb-0 font-weight-bold text-black"> 14,40%</div>
                              <div class="progresso-bar p-b-vsf" style="--progress: 14.40"></div></div></div>

          </div>

          @endsection('content')