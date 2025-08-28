<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
     <img src="{{ asset('src/img/logo-mm-dash.png') }}" class="img-fluid px-3">
   <!--  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button> -->
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{route('eventos.index')}}">Eventos</a></li>
    <li class="breadcrumb-item active" aria-current="page">@yield('title')</li>
  </ol>
</nav>
    
  </div>
</nav>