<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', $website->name ?? 'Bazaar')</title>
    @include('partials.head')
    <style>
        /* Ensure main section has balanced spacing like modern sites */
        .main {
            padding-left: 50px;
            padding-right: 50px;
        }
        @media (min-width: 1200px) {
            .main {
                max-width: 1140px;
                margin: 0 auto;
            }
        }
        @media (min-width: 1400px) {
            .main {
                max-width: 1320px;
                margin: 0 auto;
            }
        }
        @media (max-width: 768px) {
    .main {
        padding-left: 15px;
        padding-right: 15px;
    }
}
    </style>
    
    
    <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "t7xcxvmkga");
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-B6J6TSVT65"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-B6J6TSVT65');
</script>

<!-- Facebook Pixel Base Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', 'YOUR_PIXEL_ID');
fbq('track', 'PageView');
</script>
<noscript>
<img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=YOUR_PIXEL_ID&ev=PageView&noscript=1"/>
</noscript>

<script>
(async function() {
    let token = localStorage.getItem('tracking_token');

    if (!token) {
        // Ask server for a new token + log first page view
        const res = await fetch('/tracking/session', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ url: window.location.href, referrer: document.referrer })
        });
        const data = await res.json();
        if (data.token) {
            localStorage.setItem('tracking_token', data.token);
        }
    } else {
        // Send existing token + log page view
        fetch('/tracking/page-view', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-TRACKING-TOKEN': token
            },
            body: JSON.stringify({ url: window.location.href, referrer: document.referrer })
        });
    }
})();
</script>



</head>
<body>
    <div class="page-wrapper">
        @include('partials.header')

        <div id="toast-container"></div>

        <main class="main">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    @include('partials.scripts')
    @stack('scripts')

    <!-- Attribute Selection Modal -->
    <div class="modal fade" id="attributeModal" tabindex="-1" style="z-index:2000;">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="modalProductName"></h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalProductImg" src="" class="img-fluid mb-2" alt="">
                    <p>Price: <span id="modalPrice"></span> TK</p>
                    <div id="modalAttributes"></div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button id="addToCartWithAttr" class="btn btn-primary" disabled>Add To Cart</button>
                </div>
                <div class="modal-footer justify-content-center">
                    <button id="buyNowWithAttr" class="btn btn-primary" disabled>Buy Now</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast">Item Added!</div>

    <script>
        window.categories = @json($randomProductsSearch->pluck('product_name'));
    </script>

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
