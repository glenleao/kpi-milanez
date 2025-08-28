<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="{{ asset('src/css/mm-new-dash.css') }}">
	

	<title>@yield('title')</title>
</head>
<body class="bg-dash">

<!-- navbar -->
	 @include('eventos.partials.menu')
    <!-- fim nav -->

	<div class="container-fluid  py-4">
        <div class="row g-2">

        	@yield('content')

         
		</div>
	</div>


    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  </body>
</html>