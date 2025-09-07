<main class="main" id="home">
    <div class="hero-banner">
        <div>
            <img src="{{ asset('asset/image/default-img/tamanna-rumee-eD1RNYzzUxc-unsplash.jpg') }}" alt=""
                srcset="">
            <div class="shadow"></div>
        </div>
        <div class="text">
            <h1 class="headline">Belanja Mudah, Cepat, dan Terpercaya</h1>
            <p class="subtext">Temukan produk pilihan dengan harga terbaik hanya di sini.</p>
            <button class="btn-hero-banner"><a href="">Belanja Sekarang</a></button>
        </div>
    </div>
    <div class="populer-product">
        <h1 class="title">Popular Product</h1>
        <div class="slide">
            @for ($i = 0; $i < 5; $i++)
                <div class="card">
                    <div class="img-card">
                        <img src="{{ asset('storage/upload/img-product/gura.jpg') }}" alt="">
                    </div>
                    <div class="product-text">
                        <h1 class="name-product">Jam tangan kece untuk pria</h1>
                        <p class="price">Rp.100.000</p>
                        <div class="rating">
                            <div class="star">
                                <img src="{{ asset('asset/image/icon/icons8-star-48.png') }}" alt="">
                            </div>
                            <div style="display: flex; align-items: center;">
                                <h4 class="">5.0&nbsp;</h4>
                                <h4 class="sell">+ 209 Terjual</h4>
                            </div>
                        </div>
                        <div class="button-basket-and-detail">
                            <button class="btn-basket"><a href=""><i class="bi bi-cart-plus"></i></a></button>
                            <button class="btn-detail"><a href=""><i class="bi bi-search"></i></a></button>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
    <div class="promo-banner">
        <img src="{{ asset('asset/image/default-img/banner-promosi.jpg') }}" alt="">
    </div>
    <div class="recommendation-product">

    </div>
</main>
