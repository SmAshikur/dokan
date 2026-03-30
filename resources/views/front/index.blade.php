@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container hero-content animate-fade-in">
        <h1 style="color: #1e293b;">Elevate Your Lifestyle</h1>
        <p>Discover our curated collection of minimalist essentials designed for the modern individual.</p>
        <a href="#" class="btn btn-primary">Explore Collection</a>
    </div>
    <div class="hero-image-container" style="position: absolute; right: 0; top: 0; width: 50%; height: 100%;">
        <img src="/hero_fashion_portrait.png" alt="Hero Image" style="width: 100%; height: 100%; object-fit: cover;">
    </div>
</section>

<!-- Featured Categories -->
<section class="container" style="padding: 100px 0;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem;">
        <div>
            <h2 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Featured Categories</h2>
            <p style="color: var(--text-muted);">Explore our most popular departments</p>
        </div>
        <a href="#" style="color: var(--primary); text-decoration: none; font-weight: 600;">View All →</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
        <div class="category-card" style="position: relative; height: 500px; border-radius: 20px; overflow: hidden; cursor: pointer;">
            <div style="background: #f1f5f9; height: 100%; width: 100%;"></div>
            <div style="position: absolute; bottom: 2rem; left: 2rem; color: #1e293b;">
                <h3 style="font-size: 1.5rem;">Minimalist Collection</h3>
                <p>New for 2026</p>
            </div>
        </div>
        <div class="category-card" style="position: relative; height: 500px; border-radius: 20px; overflow: hidden; cursor: pointer; transform: translateY(40px);">
            <div style="background: #e2e8f0; height: 100%; width: 100%;"></div>
            <div style="position: absolute; bottom: 2rem; left: 2rem; color: #1e293b;">
                <h3 style="font-size: 1.5rem;">Urban Essentials</h3>
                <p>Curated Picks</p>
            </div>
        </div>
        <div class="category-card" style="position: relative; height: 500px; border-radius: 20px; overflow: hidden; cursor: pointer;">
            <div style="background: #cbd5e1; height: 100%; width: 100%;"></div>
            <div style="position: absolute; bottom: 2rem; left: 2rem; color: #1e293b;">
                <h3 style="font-size: 1.5rem;">Accessories</h3>
                <p>Finish the Look</p>
            </div>
        </div>
    </div>
</section>

<!-- New Arrivals Grid -->
<section style="background: var(--bg-alt); padding: 100px 0;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 3rem; text-align: center;">New Arrivals</h2>
        
        <div class="grid">
            <!-- Product 1 -->
            <div class="product-card">
                <div style="height: 350px; background: #fff; padding: 2rem; display: flex; align-items: center; justify-content: center;">
                    <span style="color: #cbd5e1; font-weight: 700;">ITEM 01</span>
                </div>
                <div class="product-info">
                    <p class="product-category">Essentials</p>
                    <h3 class="product-title">Archi Leather Tote</h3>
                    <p class="product-price">$240.00</p>
                </div>
            </div>
            <!-- Product 2 -->
            <div class="product-card">
                <div style="height: 350px; background: #fff; padding: 2rem; display: flex; align-items: center; justify-content: center;">
                    <span style="color: #cbd5e1; font-weight: 700;">ITEM 02</span>
                </div>
                <div class="product-info">
                    <p class="product-category">Footwear</p>
                    <h3 class="product-title">Mono Suede Sneakers</h3>
                    <p class="product-price">$185.00</p>
                </div>
            </div>
            <!-- Product 3 -->
            <div class="product-card">
                <div style="height: 350px; background: #fff; padding: 2rem; display: flex; align-items: center; justify-content: center;">
                    <span style="color: #cbd5e1; font-weight: 700;">ITEM 03</span>
                </div>
                <div class="product-info">
                    <p class="product-category">Apparel</p>
                    <h3 class="product-title">Structure Cotton Shirt</h3>
                    <p class="product-price">$95.00</p>
                </div>
            </div>
            <!-- Product 4 -->
            <div class="product-card">
                <div style="height: 350px; background: #fff; padding: 2rem; display: flex; align-items: center; justify-content: center;">
                    <span style="color: #cbd5e1; font-weight: 700;">ITEM 04</span>
                </div>
                <div class="product-info">
                    <p class="product-category">Accessories</p>
                    <h3 class="product-title">Titanium Edge Watch</h3>
                    <p class="product-price">$410.00</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
