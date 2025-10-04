<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>product</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
     <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container ">
      @yield('productTable')
    </div>


     @if(session('success'))
    <div class="notification-card" id="notif">
        <i class="fas fa-heart"></i>
        <div class="notification-text">
            <h5>{{session('success')}}</h5>
        </div>
    </div>
    {{session(['success' => null])}}
    @endif


@include('scripts.script')

</body>

</html>
