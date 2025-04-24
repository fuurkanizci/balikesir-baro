@extends('layouts.layout')

@section('content')
    @if ($banners->isNotEmpty())
        <section id="home">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">

                    @foreach ($banners as $banner)
                        <div class="swiper-slide">
                            <div class="content">
                                <p class="banner-title select-disable fw-lighter">{{ $banner->title }}</p>
                                <p class="banner-subtitle select-disable">{{ $banner->sub_title }}</p>
                                <div class="fade-up-effect mobil-buttons">
                                    <a href="#contact" class="button-1 ">İLETİŞİM</a>
                                    <a href="#menu" class="button-2">MENÜ</a>
                                </div>
                            </div>
                            <img class="select-disable" src="{{ $banner->getFirstMediaUrl('logo') }}" alt="Slide 1">
                        </div>
                    @endforeach
                    <!-- Slide 2 -->
                </div>
                <!-- Navigation Buttons -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>
    @endif
    @if ($features->isNotEmpty())
        <section id="features">
            <!-- Content After Slider -->
            <div class="featured-contents container">

                @foreach ($features as $feature)
                    <div class="custom-flex ">
                        <div class="custom-group">
                            <div class="custom-image-container">
                                <div class="popup-gallery">
                                    <a href='{{ $feature->getFirstMediaUrl('logo') }}' class="project-gallery">
                                        <img src="{{ $feature->getFirstMediaUrl('logo') }}">
                                    </a>
                                    <div class="icon-overlay">
                                        <i class="fa-regular fa-image icon-borders image-link"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="featured-contents-descriptions">
                                <div class="custom-links">
                                    <div class="custom-tags">
                                        <p class="text-white fs-6">
                                            {{ $feature->title }}
                                        </p>
                                    </div>
                                </div>
                                <div class="custom-title">
                                    {{ $feature->description }}
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>


        </section>
    @endif
    @if ($aboutUs)
        <section id="about-us">
            <div class="chef-area container-fluid">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-6 p-0 m-0">
                        <div class="chef-picture image-link">
                            <img src="{{ $aboutUs->getFirstMediaUrl('logo') }}" class="custom-image " alt="asda    Image">
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-6 p-0 m-0">
                        <div class="chef-description">
                            <div class="chef-area-title">{{ $aboutUs->title }}</div>
                            <div class="chef-area-subtitle">{{ $aboutUs->sub_title }}</div>
                            <div class="orange-line"></div>
                            <p>{{ $aboutUs->description }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    @endif
    @if ($todaysSpecials->isNotEmpty())
        <!-- değiştirilen yer -->
        <section id="todays-special">
            <div class="parallax parallax-1">
                <div class="container">
                    <div class="text-center mt-4">
                        <h1 class="text-uppercase">Günün Özel Tatları</h1>
                        <h3 class="italic-font-style">Taze ve Lezzetli</h3>
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="orange-line"></div>
                        </div>
                    </div>

                    <div class="row">
                        @foreach ($todaysSpecials as $todaysSpecial)
                            <div class="col-sm-12 col-md-6 col-lg-3  ">
                                <div class="d-flex flex-column justify-content-center align-items-center text-center">
                                    <div class="custom-image-container image-link">
                                        <div class="popup-gallery h-100">
                                            <a href='{{ $todaysSpecial->getFirstMediaUrl('logo') }}'
                                                class="project-gallery">
                                                <img src="{{ $todaysSpecial->getFirstMediaUrl('logo') }}"
                                                    class="custom-image " alt="Custom Image">
                                            </a>
                                            <div class="icon-overlay">
                                                <i class="fa-regular fa-image icon-borders image-link"></i>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="menu-1-settings">
                                        <p>{{ $todaysSpecial->food_name }}</p>
                                        <hr>
                                        <h6 class="">{{ $todaysSpecial->price }}₺</h6>
                                    </div>
                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>
    @endif
    @if ($categories->isNotEmpty())
        @if ($products->isNotEmpty())
            <section id="menu">
                <div class="container container-padding-bottom ">
                    <div class="text-center mt-4">
                        <h1 class="text-uppercase">Menümüz</h1>
                        <h3 class="italic-font-style">Sağlıklı & Lezzetli</h3>
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="orange-line"></div>
                        </div>
                    </div>


                    <ul class="nav nav-pills nav-tab-settings mb-5 gap-2" id="categories-tab" role="tablist">
                        @foreach ($categories as $key => $category)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $key == 0 ? 'active' : '' }} nav-tab-buttons"
                                    id="tab-{{ $category->id }}" data-bs-toggle="pill"
                                    data-bs-target="#content-{{ $category->id }}" type="button" role="tab"
                                    aria-controls="content-{{ $category->id }}"
                                    aria-selected="{{ $key == 0 ? 'true' : 'false' }}">
                                    {{ $category->name }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                    <div class="deneme">
                        <div class="tab-content" id="pills-tabContent">
                            @foreach ($categories as $key => $category)
                                <div class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}"
                                    id="content-{{ $category->id }}" role="tabpanel"
                                    aria-labelledby="tab-{{ $category->id }}">
                                    <div class="row">
                                        @foreach ($products->where('category_id', $category->id) as $product)
                                            <div class="d-flex flex-row menu-items col-sm-12 col-md-6 col-lg-6">
                                                <div class="popup-gallery h-100">
                                                    <a href="{{ $product->getFirstMediaUrl('logo') }}"
                                                        class="project-gallery">
                                                        <img src="{{ $product->getFirstMediaUrl('logo') }}  "
                                                            class="custom-image" alt="{{ $product->name }}">
                                                    </a>
                                                </div>
                                                <div class="d-flex flex-column justify-content-between">
                                                    <div>
                                                        <h4 class="text-white">{{ $product->title }}</h4>
                                                        <div>
                                                            <p class="service-text">{{ $product->description }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <h6>{{ $product->price }}₺</h6>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif
    @if ($contactNumber)
    <section id="contact">


        <div class="parallax parallax-2">
            <div class="container">
                <div class="justify-content-center row ">
                    <div id="contactForm" class="contact-form col-sm-12 col-md-9 col-lg-9 col-xl-5">
                        @csrf
                        <div class="text-center">
                            <div class="contact-title-area">
                                <h2 class="">{{ $contactNumber->title }}</h2>
                                <h3 class="italic-font-style">{{ $contactNumber->sub_title }}</h3>
                                <div class="d-flex justify-content-center align-items-center">
                                    <div class="orange-line"></div>
                                </div>
                            </div>
                        </div>
                        <div class="gap-2 contact-number-area"><a
                                class="fs-4 text-white align-items-center d-flex justify-content-center"
                                href="tel:{{ $contactNumber->number }}"><i class="fa-solid fa-phone me-2"></i>{{ $contactNumber->number }}</a>
                        </div>
                        {{--                        <div class="form-settings"> --}}
                        {{--                            <div> --}}
                        {{--                                <div class="form-group mb-4"> --}}
                        {{--                                    <label for="name_surname">İsim Soyisim</label> --}}
                        {{--                                    <input type="text" class="form-control mt-1" id="name_surname" --}}
                        {{--                                        name="name_surname"> --}}
                        {{--                                </div> --}}
                        {{--                                <div class="form-group mb-4"> --}}
                        {{--                                    <label for="mail">E-Mail</label> --}}
                        {{--                                    <input type="email" class="form-control mt-1" id="mail" name="mail"> --}}
                        {{--                                </div> --}}
                        {{--                                <div class="form-group mb-4"> --}}
                        {{--                                    <label for="subject">Konu</label> --}}
                        {{--                                    <input type="text" class="form-control mt-1" id="subject" name="subject"> --}}
                        {{--                                </div> --}}
                        {{--                                <div class="form-group mb-4"> --}}
                        {{--                                    <label for="message">Mesajınız</label> --}}
                        {{--                                    <textarea class="w-100" rows="5" id="message" name="message"></textarea> --}}
                        {{--                                </div> --}}
                        {{--                            </div> --}}

                        {{--                            <div class="text-center mt-2"> --}}
                        {{--                                <button name="submit" type="submit" class="btn btn-primary btn-settings">Gönder --}}
                        {{--                                </button> --}}
                        {{--                            </div> --}}
                        {{--                        </div> --}}
                    </div>
                    {{--                    <script> --}}
                    {{--                        window.addEventListener('DOMContentLoaded', () => { --}}
                    {{--                            let $contactForm = $("form#contactForm"); --}}

                    {{--                            $contactForm.on("submit", function(e) { --}}
                    {{--                                e.preventDefault(); --}}
                    {{--                                $contactForm.find("button[type=submit]").attr("disabled", "disabled"); --}}

                    {{--                                $.ajax({ --}}
                    {{--                                    url: '{{ route('admin.contacts.store') }}', // Route'u kendi URL'nizle değiştirin --}}
                    {{--                                    method: 'POST', --}}
                    {{--                                    data: $contactForm.serialize(), --}}
                    {{--                                    success: function(response) { --}}
                    {{--                                        // Başarı mesajı --}}
                    {{--                                        Swal.fire({ --}}
                    {{--                                            icon: 'success', --}}
                    {{--                                            title: 'Başarılı!', --}}
                    {{--                                            text: 'Mesajınız başarıyla gönderildi.', --}}
                    {{--                                            confirmButtonColor: '#3085d6', --}}
                    {{--                                            confirmButtonText: 'Tamam' --}}
                    {{--                                        }).then(() => { --}}
                    {{--                                            location.reload(); // Sayfa yenilenir --}}
                    {{--                                        }); --}}
                    {{--                                    }, --}}
                    {{--                                    error: function(e) { --}}
                    {{--                                        $contactForm.find("button[type=submit]").removeAttr("disabled"); --}}

                    {{--                                        // Genel hata mesajı --}}
                    {{--                                        Swal.fire({ --}}
                    {{--                                            icon: 'error', --}}
                    {{--                                            title: 'Bir Hata Oluştu!', --}}
                    {{--                                            text: 'İşlem sırasında bir hata meydana geldi. Lütfen tekrar deneyin.', --}}
                    {{--                                            confirmButtonColor: '#d33', --}}
                    {{--                                            confirmButtonText: 'Tamam' --}}
                    {{--                                        }); --}}

                    {{--                                        // Hata mesajlarını kontrol et ve kullanıcıya göster --}}
                    {{--                                        if (e.responseJSON && e.responseJSON.errors) { --}}
                    {{--                                            let errorMessages = []; --}}
                    {{--                                            let firstErrorField = null; --}}

                    {{--                                            // Her form elemanını tek tek kontrol et --}}
                    {{--                                            $.each(e.responseJSON.errors, function(field, message) { --}}
                    {{--                                                let errorMessage = ''; --}}

                    {{--                                                // Alan adına göre özelleştirilmiş hata mesajları --}}
                    {{--                                                switch (field) { --}}
                    {{--                                                    case 'name_surname': --}}
                    {{--                                                        errorMessage = --}}
                    {{--                                                            'Lütfen geçerli bir isim ve soyisim girin.'; --}}
                    {{--                                                        break; --}}
                    {{--                                                    case 'mail': --}}
                    {{--                                                        errorMessage = --}}
                    {{--                                                            'E-posta adresi geçerli olmalıdır.'; --}}
                    {{--                                                        break; --}}
                    {{--                                                    case 'subject': --}}
                    {{--                                                        errorMessage = 'Konu alanı boş bırakılamaz.'; --}}
                    {{--                                                        break; --}}
                    {{--                                                    case 'message': --}}
                    {{--                                                        errorMessage = 'Mesaj alanı boş bırakılamaz.'; --}}
                    {{--                                                        break; --}}
                    {{--                                                    default: --}}
                    {{--                                                        errorMessage = field.charAt(0).toUpperCase() + --}}
                    {{--                                                            field.slice(1) + ' alanı: ' + message; --}}
                    {{--                                                } --}}

                    {{--                                                errorMessages.push(errorMessage); --}}

                    {{--                                                // İlk hata mesajını belirle ve yalnızca onu göster --}}
                    {{--                                                if (!firstErrorField) { --}}
                    {{--                                                    firstErrorField = field; --}}
                    {{--                                                } --}}
                    {{--                                            }); --}}

                    {{--                                            // İlk hata mesajını göstermek için --}}
                    {{--                                            if (firstErrorField) { --}}
                    {{--                                                Swal.fire({ --}}
                    {{--                                                    icon: 'error', --}}
                    {{--                                                    title: 'Form Hatası!', --}}
                    {{--                                                    text: errorMessages[ --}}
                    {{--                                                        0], // Sadece ilk hata mesajını göster --}}
                    {{--                                                    confirmButtonColor: '#d33', --}}
                    {{--                                                    confirmButtonText: 'Tamam' --}}
                    {{--                                                }).then(() => { --}}
                    {{--                                                    // İlk hatalı alana odaklanma işlemi --}}
                    {{--                                                    $("#" + firstErrorField).focus(); --}}
                    {{--                                                }); --}}
                    {{--                                            } --}}
                    {{--                                        } --}}

                    {{--                                        // Varsayılan Ajax hata callback fonksiyonunu çağır --}}
                    {{--                                        if (typeof ajaxDefaultErrorCallback === 'function') { --}}
                    {{--                                            ajaxDefaultErrorCallback(e); --}}
                    {{--                                        } --}}
                    {{--                                    } --}}
                    {{--                                }); --}}
                    {{--                            }); --}}
                    {{--                        }); --}}
                    {{--                    </script> --}}


                </div>
            </div>
        </div>
    </section>
    @endif
    @if ($events->isNotEmpty())
        <section id="events">
            <div class="container events-slider">
                <div class="text-center mt-4">
                    <h1 class="">ETKİNLİKLERİMİZ</h1>
                    <h3 class="italic-font-style">Eğlence ve Afiyetle</h3>
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="orange-line"></div>
                    </div>
                </div>
            </div>
            <div class="swiper mySwiper1 container events-slider">
                <div class="swiper-wrapper">
                    @foreach ($events as $event)
                        <div class="swiper-slide">
                            <div class="d-flex flex-column">
                                <div class="custom-image-container image-link">
                                    <div class="popup-gallery h-100">
                                        <a href='{{ $event->getFirstMediaUrl('logo') }}' class="project-gallery">
                                            <img src="{{ $event->getFirstMediaUrl('logo') }}" class="custom-image "
                                                alt="Custom Image">
                                        </a>
                                        <div class="icon-overlay">
                                            <i class="fa-regular fa-image icon-borders image-link"></i>
                                        </div>
                                    </div>
                                </div>
                                <a href="" class="text-start select-disable">{{ $event->title }}</a>
                                <div class="d-flex flex-row gap-4 select-disable">
                                    <div class="d-flex flex-row"><i
                                            class="fa-solid fa-calendar-days events-icons-settings"></i>
                                        <p class="icons-description">
                                            {{ $event->date ? date('d-m-Y', strtotime($event->date)) : '-' }}</p>
                                    </div>
                                    <div class="d-flex flex-row"><i class="fa-solid fa-clock events-icons-settings"></i>
                                        <p class="icons-description">
                                            {{ $event->start_time ? date('H:i', strtotime($event->start_time)) : '-' }}-{{ $event->end_time ? date('H:i', strtotime($event->end_time)) : '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                // Time inputlarındaki saniyeleri kaldırmak için
                                const timeInputs = document.querySelectorAll('input[type="time"]');

                                timeInputs.forEach(input => {
                                    input.addEventListener('input', function() {
                                        // Kullanıcı zaman seçtiğinde saniyeleri kaldır
                                        let value = input.value;
                                        let timeParts = value.split(':'); // Saat ve dakikayı ayır
                                        if (timeParts.length > 1) {
                                            // Eğer saniyeler varsa, saniyeyi kes
                                            input.value = `${timeParts[0]}:${timeParts[1]}`;
                                        }
                                    });
                                });
                            });
                        </script>
                    @endforeach
                </div>
            </div>
        </section>
    @endif



    @if ($companyDatas->isNotEmpty())
        <div class="counter-settings d-flex justify-content-center align-items-center">
            <div class="container">
                <div class="counter-contents">
                    <div class="row text-center">
                        @foreach ($companyDatas as $companyData)
                            <div class="col-md-3 ">
                                <div class="card">
                                    <div id="counter1" class="counter slow" data-count="{{ $companyData->number }}">0
                                    </div>
                                    <p class="fs-6">{{ $companyData->content }}</p>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
