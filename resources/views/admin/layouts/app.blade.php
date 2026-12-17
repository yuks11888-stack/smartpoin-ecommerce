<!doctype html>
<html lang="en" data-bs-theme="dark">

<head>
  @include('admin.layouts.head')
</head>

<body>

  <!--start header-->
  @include('admin.layouts.header')
  <!--end header-->

  <!--start sidebar-->
  @include('admin.layouts.sidebar')
  <!--end sidebar-->

  <!--start main content-->
  <main class="page-wrapper">
    <div class="page-content">
      @yield('content')
    </div>
  </main>
  <!--end main content-->

  <!--start footer-->
  @include('admin.layouts.footer')
  <!--end footer-->

  <!--start overlay-->
  <div class="overlay btn-toggle-menu"></div>
  <!--end overlay-->

  <!--plugins & scripts-->
  @include('admin.layouts.scripts')

</body>

</html>