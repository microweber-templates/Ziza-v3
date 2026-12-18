@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <section class="section">
            <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
            <div class="container py-5">
                <h1 class="mb-3">A Digital Product Agency</h1>
                <p>Leading digital agency with solid design and development expertise. We build readymade websites, mobile applications, and elaborate online business services.</p>
                <p>Contact Now</p>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/workspace.jpg') }}" alt="">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="mb-3">Our Client</h2>
                        <p>Several selected clients, who already believe in our service.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">How can we help your Business ?</h2>
                <p>We build readymade websites, mobile applications, and elaborate online business services.</p>
                <div class="row gy-4">
                    <div class="col-md-6">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/planning.jpg') }}" alt="">
                        <h3 class="h4">Business Idea Planning</h3>
                        <p>We present you a proposal and discuss niffty-gritty like</p>
                    </div>
                    <div class="col-md-6">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/build.jpg') }}" alt="">
                        <h3 class="h4">Development Website and App</h3>
                        <p>Communication protocols apart from engagement models</p>
                    </div>
                    <div class="col-md-6">
                        <h3 class="h4">Financial Planning System</h3>
                        <p>Protocols apart from aengage models, pricing billing</p>
                    </div>
                    <div class="col-md-6">
                        <h3 class="h4">Market Analysis Project</h3>
                        <p>Protocols apart from aengage models, pricing billing</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Great Digital Product Agency since 2016</h2>
                <p>Our Business Plan is a written document describing a company's core business activites, Objectives, and how it plans to achieve its goals. Our goal is to provide our client high quality Product with modern idea accordingly their budgets and according thir reuirements.</p>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">What our happy client say</h2>
                <p>Several selected clients, who already believe in our service.</p>
                <div class="row gy-4">
                    <div class="col-md-6">
                        <h3 class="h4">Matthew Paul</h3>
                        <p>Perfect, very good job! Thank you for the amazing design and work. Really impressed with the high quality and quick turnaround time. Highly recommend.</p>
                    </div>
                    <div class="col-md-6">
                        <h3 class="h4">Ronald Cormier</h3>
                        <p>Perfect, very good job! Thank you for the amazing design and work. Really impressed with the high quality and quick turnaround time. Highly recommend.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Subscribe Newsletter</h2>
                <p>I will update good news and promotion service not spam</p>
            </div>
        </section>
    </div>

@endsection
