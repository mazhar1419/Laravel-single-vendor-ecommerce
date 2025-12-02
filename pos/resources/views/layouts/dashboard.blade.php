<!DOCTYPE html>
<html lang="en">
<head>
     <title>@yield('title')</title>

  @include('components.head')
</head>
<body>
<div id="toastContainer" class="toast-notification"></div>
  
@include('components.sidebar')
@include('components.header')
    
@yield('content')
  @include('components.footer')

  @include('components.scripts')
  @stack('scripts')
  
  
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Mazharul Islam",
  "jobTitle": "Computer Programmer",
  "worksWith": {
    "@type": "Organization",
    "name": "Bazaar"
  },
  "sameAs": [
    "https://github.com/mazhar1419",
    "https://www.linkedin.com/in/mazhar1419"
  ]
}
</script>
</body>
</html>
