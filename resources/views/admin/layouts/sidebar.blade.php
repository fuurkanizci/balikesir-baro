<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}">
        <div class="col-12 col-md-4 text-center order-1 order-md-2 text-white">
            {{--                <a class="navbar-brand logo-stngs text-center" href="#"> --}}
            {{--                    <img src="{{ $companyData->getFirstMediaUrl('logo') }}" alt=""> --}}
            {{--                </a> --}}

            <a class="navbar-brand logo-stngs" href="{{ route('admin.dashboard') }}">
                <h4 class="mt-4">BALIKESİR BARO</h4>
                <h6 style="font-size: 12px;">RESTORANT VE KAFE</h6>
            </a>
        </div>
    </a>
    <div class="sidebar-nav">
        <ul class="nav flex-column accordion accordion-flush">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.banners.index') }}">
                    <i class="fa-solid fa-person-chalkboard"></i>
                    <span>{{ __('Banner') }}</span>
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.features.index') }}">
                    <i class="fa-sharp-duotone fa-solid fa-star"></i>
                    <span>{{ __('Öne Çıkan Paylaşımlar') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="{{ route('admin.aboutUs.index') }}">
                    <i class="fa-regular fa-address-card"></i>
                    <span>{{ __('Hakkımızda') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="{{ route('admin.todaysSpecials.index') }}">
                    <i class="fa-solid fa-bowl-food"></i>
                    <span>{{ __('Günün Özel Tatları') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="{{ route('admin.categories.index') }}">
                    <i class="fa-solid fa-list"></i>
                    <span>{{ __('Ürün Kategorileri') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="{{ route('admin.products.index') }}">
                    <i class="fa-solid fa-utensils"></i>
                    <span>{{ __('Ürünler') }}</span>
                </a>
            </li>
            {{--            <li class="nav-item"> --}}
            {{--                <a class="nav-link mt-2" href="{{ route('admin.contacts.index') }}"> --}}
            {{--                    <i class="fa-regular fa-message"></i> --}}
            {{--                    <span>{{ __('İletişim') }}</span> --}}
            {{--                </a> --}}
            {{--            </li> --}}
            <li class="nav-item">
                <a class="nav-link mt-2" href="{{ route('admin.events.index') }}">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>{{ __('Etkinlikler') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="{{ route('admin.companyDatas.index') }}">
                    <i class="fa-solid fa-calculator"></i>
                    <span>{{ __('Site Kontrol') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="{{ route('admin.socialMedias.index') }}">
                    <i class="fa-solid fa-square-share-nodes"></i>
                    <span>{{ __('Sosyal Medyalar') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link mt-2" href="{{ route('admin.contactNumbers.index') }}">
                    <i class="fa-solid fa-phone"></i>
                    <span>{{ __('İletişim Numarası') }}</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
