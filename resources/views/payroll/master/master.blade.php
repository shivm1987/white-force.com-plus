<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <title>Star Admin2</title>
    <!-- plugins:css -->
        @include('payroll.master.header')
  </head>
  <body class="with-welcome-text sidebar-icon-only">
    <div class="container-scroller">
        @include('payroll.master.navbar')
        <div class="container-fluid page-body-wrapper">
            @include('payroll.master.sidebar')
            @yield('css')
            @yield('content')
        </div>
    </div>
    <!-- container-scroller -->
    @include('payroll.master.script')
  </body>

  
</html>
