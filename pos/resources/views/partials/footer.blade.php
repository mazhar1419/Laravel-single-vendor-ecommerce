<!-- Footer Start -->
<div class="container-fluid bg-secondary text-dark mt-5 pt-5">
    <div class="row px-xl-5 pt-5">
        <!-- About + Follow Us -->
        <div class="col-lg-4 col-md-12 mb-5 pr-3 pr-xl-5">
            <a href="/" class="text-decoration-none">
                @if(!empty($website->logo))
                    <img src="{{ asset($website->logo) }}" alt="{{ $website->name ?? 'Logo' }}" class="mb-3" style="max-width:300px;">
                @endif
            </a>
            <p style="text-align: justify;">
                {{ $aboutShort ?? 'Your go-to online store for trendy and quality products. Enjoy seamless shopping with fast delivery and great deals.' }}
            </p>

            <!-- Follow Us (moved here below About) -->
            <div class="mt-4">
                <h5 class="font-weight-bold text-dark mb-3">Follow Us</h5>
                <div class="d-flex">
                    <a href="{{ $website->facebook ?? '#' }}" class="btn btn-outline-dark btn-square mr-2 social-icon">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="{{ $website->twitter ?? '#' }}" class="btn btn-outline-dark btn-square mr-2 social-icon">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="{{ $website->instagram ?? '#' }}" class="btn btn-outline-dark btn-square mr-2 social-icon">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="{{ $website->youtube ?? '#' }}" class="btn btn-outline-dark btn-square social-icon">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Explore + Categories + Newsletter + Ads -->
        <div class="col-lg-8 col-md-12">
            <div class="row">
                <!-- Explore + Categories -->
                <div class="col-md-6 mb-5">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="font-weight-bold text-dark mb-4">Explore</h5>
                            <div class="d-flex flex-column">
                                <a class="text-dark mb-2" href="/"><i class="fa fa-angle-right mr-2"></i>Home</a>
                                <a class="text-dark mb-2" href="/about"><i class="fa fa-angle-right mr-2"></i>About</a>
                                <a class="text-dark mb-2" href="/contact"><i class="fa fa-angle-right mr-2"></i>Contact</a>
                                <a class="text-dark mb-2" href="/terms"><i class="fa fa-angle-right mr-2"></i>Terms</a>
                                <a class="text-dark mb-2" href="/privacy"><i class="fa fa-angle-right mr-2"></i>Privacy</a>
                                <a class="text-dark mb-2" href="/privacy"><i class="fa fa-angle-right mr-2"></i>Product Request</a>
                                <a class="text-dark mb-2" href="/track-order"><i class="fa fa-angle-right mr-2"></i>Track Order</a>
                            </div>
                        </div>

                        <div>
                            <h5 class="font-weight-bold text-dark mb-4">Categories</h5>
                            <ul class="list-unstyled">
                                @foreach ($categories as $category)
                                    <li class="mb-2">
                                        <a href="/product?category={{ $category->id }}" class="text-dark">
                                            <i class="fa fa-angle-right mr-2"></i>{{ $category->category_name }}
                                        </a>
                                        @if ($category->subcategories->isNotEmpty())
                                            <ul class="pl-3 list-unstyled">
                                                @foreach ($category->subcategories as $sub)
                                                    <li>
                                                        <a href="/product?sub_category={{ $sub->id }}" class="text-muted">
                                                            - {{ $sub->sub_category_name }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Newsletter + Ads -->
                <div class="col-md-6 mb-5">
                    <h5 class="font-weight-bold text-dark mb-4">Stay Updated</h5>
                    <form id="newsletterForm">
                        @csrf
                        <div class="form-group">
                            <input type="email" name="email" class="form-control border-0 py-3" placeholder="Enter your email address" required />
                            <small id="newsletterMessage" class="mt-2 d-block"></small>
                        </div>
                        <button class="btn btn-primary btn-block border-0 py-3" type="submit">Subscribe</button>
                    </form>
                    
                    @if($footerAds)

                    <!-- Ads Banner -->
                    <div class="mt-4">
                        <a href="{{ $footerAds->ad2_url ?? '#' }}">
                            <img src="{{ asset($footerAds->ad_banner3) }}" 
                                 alt="Advertisement" 
                                 class="img-fluid rounded shadow">
                        </a>
                    </div>
                    
                    @endif
                </div>
            </div>
        </div>
    </div>

  <!-- Footer Bottom -->
<div class="row border-top border-light mx-xl-5 py-4 pb-5 pb-md-4">
    <div class="col-md-6 px-xl-0 text-center text-md-left mb-3 mb-md-0">
        <p class="mb-md-0 text-dark">
            &copy; <a class="text-dark font-weight-semi-bold" href="/">{{ $website->name ?? 'Bazaar' }}</a>. All Rights Reserved.
        </p>
    </div>
    <div class="col-md-6 px-xl-0 text-center text-md-right">
        <!--<img class="img-fluid" src="img/payments.png" alt="Payment Methods" />-->
    </div>
</div>


<a href="#" class="back-to-top"><i class="fa fa-angle-double-up"></i></a>


<style>
.social-icon {
    transition: transform 0.3s ease;
}
.social-icon:hover {
    transform: scale(1.2);
}
.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    display: none;
    width: 45px;
    height: 45px;
    background-color: var(--primary, #007bff);
    color: #fff;
    border-radius: 50%;
    text-align: center;
    line-height: 45px;
    font-size: 22px;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    transition: background-color 0.3s ease, opacity 0.3s ease;
    z-index: 9999;
}
.back-to-top:hover {
    background-color: var(--primary-hover, #0056b3);
    color: #fff;
    text-decoration: none;
}
.back-to-top.show {
    display: block;
    opacity: 1;
}
/* Footer Bottom - Smaller */
.row.border-top.mx-xl-5.py-4.pb-5.pb-md-4 {
    padding-top: 15px !important;
    padding-bottom: 15px !important;
}

.row.border-top.mx-xl-5.py-4.pb-5.pb-md-4 p {
    font-size: 13px; /* smaller text */
    margin-bottom: 0 !important;
}

.back-to-top {
    width: 40px;
    height: 40px;
    line-height: 40px;
    font-size: 20px;
    bottom: 25px;
    right: 25px;
}

@media (max-width: 768px) {
    .back-to-top {
        bottom: 80px; /* move up above bottom navbar */
    }
}
</style>

<script>
document.getElementById("newsletterForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const form = e.target;
    const email = form.email.value;
    const token = form.querySelector('input[name="_token"]').value;
    const messageEl = document.getElementById("newsletterMessage");

    messageEl.textContent = '';
    messageEl.classList.remove('text-success', 'text-danger');

    fetch("{{ route('newsletter.store') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": token,
            "Accept": "application/json"
        },
        body: JSON.stringify({ email: email })
    })
    .then(res => res.json().then(data => ({ status: res.status, body: data })))
    .then(({ status, body }) => {
        if (status === 200 && body.success) {
            messageEl.classList.add('text-success');
            messageEl.textContent = body.success;
            form.reset();
        } else if (body.error) {
            messageEl.classList.add('text-danger');
            messageEl.textContent = body.error;
        } else if (body.errors) {
            const firstError = Object.values(body.errors)[0][0];
            messageEl.classList.add('text-danger');
            messageEl.textContent = firstError;
        }

        // Clear message after 5 seconds
        setTimeout(() => {
            messageEl.textContent = '';
            messageEl.classList.remove('text-success', 'text-danger');
            form.reset();
        }, 5000);
    })
    .catch(err => {
        console.error(err);
        messageEl.classList.add('text-danger');
        messageEl.textContent = "Something went wrong. Please try again!";
        setTimeout(() => {
            messageEl.textContent = '';
            messageEl.classList.remove('text-success', 'text-danger');
             form.reset();
        }, 5000);
    });
});

