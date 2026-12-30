@extends('layouts.app')

@section('title', 'About Us - ' . config('shop.name'))

@section('content')
<section class="eco-page-banner py-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                <li class="breadcrumb-item active text-white">About Us</li>
            </ol>
        </nav>
        <h1 class="fw-bold text-white mb-2">Pure Indian Staples, Straight From Farmers</h1>
        <p class="text-white-50 mb-0">Traditional stone chakki milling, Vedic bilona ghee, and wood-pressed oils.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://placehold.co/700x500/2E6F40/FFFFFF?text=Our+Chakki+%26+Farm+Purity" alt="About DesiKisan" class="img-fluid rounded-4 shadow-sm">
            </div>
            <div class="col-lg-6">
                <span class="eco-section-kicker">Who We Are</span>
                <h2 class="eco-section-title mb-3">Honest Food With Zero Adulteration</h2>
                <p class="text-muted">
                    At <strong>{{ config('shop.name') }}</strong>, we partner directly with local farmers to source clean MP Sharbati wheat, Haryana Bajra, indigenous cow milk, and black mustard seeds. Every batch is processed in small quantities so your family gets fresh aroma and real nutrition.
                </p>
                <p class="text-muted mb-4">
                    Whether you need a 500 g spice pack, 1 ltr glass jar of A2 Desi Ghee, or 5 kg fresh Chakki Atta, our hygienic packaging preserves natural taste from mill to kitchen.
                </p>

                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-white rounded-3 border">
                            <h3 class="fw-bold text-success mb-0">100%</h3>
                            <small class="text-muted">Chemical-Free Staples</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-white rounded-3 border">
                            <h3 class="fw-bold text-success mb-0">Fresh</h3>
                            <small class="text-muted">Weekly Milled Batches</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
