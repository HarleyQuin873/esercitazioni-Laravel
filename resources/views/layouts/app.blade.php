<!DOCTYPE html>
<html lang="en">
@include('partials.head', ['pageTitle' => $pageTitle, 'metaTitle' => $metaTitle])

<body>
 

  <div>
    @yield('content')
  </div>

   

  @include('partials.menu')
  
</body>
</html>