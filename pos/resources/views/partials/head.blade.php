<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<!-- SEO Meta -->
<meta name="description" content="@yield('meta_description', $website->description ?? ($website->name ?? 'Bazaar'))">

<meta name="keywords" content="@yield('meta_keywords', 'bazaar, ecommerce, shopping, online store')">

<!--Author information-->
<meta name="author" content="mazharul islam" />
<link rel="author" href="https://github.com/mazhar1419" />
<link rel="author" href="https://www.linkedin.com/in/mazhar1419" />

<meta name="robots" content="index, follow" />

<!-- Ownership / Organization Info -->
<meta name="owner" content="{{ $website->name ?? 'Bazaar' }}" />
<meta name="copyright" content="© 2025 {{ $website->name ?? 'Bazaar' }} All rights reserved." />


<!-- Favicon -->
<link href="{{ asset('img/favicon.ico') }}" rel="icon" />

<!-- Google Web Fonts -->
<link rel="preconnect" href="https://fonts.gstatic.com" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />

<!-- Libraries Stylesheet -->
<link href="{{ asset('js/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet" />

<!-- Customized Bootstrap Stylesheet -->
<link href="{{ asset('css/style.css') }}" rel="stylesheet" />
