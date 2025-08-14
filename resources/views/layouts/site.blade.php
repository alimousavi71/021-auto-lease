<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">

<head>
    @include('site.partials.head')
</head>

<body class="body header-fixed">
    <!-- Preloader -->
    <div class="preload preload-container">
        <div class="middle"></div>
    </div>
    <!-- /Preloader -->

    <div id="wrapper">
        <div id="pagee" class="clearfix">
            @include('site.partials.navigation')

            <div class="page-content" style="min-height: 50vh;">
                @yield('content')
            </div>

            @include('site.partials.footer')
        </div>
        <!-- /#page -->
    </div>
    <!-- /#wrapper -->

    @include('site.partials.scripts')
</body>
</html>
