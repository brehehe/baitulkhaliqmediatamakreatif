<div>
    <div class="container content-space-t-4 content-space-t-lg-4">
        <div class="w-lg-75 text-center mx-lg-auto">
            <div class="mb-5 mb-md-10">
                <h1 class="display-4">Progress Pembangunan</h1>
                <span class="text-cap">Masjid Baitul Khaliq</span>
            </div>
        </div>
    </div>
    <div class="container content-space-b-lg-2">
        <div class="w-100 mx-lg-auto">
            <ul class="timeline timeline-alt timeline-centered">
                @foreach($progress as $result)
                <li class="timeline-event">
                    <div class="timeline-event-icon bg-primary">
                        <i class="fa-duotone fa-mosque"></i>
                    </div>
                    <div class="timeline-event-block block shadow-lg rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">{{ \Carbon\Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('dddd, DD MMMM Y') }}</h3>
                            <div class="block-options">
                                <div class="timeline-event-time block-options-item fs-sm fw-semibold shadow">
                                    {{ $result->updated_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        <div class="block-content block-content-full">
                            <div class="js-swiper-gallery-main swiper-container mb-2">
                                <div class="swiper-wrapper">
                                    @foreach($result->details as $item)
                                    <div class="swiper-slide">
                                        @if($item->foto)
                                        <img class="w-100 rounded" src="{{ asset('storage/'.$item->foto) }}" alt="{{ $result->created_at }}" style="height: 250px;object-fit: cover;">
                                        @elseif($item->video)
                                        <video class="w-100 rounded" style="height: 250px" controls>
                                            <source src="{{ asset('storage/'.$item->video) }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                                <div class="js-swiper-gallery-button-next swiper-button-next"></div>
                                <div class="js-swiper-gallery-button-prev swiper-button-prev"></div>
                            </div>
                            <div class="js-swiper-gallery-thumbs swiper-container">
                                <div class="swiper-wrapper">
                                    @foreach($result->details as $item)
                                    <div class="swiper-slide">
                                        @if($item->foto)
                                        <img class="w-100 rounded" src="{{ asset('storage/'.$item->foto) }}" alt="{{ $result->created_at }}" style="height: 85px;object-fit: cover;">
                                        @elseif($item->video)
                                        <img class="w-100 rounded" src="{{ asset('assets/images/play.jpg') }}" alt="Video" style="height: 85px;object-fit: cover;">
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <hr>
                            <span style="color: #1e2022 !important">{!! $result->keterangan !!}</span>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    @section('styles')
    <style type="text/css">
    .block {
        margin-bottom: 1.75rem;
        background-color: #fff;
        box-shadow: 0 1px 3px rgba(214, 221, 237, 0.5), 0 1px 2px rgba(214, 221, 237, 0.5);
    }

    .block .block,
    .content-side .block {
        box-shadow: none;
    }

    .block-header {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 1.25rem;
        transition: opacity 0.25s ease-out;
    }

    .block-header.block-header-rtl {
        flex-direction: row-reverse;
    }

    .block-header.block-header-rtl .block-title {
        text-align: right;
    }

    .block-header.block-header-rtl .block-options {
        padding-right: 1.25rem;
        padding-left: 0;
    }

    .block-header-default {
        background-color: #f8f9fc;
    }

    .block-title {
        flex: 1 1 auto;
        min-height: 1.75rem;
        margin: 0;
        font-size: 1rem;
        font-weight: 500;
        line-height: 1.75;
    }

    .block-title .small,
    .block-title small {
        font-size: 0.875rem;
        line-height: 1.375rem;
        color: #6c757d;
    }

    .block-content {
        transition: opacity 0.25s ease-out;
        width: 100%;
        margin: 0 auto;
        padding: 1.25rem 1.25rem 1px;
        overflow-x: visible;
    }

    .block-content>.pull-t,
    .block-content>.pull-y {
        margin-top: -1.25rem;
    }

    .block-content>.pull-b,
    .block-content>.pull-y {
        margin-bottom: -1px;
    }

    .block-content>.pull-r,
    .block-content>.pull-x {
        margin-right: -1.25rem;
    }

    .block-content>.pull-r,
    .block-content>.pull-x {
        margin-left: -1.25rem;
    }

    .block-content>.pull {
        margin: -1.25rem -1.25rem -1px;
    }

    .block-content.block-content-full {
        padding-bottom: 1.25rem;
    }

    .block-content.block-content-full>.pull,
    .block-content.block-content-full>.pull-b,
    .block-content.block-content-full>.pull-y {
        margin-bottom: -1.25rem;
    }

    .block-content .block,
    .block-content .items-push>div,
    .block-content .push,
    .block-content p {
        margin-bottom: 1.25rem;
    }

    .block-content .items-push-2x>div {
        margin-bottom: 2.5rem;
    }

    .block-content .items-push-3x>div {
        margin-bottom: 3.75rem;
    }

    .block-content.block-content-sm {
        padding-top: 0.625rem;
    }

    .block-content.block-content-sm>.pull,
    .block-content.block-content-sm>.pull-t,
    .block-content.block-content-sm>.pull-y {
        margin-top: -0.625rem;
    }

    .block-content.block-content-sm.block-content-full {
        padding-bottom: 0.625rem;
    }

    .block-content.block-content-sm.block-content-full>.pull,
    .block-content.block-content-sm.block-content-full>.pull-b,
    .block-content.block-content-sm.block-content-full>.pull-y {
        margin-bottom: -0.625rem;
    }

    .block.block-bordered {
        border: 1px solid #dfe4f1;
        box-shadow: none;
    }

    .block.block-rounded {
        border-radius: 0.25rem;
    }

    .block.block-rounded>.block-header,
    .block.block-rounded>.nav-tabs {
        border-top-left-radius: 0.2rem;
        border-top-right-radius: 0.2rem;
    }

    .block.block-rounded>.block-header:last-child,
    .block.block-rounded>.nav-tabs:last-child {
        border-bottom-right-radius: 0.2rem;
        border-bottom-left-radius: 0.2rem;
    }

    .block.block-rounded.block-mode-hidden>.block-header.block-header-default {
        border-bottom-right-radius: 0.2rem;
        border-bottom-left-radius: 0.2rem;
    }

    .block.block-rounded>.block-content:first-child {
        border-top-left-radius: 0.2rem;
        border-top-right-radius: 0.2rem;
    }

    .block.block-rounded>.block-content:last-child {
        border-bottom-right-radius: 0.2rem;
        border-bottom-left-radius: 0.2rem;
    }

    .block.block-rounded>.nav-tabs>.nav-item:first-child>.nav-link {
        border-top-left-radius: 0.2rem;
    }

    .block.block-rounded>.nav-tabs>.nav-item:last-child>.nav-link {
        border-top-right-radius: 0.2rem;
    }

    .block.block-themed>.block-header {
        border-bottom: none;
        color: #fff;
        background-color: #0665d0;
    }

    .block.block-themed>.block-header>.block-title {
        color: rgba(255, 255, 255, 0.9);
    }

    .block.block-themed>.block-header>.block-title .small,
    .block.block-themed>.block-header>.block-title small {
        color: rgba(255, 255, 255, 0.7);
    }

    .block.block-transparent {
        background-color: transparent;
        box-shadow: none;
    }

    .block.block-mode-hidden.block-bordered>.block-header {
        border-bottom: none;
    }

    .block.block-mode-hidden>.block-content {
        display: none;
    }

    .block.block-mode-loading {
        position: relative;
        overflow: hidden;
    }

    .block.block-mode-loading::before {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        display: block;
        z-index: 9;
        content: " ";
        background-color: rgba(255, 255, 255, 0.85);
    }

    .block.block-mode-loading::after {
        position: absolute;
        top: 50%;
        left: 50%;
        margin: -1.5rem 0 0 -1.5rem;
        width: 3rem;
        height: 3rem;
        line-height: 3rem;
        color: #0665d0;
        font-family: Simple-Line-Icons;
        font-size: 1.125rem;
        text-align: center;
        z-index: 10;
        content: "\e09a";
        -webkit-animation: fa-spin 1.75s infinite linear;
        animation: fa-spin 1.75s infinite linear;
        border-radius: 1.5rem;
    }

    .block.block-mode-loading.block-mode-hidden::after {
        margin: -1rem 0 0 -1rem;
        width: 2rem;
        height: 2rem;
        line-height: 2rem;
    }

    .block.block-mode-loading.block-mode-loading-dark::before {
        background-color: rgba(0, 0, 0, 0.85);
    }

    .block.block-mode-loading.block-mode-loading-dark::after {
        color: #fff;
    }

    .block.block-mode-loading.block-mode-loading-location::after {
        content: "\e06e";
    }

    .block.block-mode-loading.block-mode-loading-energy::after {
        content: "\e020";
    }

    .block.block-mode-loading.block-mode-loading-refresh::after {
        font-family: "Font Awesome 6 Pro";
        font-weight: 900;
        content: "\f021";
    }

    .block.block-mode-loading.block-mode-loading-sun::after {
        font-family: "Font Awesome 6 Pro";
        font-weight: 900;
        content: "\f185";
    }

    .block.block-mode-loading.block-mode-loading-repeat::after {
        font-family: "Font Awesome 6 Pro";
        font-weight: 900;
        content: "\f01e";
    }

    .block.block-mode-fullscreen {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 1035;
        margin-bottom: 0;
        overflow-y: auto;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
        -webkit-overflow-scrolling: touch;
    }

    .block.block-mode-fullscreen.block-bordered {
        border: none;
    }

    .block.block-mode-fullscreen.block-rounded {
        border-radius: 0;
    }

    .block.block-mode-fullscreen.block-transparent {
        background-color: #fff;
    }

    .block.block-mode-pinned {
        position: fixed;
        right: 0.75rem;
        bottom: 0;
        margin-bottom: 0 !important;
        width: 100%;
        max-width: 300px;
        z-index: 1031;
        box-shadow: 0 0 2rem rgba(0, 0, 0, 0.1);
    }

    .block.block-mode-pinned>.block-content {
        max-height: 250px;
        overflow-y: auto;
    }

    @media (min-width: 576px) {
        .block.block-mode-pinned {
            max-width: 400px;
        }
    }

    a.block {
        display: block;
        color: #343a40;
        font-weight: 400;
        transition: transform 0.15s ease-out, opacity 0.15s ease-out, box-shadow 0.15s ease-out;
    }

    a.block:hover {
        color: #343a40;
        opacity: 0.65;
    }

    a.block:active {
        opacity: 1;
    }

    a.block.block-link-rotate:hover {
        transform: rotate(1deg);
        opacity: 1;
    }

    a.block.block-link-rotate:active {
        transform: rotate(0);
    }

    a.block.block-link-pop:hover {
        box-shadow: 0 0.5rem 2rem #d1d8ea;
        transform: translateY(-2px);
        opacity: 1;
    }

    a.block.block-link-pop:active {
        box-shadow: 0 0.25rem 0.75rem #e9edf5;
        transform: translateY(0);
    }

    a.block.block-link-shadow:hover {
        box-shadow: 0 0 2.25rem #d1d8ea;
        opacity: 1;
    }

    a.block.block-link-shadow:active {
        box-shadow: 0 0 1.125rem #dfe4f1;
    }

    .block.block-fx-shadow {
        box-shadow: 0 0 2.25rem #d1d8ea;
        opacity: 1;
    }

    .block.block-fx-pop {
        box-shadow: 0 0.5rem 2rem #d1d8ea;
        opacity: 1;
    }

    .block.block-fx-rotate-right {
        transform: rotate(1deg);
        opacity: 1;
    }

    .block.block-fx-rotate-left {
        transform: rotate(-1deg);
        opacity: 1;
    }

    .block-options {
        flex: 0 0 auto;
        padding-left: 1.25rem;
    }

    .block-options .block-options-item {
        padding: 0 0.25rem;
        line-height: 1.2;
    }

    .block.block-themed .block-options .block-options-item {
        color: #fff;
    }

    .block-options .block-options-item,
    .block-options .dropdown {
        display: inline-block;
    }

    .block-sticky-options {
        position: relative;
    }

    .block-sticky-options .block-options {
        position: absolute;
        top: 14px;
        right: 1.25rem;
    }

    .block-sticky-options .block-options.block-options-left {
        right: auto;
        left: 1.25rem;
        padding-right: 10px;
        padding-left: 0;
    }

    .btn-block-option {
        display: inline-block;
        padding: 6px 5px;
        line-height: 1;
        color: #0665d0;
        background: 0 0;
        border: none;
        cursor: pointer;
    }

    .btn-block-option.dropdown-toggle:after {
        position: relative;
        top: 2px;
    }

    .btn-block-option .si {
        position: relative;
        top: 1px;
    }

    .btn-block-option:hover {
        text-decoration: none;
        color: #5193de;
    }

    .active>a.btn-block-option,
    .show>button.btn-block-option,
    a.btn-block-option:focus {
        text-decoration: none;
        color: #5193de;
    }

    .btn-block-option:focus {
        outline: 0 !important;
        color: #5193de;
    }

    .btn-block-option:active {
        color: #a8c9ef;
    }

    .block.block-themed .btn-block-option {
        color: #fff;
        opacity: 0.7;
    }

    .block.block-themed .btn-block-option:hover {
        color: #fff;
        opacity: 1;
    }

    .active>a.block.block-themed .btn-block-option,
    .show>button.block.block-themed .btn-block-option,
    a.block.block-themed .btn-block-option:focus {
        color: #fff;
        opacity: 1;
    }

    .block.block-themed .btn-block-option:focus {
        color: #fff;
        opacity: 1;
    }

    .block.block-themed .btn-block-option:active {
        color: #fff;
        opacity: 0.6;
    }

    .timeline {
        position: relative;
        padding: 1rem 0;
        padding-left: 0;
        list-style: none;
    }

    .timeline::before {
        position: absolute;
        top: 0;
        left: 1.375rem;
        height: 100%;
        width: 0.25rem;
        background-color: #dfe4f1;
        content: "";
        border-radius: 0.25rem;
    }

    .timeline-event {
        position: relative;
    }

    .timeline-event:not(:last-child) {
        margin-bottom: 1.75rem;
    }

    .timeline-event-icon {
        position: absolute;
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        border-radius: 1.5rem;
        border: 0.25rem solid #fff;
        z-index: 5;
        box-shadow: 0 0.375rem 1.5rem #d1d8ea;
    }

    .timeline-event-icon::before {
        position: absolute;
        top: 50%;
        right: -0.625rem;
        width: 0;
        height: 0;
        border-top: 0.625rem solid transparent;
        border-bottom: 0.625rem solid transparent;
        border-left: 0.625rem solid #fff;
        content: "";
        transform: translateY(-50%);
    }

    .timeline-event-block {
        margin-left: 4rem;
        margin-bottom: 0 !important;
    }

    @media (min-width: 1200px) {
        .timeline-centered::before {
            left: 50%;
            margin-left: -0.125rem;
        }

        .timeline-centered .timeline-event-icon {
            left: 50%;
            margin-left: -1.5rem;
        }

        .timeline-centered .timeline-event-icon::before {
            right: auto;
            left: -0.625rem;
            border-right: 0.625rem solid #fff;
            border-left: none;
        }

        .timeline-centered .timeline-event-time {
            position: absolute;
            display: inline-block;
            top: 1.5rem;
            left: 50%;
            padding: 0.5rem 0.5rem 0.5rem 2rem;
            width: auto;
            border-radius: 0.25rem;
            background-color: #fff;
            transform: translateY(-50%);
        }

        .timeline-centered .timeline-event-block {
            width: 46%;
            margin-left: 0;
        }

        .timeline-centered .timeline-event:not(:last-child) {
            margin-bottom: 3.5rem;
        }

        .timeline-centered .timeline-event.timeline-event-alt .timeline-event-icon,
        .timeline-centered.timeline-alt .timeline-event:nth-child(even) .timeline-event-icon {
            left: 50%;
            margin-left: -1.5rem;
        }

        .timeline-centered .timeline-event.timeline-event-alt .timeline-event-icon::before,
        .timeline-centered.timeline-alt .timeline-event:nth-child(even) .timeline-event-icon::before {
            right: -0.625rem;
            left: auto;
            border-right: none;
            border-left: 0.625rem solid #fff;
        }

        .timeline-centered .timeline-event.timeline-event-alt .timeline-event-block,
        .timeline-centered.timeline-alt .timeline-event:nth-child(even) .timeline-event-block {
            margin-left: auto;
        }

        .timeline-centered .timeline-event.timeline-event-alt .timeline-event-time,
        .timeline-centered.timeline-alt .timeline-event:nth-child(even) .timeline-event-time {
            padding: 0.5rem 2rem 0.5rem 0.5rem;
            right: 50%;
            left: auto;
            text-align: right;
        }
    }

    </style>
    @endsection
    @push('scripts')
    <script type="text/javascript">
    const myCustomSlider = document.querySelectorAll('.js-swiper-gallery-main');
    const myCustomGalleryThumbs = document.querySelectorAll('.js-swiper-gallery-thumbs');

    for (i = 0; i < myCustomSlider.length; i++) {

        myCustomSlider[i].classList.add('js-swiper-gallery-main-' + i);
        myCustomGalleryThumbs[i].classList.add('js-swiper-gallery-thumbs-' + i);

        var galleryThumbs = new Swiper('.js-swiper-gallery-thumbs-' + i, {
            spaceBetween: 10,
            slidesPerView: 3,
            freeMode: true,
            watchSlidesVisibility: true,
            watchSlidesProgress: true,
        });

        var galleryTop = new Swiper('.js-swiper-gallery-main-' + i, {
            spaceBetween: 10,
            navigation: {
                nextEl: '.js-swiper-gallery-button-next',
                prevEl: '.js-swiper-gallery-button-prev',
            },
            thumbs: {
                swiper: galleryThumbs
            }
        });

    }

    </script>
    @endpush
</div>
