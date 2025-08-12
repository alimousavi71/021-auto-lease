<meta charset="utf-8">
<title>{{ isset($pageTitle) ? $pageTitle . ' - ' . $siteTitle : $siteTitle }}</title>

<meta name="description" content="{{ isset($pageDescription) ? $pageDescription : $siteDescription }}">
@if($siteKeywords)
<meta name="keywords" content="{{ $siteKeywords }}">
@endif
<meta name="author" content="{{ $siteTitle }}">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:title" content="{{ isset($pageTitle) ? $pageTitle . ' - ' . $siteTitle : $siteTitle }}">
<meta property="og:description" content="{{ isset($pageDescription) ? $pageDescription : $siteDescription }}">
@if($sitePreviewLink)
<meta property="og:image" content="{{ $sitePreviewLink }}">
@endif

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:title" content="{{ isset($pageTitle) ? $pageTitle . ' - ' . $siteTitle : $siteTitle }}">
<meta property="twitter:description" content="{{ isset($pageDescription) ? $pageDescription : $siteDescription }}">
@if($sitePreviewLink)
<meta property="twitter:image" content="{{ $sitePreviewLink }}">
@endif

<link rel="stylesheet" href="{{ asset('assets/font-awesome/css/all.min.css') }}">
<link rel="stylesheet" href="https://sibforms.com/forms/end-form/build/sib-styles.css">
<link rel="stylesheet" href="{{ asset('assets/css/styles.css?v=' . time()) }}">
<link rel="stylesheet" href="{{ asset('assets/css/ai.css?v=' . time()) }}">

<!-- Favicon and Touch Icons -->
<link rel="shortcut icon" href="{{ asset('assets/images/logo/Favicon.png') }}">
<link rel="apple-touch-icon-precomposed" href="{{ asset('assets/images/logo/Favicon.png') }}">