</script>


<!-- Product Request Modal -->
<div id="productRequestModal" class="custom-modal">
    <div class="custom-modal-content">
        <span class="custom-close">&times;</span>
        <h5>Product Request</h5>
        <form id="productRequestForm">
            @csrf
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="product_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary">Submit Request</button>
            </div>
            <small id="requestMessage" class="d-block mt-2"></small>
        </form>
    </div>
</div>

<style>
/* Modal styles reused from footer */
.custom-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:10000; justify-content:center; align-items:center; }
.custom-modal-content { background:#fff; padding:20px; border-radius:5px; width:400px; position:relative; }
.custom-close { position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer; }
</style>

<script>
// Open modal when clicking Product Request link
document.querySelectorAll('a[href="/privacy"]').forEach(link => {
    if(link.textContent.trim() === "Product Request"){
        link.addEventListener('click', e => {
            e.preventDefault();
            document.getElementById('productRequestModal').style.display = 'flex';
        });
    }
});

// Close modal
document.querySelectorAll('#productRequestModal .custom-close').forEach(btn => {
    btn.addEventListener('click', () => document.getElementById('productRequestModal').style.display = 'none');
});
window.addEventListener('click', e => { 
    if(e.target === document.getElementById('productRequestModal')) 
        document.getElementById('productRequestModal').style.display = 'none'; 
});

// Submit Product Request Form
document.getElementById('productRequestForm').addEventListener('submit', function(e){
    e.preventDefault();
    const form = this;
    const token = form.querySelector('input[name="_token"]').value;
    const messageEl = document.getElementById('requestMessage');

    messageEl.textContent = '';
    messageEl.classList.remove('text-success','text-danger');

    const formData = {
        name: form.name.value,
        phone: form.phone.value,
        product_name: form.product_name.value,
        description: form.description.value
    };

    fetch("{{ route('product.request') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": token,
            "Accept": "application/json"
        },
        body: JSON.stringify(formData)
    })
    .then(res => res.json().then(data => ({ status: res.status, body: data })))
    .then(({status, body}) => {
        if(status === 200 && body.success){
            messageEl.classList.add('text-success');
            messageEl.textContent = body.success;
            form.reset();
        } else if(body.error) {
            messageEl.classList.add('text-danger');
            messageEl.textContent = body.error;
        } else if(body.errors) {
            const firstError = Object.values(body.errors)[0][0];
            messageEl.classList.add('text-danger');
            messageEl.textContent = firstError;
        }

        // Clear message after 5 sec
        setTimeout(()=>{
            messageEl.textContent='';
            messageEl.classList.remove('text-success','text-danger');
            form.reset();
            document.getElementById('productRequestModal').style.display = 'none';
        },3000);
    })
    .catch(err => {
        console.error(err);
        messageEl.classList.add('text-danger');
        messageEl.textContent = "Something went wrong. Please try again!";
    });
});
</script>
