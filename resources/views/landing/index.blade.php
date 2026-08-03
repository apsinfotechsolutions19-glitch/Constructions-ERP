@extends('landing.layouts.app')

@section('title', 'APS ERP')

@section('content')
<main class="main-area fix">

       <!-- slider-area -->
       <section class="slider__area-two">
        <div class="swiper slider-active-two">
            <div class="swiper-wrapper">
                <div class="swiper-slide slider__bg-two" data-background="{{ asset('landing/assets/img/slider/h3_slider_bg01.jpg') }}">
                    <div class="container">
                        <div class="row justify-content-end">
                            <div class="col-xl-7 col-lg-7">
                                <div class="slider__content-two">
                                    <span class="sub-title">Construction ERP for project teams</span>
                                    <h2 class="title">Manage every project from request to handover</h2>
                                    <div class="slider__btn">
                                        <a href="#" class="btn btn-two">View ERP Modules <img src="{{ asset('landing/assets/img/icons/right_arrow.svg') }}" alt=""  class="injectable"></a>
                                        <a href="http://www.youtube.com/watch?v=1iIZeIy7TqM" class="btn popup-video">Watch Workflow <i class=" renova-play"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slider__shape" data-background="{{ asset('landing/assets/img/slider/slider_shape.png') }}"></div>
                </div>
                <div class="swiper-slide slider__bg-two" data-background="{{ asset('landing/assets/img/slider/h3_slider_bg02.jpg') }}">
                    <div class="container">
                        <div class="row justify-content-end">
                            <div class="col-xl-7 col-lg-7">
                                <div class="slider__content-two">
                                    <span class="sub-title">Approvals, budgets, and site progress</span>
                                    <h2 class="title">Keep construction work moving with clear stages</h2>
                                    <div class="slider__btn">
                                        <a href="#" class="btn btn-two">View ERP Modules <img src="{{ asset('landing/assets/img/icons/right_arrow.svg') }}" alt=""  class="injectable"></a>
                                        <a href="http://www.youtube.com/watch?v=1iIZeIy7TqM" class="btn popup-video">Watch Workflow <i class=" renova-play"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slider__shape" data-background="{{ asset('landing/assets/img/slider/slider_shape.png') }}"></div>
                </div>
                <div class="swiper-slide slider__bg-two" data-background="{{ asset('landing/assets/img/slider/h3_slider_bg03.jpg') }}">
                    <div class="container">
                        <div class="row justify-content-end">
                            <div class="col-xl-7 col-lg-7">
                                <div class="slider__content-two">
                                    <span class="sub-title">Procurement and warehouse visibility</span>
                                    <h2 class="title">Track purchase orders, GRN, and site inventory</h2>
                                    <div class="slider__btn">
                                        <a href="#" class="btn btn-two">View ERP Modules <img src="{{ asset('landing/assets/img/icons/right_arrow.svg') }}" alt=""  class="injectable"></a>
                                        <a href="http://www.youtube.com/watch?v=1iIZeIy7TqM" class="btn popup-video">Watch Workflow <i class=" renova-play"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slider__shape" data-background="{{ asset('landing/assets/img/slider/slider_shape.png') }}"></div>
                </div>
                <div class="swiper-slide slider__bg-two" data-background="{{ asset('landing/assets/img/slider/h3_slider_bg04.jpg') }}">
                    <div class="container">
                        <div class="row justify-content-end">
                            <div class="col-xl-7 col-lg-7">
                                <div class="slider__content-two">
                                    <span class="sub-title">Reports for every project stage</span>
                                    <h2 class="title">Export project status, costs, and completion records</h2>
                                    <div class="slider__btn">
                                        <a href="#" class="btn btn-two">View ERP Modules <img src="{{ asset('landing/assets/img/icons/right_arrow.svg') }}" alt=""  class="injectable"></a>
                                        <a href="http://www.youtube.com/watch?v=1iIZeIy7TqM" class="btn popup-video">Watch Workflow <i class=" renova-play"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="slider__shape" data-background="{{ asset('landing/assets/img/slider/slider_shape.png') }}"></div>
                </div>
            </div>
            <div class="slider__nav">
                <button class="slider-button-prev"><img src="{{ asset('landing/assets/img/icons/long_left_arrow.svg') }}" alt="" class="injectable"></button>
                <button class="slider-button-next"><img src="{{ asset('landing/assets/img/icons/long_right_arrow.svg') }}" alt="" class="injectable"></button>
            </div>
        </div>
       </section>
       <!-- slider-area-end -->

 

       <!-- features-area -->
       <section class="features__area-two grey-bg-two section-pt-120 section-pb-95">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="section__title section__title-three text-center mb-60">
                            <span class="sub-title">ERP Features</span>
                            <h2 class="title">Core tools your construction team uses every day</h2>
                        </div>
                    </div>
                </div>
                <div class="row gutter-24">
                    <div class="col-lg-8">
                        <div class="features__item-two shine__animate-item">
                            <div class="features__thumb-two shine__animate-link">
                                <img src="{{ asset('landing/assets/img/images/features_img01.jpg') }}" alt="img">
                            </div>
                            <div class="features__content-two">
                                <h2 class="title">Role-based workflow for every construction stage</h2>
                                <ul class="list-wrap">
                                    <li>Site Engineer Requests</li>
                                    <li>Manager and Finance Approvals</li>
                                    <li>Procurement to Completion Tracking</li>
                                </ul>
                                <a href="#" class="btn btn-two">Contact Support<img src="{{ asset('landing/assets/img/icons/right_arrow.svg') }}" alt="" class="injectable"></a>
                            </div>
                        </div>
                        <div class="row gutter-24">
                            <div class="col-md-6">
                                <div class="features__item-three">
                                    <div class="features__content-three">
                                        <h2 class="title">Control Project Budgets</h2>
                                    </div>
                                    <div class="features__thumb-three">
                                        <img src="{{ asset('landing/assets/img/images/features_img02.jpg') }}" alt="img">
                                        <div class="features__icon-two">
                                            <a href="#"><i class="renova-right-arrow"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="features__item-three">
                                    <div class="features__content-three">
                                        <h2 class="title">Connect Site Teams</h2>
                                    </div>
                                    <div class="features__thumb-three">
                                        <img src="{{ asset('landing/assets/img/images/features_img03.jpg') }}" alt="img">
                                        <div class="features__icon-three">
                                            <i class="renova-light"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="features__item-three">
                            <div class="features__content-three">
                                <h2 class="title">Audit Ready Records</h2>
                            </div>
                            <div class="features__thumb-three features__thumb-four">
                                <img src="{{ asset('landing/assets/img/images/features_img04.jpg') }}" alt="img">
                                <div class="features__icon-three">
                                    <i class="renova-bright"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       </section>
       <!-- features-area-end -->

       <!-- services-area -->
       <section class="services__area-three section-pt-120 section-pb-95">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="section__title section__title-three text-center mb-60">
                            <span class="sub-title">ERP Modules</span>
                            <h2 class="title">Construction workflows covered in one platform</h2>
                        </div>
                    </div>
                </div>
                <div class="row gutter-24 justify-content-center">
                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="services__item-two shine__animate-item">
                            <div class="services__thumb-two">
                                <a href="#" class="shine__animate-link">
                                    <img src="{{ asset('landing/assets/img/services/services_img01.jpg') }}" alt="img">
                                </a>
                            </div>
                            <div class="services__content-two services__content-six">
                                <h4 class="title"><a href="#">Project Requests</a></h4>
                                <p>Create site requests with location, cost, materials, and documents.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="services__item-two shine__animate-item">
                            <div class="services__thumb-two">
                                <a href="#" class="shine__animate-link">
                                    <img src="{{ asset('landing/assets/img/services/services_img02.jpg') }}" alt="img">
                                </a>
                            </div>
                            <div class="services__content-two services__content-six">
                                <h4 class="title"><a href="#">Budget Control</a></h4>
                                <p>Approve budgets, advances, expense heads, and cost variances.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                        <div class="services__item-two shine__animate-item">
                            <div class="services__thumb-two">
                                <a href="#" class="shine__animate-link">
                                    <img src="{{ asset('landing/assets/img/services/services_img03.jpg') }}" alt="img">
                                </a>
                            </div>
                            <div class="services__content-two services__content-six">
                                <h4 class="title"><a href="#">Procurement</a></h4>
                                <p>Manage vendors, purchase orders, taxes, totals, and delivery status.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="800">
                        <div class="services__item-two shine__animate-item">
                            <div class="services__thumb-two">
                                <a href="#" class="shine__animate-link">
                                    <img src="{{ asset('landing/assets/img/services/services_img04.jpg') }}" alt="img">
                                </a>
                            </div>
                            <div class="services__content-two services__content-six">
                                <h4 class="title"><a href="#">Warehouse and GRN</a></h4>
                                <p>Record received goods, accepted quantities, rejections, and inventory.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       </section>
       <!-- services-area-end -->

       <!-- about-area -->
       <section class="about__area-five grey-bg-two section-py-120">
            <div class="container">
                <div class="row gutter-24 align-items-center justify-content-center">
                    <div class="col-lg-6 col-md-9">
                        <div class="about__img-wrap-five">
                            <img src="{{ asset('landing/assets/img/images/h3_about_img01.jpg') }}" alt="img" class="wow img-custom-anim-right animated" data-wow-duration="1.5s" data-wow-delay="0.2s">
                            <img src="{{ asset('landing/assets/img/images/h3_about_img02.jpg') }}" alt="img" class="wow img-custom-anim-left animated" data-wow-duration="1.5s" data-wow-delay="0.4s">
                            <img src="{{ asset('landing/assets/img/images/h3_about_img03.jpg') }}" alt="img" class="wow img-custom-anim-top animated" data-wow-duration="1.5s" data-wow-delay="0.6s">
                            <div class="experience__box-two wow img-custom-anim-top animated" data-wow-duration="1.5s" data-wow-delay="0.8s">
                                <h2 class="title">25</h2>
                                <span>ERP <br> Modules</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about__content-five">
                            <div class="section__title section__title-three mb-30">
                                <span class="sub-title">About APS ERP</span>
                                <h2 class="title">Construction project control from one dashboard</h2>
                            </div>
                            <p>APS ERP helps construction businesses manage customers, project requests, approvals, budgets, procurement, warehouse receipts, daily site progress, completion reports, and audit history without losing stage-wise control.</p>
                            <ul class="list-wrap banner__list-box">
                                <li><i class="fas fa-check"></i>Stage-wise approvals for every project</li>
                                <li><i class="fas fa-check"></i>Procurement, warehouse, and site teams connected</li>
                                <li><i class="fas fa-check"></i>Excel and PDF reports for management review</li>
                            </ul>
                            <div class="about__content-bottom about__content-bottom-two">
                                <div class="about__customer-box">
                                    <ul class="list-wrap customer">
                                        <li><img src="{{ asset('landing/assets/img/images/author01.png') }}" alt="img"></li>
                                        <li><img src="{{ asset('landing/assets/img/images/author02.png') }}" alt="img"></li>
                                        <li><img src="{{ asset('landing/assets/img/images/author03.png') }}" alt="img"></li>
                                        <li><img src="{{ asset('landing/assets/img/images/author04.png') }}" alt="img"></li>
                                    </ul>
                                    <h4 class="title">Role Based Users</h4>
                                </div>
                                <a href="#" class="btn btn-two">More About APS ERP<img src="{{ asset('landing/assets/img/icons/right_arrow.svg') }}" alt="" class="injectable"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       </section>
       <!-- about-area-end -->

       <!-- work-area -->
        <section class="work__area-two section-pt-120 section-pb-90">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-7 col-lg-8">
                        <div class="section__title section__title-three text-center white-title mb-60">
                            <span class="sub-title">Workflow That Matches Your Project</span>
                            <h2 class="title">Move work through clear approvals and execution stages</h2>
                        </div>
                    </div>
                </div>
                <div class="work__item-wrap">
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="work__item">
                                <div class="work__icon">
                                    <i class="renova-note"></i>
                                    <span class="number">01</span>
                                </div>
                                <div class="work__content-two">
                                    <h4 class="title"><a href="#">Site Request</a></h4>
                                    <p>Site engineers submit project details, materials, cost, and documents.</p>
                                    <a href="#" class="link-btn">Learn More <i class="renova-right-arrow-2"></i></a>
                                </div>
                                <div class="work__arrow">
                                    <img src="{{ asset('landing/assets/img/icons/right_arrow02.svg') }}" alt="" class="injectable">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="work__item">
                                <div class="work__icon">
                                    <i class="renova-construction"></i>
                                    <span class="number">02</span>
                                </div>
                                <div class="work__content-two">
                                    <h4 class="title"><a href="#">Approvals</a></h4>
                                    <p>Project and finance managers approve scope, budget, and next stages.</p>
                                    <a href="#" class="link-btn">Learn More <i class="renova-right-arrow-2"></i></a>
                                </div>
                                <div class="work__arrow">
                                    <img src="{{ asset('landing/assets/img/icons/right_arrow02.svg') }}" alt="" class="injectable">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="work__item">
                                <div class="work__icon">
                                    <i class="renova-unity"></i>
                                    <span class="number">03</span>
                                </div>
                                <div class="work__content-two">
                                    <h4 class="title"><a href="#">Procurement</a></h4>
                                    <p>Purchase orders are created, delivered, inspected, and moved to stock.</p>
                                    <a href="#" class="link-btn">Learn More <i class="renova-right-arrow-2"></i></a>
                                </div>
                                <div class="work__arrow">
                                    <img src="{{ asset('landing/assets/img/icons/right_arrow02.svg') }}" alt="" class="injectable">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="work__item">
                                <div class="work__icon">
                                    <i class="renova-rocket-2"></i>
                                    <span class="number">04</span>
                                </div>
                                <div class="work__content-two">
                                    <h4 class="title"><a href="#">Completion</a></h4>
                                    <p>Site progress, expenses, milestones, and handover reports are recorded.</p>
                                    <a href="#" class="link-btn">Learn More <i class="renova-right-arrow-2"></i></a>
                                </div>
                                <div class="work__arrow">
                                    <img src="{{ asset('landing/assets/img/icons/right_arrow02.svg') }}" alt="" class="injectable">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- work-area-end -->

        <!-- project-area -->
        <section class="project__area section-pb-95">
            <div class="container-fliud">
                <div class="project__item-wrap">
                    <div class="row gx-0">
                        <div class="col-lg-3 col-sm-6">
                            <div class="project__item-three shine__animate-item">
                                <div class="project__content-three">
                                    <h5 class="title"><a href="#">Commercial Projects</a></h5>
                                </div>
                                <div class="project__thumb-three">
                                    <a href="#" class="shine__animate-link"><img src="{{ asset('landing/assets/img/project/inner_project01.jpg') }}" alt="img"></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="project__item-three shine__animate-item">
                                <div class="project__content-three">
                                    <h5 class="title"><a href="#">Warehouse Projects</a></h5>
                                </div>
                                <div class="project__thumb-three">
                                    <a href="#" class="shine__animate-link"><img src="{{ asset('landing/assets/img/project/inner_project02.jpg') }}" alt="img"></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="project__item-three shine__animate-item">
                                <div class="project__content-three">
                                    <h5 class="title"><a href="#">Residential Projects</a></h5>
                                </div>
                                <div class="project__thumb-three">
                                    <a href="#" class="shine__animate-link"><img src="{{ asset('landing/assets/img/project/inner_project03.jpg') }}" alt="img"></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="project__item-three shine__animate-item">
                                <div class="project__content-three">
                                    <h5 class="title"><a href="#">Infrastructure Projects</a></h5>
                                </div>
                                <div class="project__thumb-three">
                                    <a href="#" class="shine__animate-link"><img src="{{ asset('landing/assets/img/project/inner_project04.jpg') }}" alt="img"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- project-area-end -->

        <!-- video-area -->
        <section class="video__area-two">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-9 col-lg-10">
                        <div class="section__title section__title-three text-center mb-60">
                            <span class="sub-title">Project Visibility</span>
                            <h2 class="title">Give every department the same project status, cost, and material picture</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="video__img">
                            <img src="{{ asset('landing/assets/img/images/video_img.jpg') }}" alt="img">
                            <a href="http://www.youtube.com/watch?v=1iIZeIy7TqM" class="play-btn popup-video"><i class="renova-play-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- video-area-end -->

        <!-- company-area -->
        <section class="company__area company__bg" data-background="{{ asset('landing/assets/img/bg/company_bg.jpg') }}">
            <div class="container">
                <div class="row gutter-24 align-items-center justify-content-center">
                    <div class="col-lg-7 col-md-10 order-0 order-lg-2">
                        <div class="company__img">
                            <img src="{{ asset('landing/assets/img/images/company_img01.jpg') }}" alt="img" class="wow img-custom-anim-right animated" data-wow-duration="1.5s" data-wow-delay="0.2s">
                            <img src="{{ asset('landing/assets/img/images/company_img02.jpg') }}" alt="img" class="wow img-custom-anim-left animated" data-wow-duration="1.5s" data-wow-delay="0.4s">
                            <img src="{{ asset('landing/assets/img/images/company_img03.jpg') }}" alt="img" class="wow img-custom-anim-top animated" data-wow-duration="1.5s" data-wow-delay="0.6s">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="company__content">
                            <div class="section__title section__title-three white-title mb-25">
                                <span class="sub-title">Connected Operations</span>
                                <h2 class="title">ERP support for construction teams and managers</h2>
                            </div>
                            <p>APS ERP keeps project owners, finance, procurement, warehouse, and site managers aligned with stage notifications, documents, expenses, inventory, and completion data.</p>
                            <div class="company__list-wrap">
                                <div class="company__list-item">
                                    <div class="icon">
                                        <i class="renova-idea-2"></i>
                                    </div>
                                    <div class="content">
                                        <h4 class="title">Smart Workflow</h4>
                                        <p>Route every project through the right role with status updates and audit logs.</p>
                                    </div>
                                </div>
                                <div class="company__list-item">
                                    <div class="icon">
                                        <i class="renova-user-rating-2"></i>
                                    </div>
                                    <div class="content">
                                        <h4 class="title">Field Ready Team</h4>
                                        <p>Capture daily progress, labour, equipment, photos, expenses, and milestones.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- company-area-end -->

        <!-- blog-post-area -->
        <section class="blog__post-area-five section-pt-120 section-pb-95">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <div class="section__title section__title-three text-center mb-60">
                            <span class="sub-title">ERP Insights</span>
                            <h2 class="title">Practical topics for better construction project control</h2>
                        </div>
                    </div>
                </div>
                <div class="row gutter-24 justify-content-center">
                    <div class="col-xl-6 col-lg-7">
                        <div class="blog__post-item-four shine__animate-item">
                            <div class="blog__post-thumb-four">
                                <a href="#" class="shine__animate-link"><img src="{{ asset('landing/assets/img/blog/h3_blog_img01.jpg') }}" alt="img"></a>
                            </div>
                            <div class="blog__post-content-five">
                                <div class="blog__post-meta">
                                    <ul class="list-wrap">
                                        <li>By <a href="#">APS ERP Team</a></li>
                                        <li>01 August, 2026</li>
                                    </ul>
                                </div>
                                <h3 class="title"><a href="#">How approval workflows reduce delays in construction projects</a></h3>
                                <a href="#" class="btn btn-three">Read Details</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-5 col-md-6">
                        <div class="blog__post-item-four small-item shine__animate-item">
                            <div class="blog__post-thumb-four">
                                <a href="#" class="shine__animate-link"><img src="{{ asset('landing/assets/img/blog/h3_blog_img02.jpg') }}" alt="img"></a>
                            </div>
                            <div class="blog__post-content-five">
                                <div class="blog__post-meta">
                                    <ul class="list-wrap">
                                        <li>By <a href="#">APS ERP Team</a></li>
                                        <li>01 August, 2026</li>
                                    </ul>
                                </div>
                                <h3 class="title"><a href="#">Tracking GRN and inventory
                                from PO to site...</a></h3>
                                <a href="#" class="btn btn-three">Read Details</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-5 col-md-6">
                        <div class="blog__post-item-four small-item shine__animate-item">
                            <div class="blog__post-thumb-four">
                                <a href="#" class="shine__animate-link"><img src="{{ asset('landing/assets/img/blog/h3_blog_img03.jpg') }}" alt="img"></a>
                            </div>
                            <div class="blog__post-content-five">
                                <div class="blog__post-meta">
                                    <ul class="list-wrap">
                                        <li>By <a href="#">APS ERP Team</a></li>
                                        <li>01 August, 2026</li>
                                    </ul>
                                </div>
                                <h3 class="title"><a href="#">Using daily progress reports
                                for cost control...</a></h3>
                                <a href="#" class="btn btn-three">Read Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- blog-post-area-end -->



    </main>
@endsection
