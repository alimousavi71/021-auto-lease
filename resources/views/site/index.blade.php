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

            @include('site.partials.slider')

            @include('site.partials.listing-widget')

            @include('site.partials.services-section')

            @include('site.partials.testimonials-section')

            @include('site.partials.footer')
        </div>
        <!-- /#page -->
    </div>
    <!-- /#wrapper -->

    <!-- Go Top Button -->
    <div class="progress-wrap active-progress">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
                style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 286.138;">
            </path>
        </svg>
    </div>
    <!-- /Go Top Button -->

    @include('site.partials.scripts')
</body>
</html>
