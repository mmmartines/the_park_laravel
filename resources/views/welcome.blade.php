@extends('layouts.app')

@section('content')
<style>
    /* ===== RESET & ROOT ===== */
    html, body {
        overflow-x: hidden;
    }
    body {
        color: #FFFFFF;
    }
    
    /* Force the main container to be the dark background and ignore Bootstrap bg-light */
    main.bg-light {
        background: radial-gradient(circle at top, #1A0B2E 0%, #0F0518 100%) !important;
    }
    
    /* Make sure container fluid has no padding issues */
    .container-fluid {
        overflow-x: hidden;
    }
    
    /* ===== BACKGROUND ANIMATIONS ===== */
    .bg-animation-container {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
    }

    /* Twinkling Stars */
    .stars {
        position: absolute;
        width: 100%; height: 100%;
        background: transparent url('https://www.transparenttextures.com/patterns/stardust.png') repeat top center;
        animation: starsMove 200s linear infinite;
        opacity: 0.3;
    }
    @keyframes starsMove {
        from { background-position: 0 0; }
        to { background-position: -10000px 5000px; }
    }

    /* Glowing Orbs */
    .orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.5;
        animation: orbFloat 10s infinite alternate ease-in-out;
    }
    .orb-1 { width: 300px; height: 300px; background: #FF512F; top: 10%; left: -5%; }
    .orb-2 { width: 400px; height: 400px; background: #8A2BE2; bottom: -10%; right: -10%; animation-delay: -5s; }
    .orb-3 { width: 250px; height: 250px; background: #26D0CE; top: 40%; left: 40%; animation-duration: 15s; }

    @keyframes orbFloat {
        0% { transform: translateY(0) scale(1); }
        100% { transform: translateY(-50px) scale(1.2); }
    }

    /* ===== HERO SECTION ===== */
    .hero-section {
        position: relative;
        z-index: 1;
        min-height: 85vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
    }

    /* Giant Ferris Wheel Animation */
    .ferris-wheel-hero {
        position: absolute;
        top: 45%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 35rem;
        color: rgba(255, 255, 255, 0.15);
        z-index: -1;
        animation: spin 60s linear infinite;
    }
    @keyframes spin { 100% { transform: translate(-50%, -50%) rotate(360deg); } }

    .hero-title-mega {
        font-family: 'Nunito', sans-serif;
        font-weight: 900;
        font-size: clamp(4rem, 12vw, 9rem);
        text-transform: uppercase;
        letter-spacing: -3px;
        line-height: 1;
        margin-bottom: 1rem;
        color: #FFFFFF;
        text-shadow: 0 10px 30px rgba(0, 0, 0, 0.4), 0 0 20px rgba(255, 255, 255, 0.3);
    }

    .hero-subtitle-mega {
        font-size: clamp(1.4rem, 2.5vw, 2rem);
        font-weight: 900;
        color: #FFFFFF;
        max-width: 800px;
        margin: 0 auto 3rem auto;
        text-shadow: 0 4px 15px rgba(0,0,0,0.6);
    }

    /* ===== HERO CTA BUTTONS ===== */
    .btn-super {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 18px 45px;
        font-size: 1.3rem;
        font-weight: 900;
        text-transform: uppercase;
        border-radius: 50px;
        text-decoration: none;
        letter-spacing: 1px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    
    .btn-super-primary {
        background: linear-gradient(45deg, #FF512F, #DD2476);
        color: white !important;
        border: none;
        box-shadow: 0 15px 30px rgba(221, 36, 118, 0.4);
    }
    
    .btn-super-primary::before {
        content: ""; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: all 0.5s; z-index: -1;
    }
    .btn-super-primary:hover::before { left: 100%; }
    .btn-super-primary:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 20px 40px rgba(221, 36, 118, 0.6);
    }

    .btn-super-outline {
        background: rgba(255,255,255,0.05);
        border: 2px solid #26D0CE;
        color: #26D0CE !important;
        backdrop-filter: blur(10px);
    }
    .btn-super-outline:hover {
        background: #26D0CE;
        color: #1A0B2E !important;
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 30px rgba(38, 208, 206, 0.4);
    }

    /* ===== INFINITE SCROLL MARQUEE ===== */
    .marquee-container {
        position: relative;
        z-index: 2;
        width: 100%;
        background: #FFD700;
        color: #1A0B2E;
        padding: 15px 0;
        overflow: hidden;
        transform: rotate(-2deg) scale(1.05);
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .marquee-content {
        display: flex;
        white-space: nowrap;
        animation: marquee 20s linear infinite;
        font-weight: 900;
        font-size: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .marquee-content span { padding: 0 2rem; }

    /* ===== MAGIC CARDS SECTION ===== */
    .cards-section {
        position: relative;
        z-index: 1;
        padding: 8rem 0;
    }
    .magic-card {
        background: rgba(20, 10, 40, 0.6);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 30px;
        padding: 3rem 2rem;
        text-align: center;
        transition: all 0.5s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 15px 35px rgba(0,0,0,0.4);
    }
    
    /* Neon Glow borders on hover */
    .magic-card::before {
        content: '';
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        border-radius: 30px;
        padding: 2px;
        background: linear-gradient(135deg, transparent, transparent);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        transition: all 0.5s;
    }
    
    .magic-card:hover { transform: translateY(-15px); }
    .card-purple:hover::before { background: linear-gradient(135deg, #8A2BE2, #FF007F); box-shadow: inset 0 0 20px rgba(138,43,226,0.5); }
    .card-orange:hover::before { background: linear-gradient(135deg, #FF512F, #F09819); box-shadow: inset 0 0 20px rgba(255,81,47,0.5); }
    .card-cyan:hover::before { background: linear-gradient(135deg, #26D0CE, #1A2980); box-shadow: inset 0 0 20px rgba(38,208,206,0.5); }

    .magic-card-icon {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        transition: all 0.5s;
    }
    .magic-card:hover .magic-card-icon { transform: scale(1.2) rotate(10deg); }

    .card-purple .magic-card-icon { color: #D4ADFC; filter: drop-shadow(0 0 15px rgba(138, 43, 226, 0.8)); }
    .card-orange .magic-card-icon { color: #FFD700; filter: drop-shadow(0 0 15px rgba(255, 81, 47, 0.8)); }
    .card-cyan .magic-card-icon { color: #00FFCC; filter: drop-shadow(0 0 15px rgba(38, 208, 206, 0.8)); }

    /* Moving elements inside the page */
    .floating-prop {
        position: absolute;
        font-size: 3rem;
        opacity: 0.3;
        pointer-events: none;
        animation: propFloat 20s infinite linear;
    }
    .prop-1 { top: 20%; left: 10%; color: #FFFFFF; font-size: 6rem; animation-duration: 25s; filter: drop-shadow(0 0 15px rgba(255,255,255,0.5)); }
    .prop-2 { top: 60%; right: 15%; color: #FFEA00; font-size: 5rem; animation-duration: 18s; animation-direction: reverse; filter: drop-shadow(0 0 15px rgba(255,234,0,0.5)); }
    .prop-3 { top: 80%; left: 20%; color: #00FFCC; font-size: 7rem; animation-duration: 30s; filter: drop-shadow(0 0 15px rgba(0,255,204,0.5)); }

    @keyframes propFloat {
        0% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -50px) rotate(120deg); }
        66% { transform: translate(-20px, -20px) rotate(240deg); }
        100% { transform: translate(0, 0) rotate(360deg); }
    }
</style>

<!-- Background Ambience -->
<div class="bg-animation-container">
    <div class="stars"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>

<!-- Floating Props inside Content -->
<div class="floating-prop prop-1"><i class="fa-solid fa-ticket"></i></div>
<div class="floating-prop prop-2"><i class="fa-solid fa-ice-cream"></i></div>
<div class="floating-prop prop-3"><i class="fa-solid fa-popcorn"></i></div>

<!-- HERO SECTION -->
<div class="hero-section">
    <i class="fa-solid fa-ferris-wheel ferris-wheel-hero"></i>
    
    <span class="badge rounded-pill mb-4 px-4 py-2" style="background: rgba(255,255,255,0.25); border: 1px solid rgba(255,255,255,0.5); font-size: 1.1rem; color: #FFFFFF; font-weight: 900; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
        <i class="fa-solid fa-sparkles me-2"></i> A Temporada Mágica Começou!
    </span>
    
    <h1 class="hero-title-mega">The Park</h1>
    <p class="hero-subtitle-mega">Mais de 50 atrações extremas, shows ao vivo espetaculares e momentos inesquecíveis. Onde a magia ganha vida.</p>
    
    <div class="d-flex justify-content-center gap-4 flex-wrap mt-2">
        <a href="{{ route('vendas.create') }}" class="btn-super btn-super-primary">
            <i class="fa-solid fa-ticket fa-lg me-3"></i> Garanta seu Passaporte
        </a>
        <a href="{{ route('brinquedos.index') }}" class="btn-super btn-super-outline">
            Explorar Atrações
        </a>
    </div>
</div>

<!-- MARQUEE BAR -->
<div class="marquee-container my-5">
    <div class="marquee-content">
        <!-- Repeated content to create infinite loop effect -->
        <span>🎟️ Ingressos à venda</span><span>⭐ Diversão Garantida</span><span>🎢 Adrenalina Pura</span><span>✨ Magia para toda família</span><span>🍿 Sabores Incríveis</span>
        <span>🎟️ Ingressos à venda</span><span>⭐ Diversão Garantida</span><span>🎢 Adrenalina Pura</span><span>✨ Magia para toda família</span><span>🍿 Sabores Incríveis</span>
    </div>
</div>

<!-- FEATURES SECTION -->
<div class="container cards-section">
    <div class="text-center mb-5 pb-3">
        <h2 class="fw-black mb-3" style="font-size: 3.5rem; color: #FFFFFF; text-shadow: 0 4px 10px rgba(0,0,0,0.5);">O que espera por você?</h2>
        <p class="fs-4 fw-bold" style="color: #94A3B8;">Uma infraestrutura completa de padrão internacional.</p>
    </div>

    <div class="row g-5">
        <div class="col-lg-4 col-md-6">
            <div class="magic-card card-purple">
                <div class="magic-card-icon">
                    <i class="fa-solid fa-hat-wizard"></i>
                </div>
                <h3 class="fw-black text-white mb-3" style="font-size: 2rem;">Magia e Ilusão</h3>
                <p class="fw-bold" style="color: #CBD5E1; font-size: 1.1rem;">Shows de ilusionismo espetaculares, desfiles diários com personagens e castelos encantados para você explorar.</p>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6">
            <div class="magic-card card-orange">
                <div class="magic-card-icon">
                    <i class="fa-solid fa-rocket"></i>
                </div>
                <h3 class="fw-black text-white mb-3" style="font-size: 2rem;">Extreme Adrenaline</h3>
                <p class="fw-bold" style="color: #CBD5E1; font-size: 1.1rem;">Desafie a gravidade na maior montanha-russa do país, torres de queda livre e simuladores em 5D de tirar o fôlego.</p>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mx-auto">
            <div class="magic-card card-cyan">
                <div class="magic-card-icon">
                    <i class="fa-solid fa-burger"></i>
                </div>
                <h3 class="fw-black text-white mb-3" style="font-size: 2rem;">Gastronomia Épica</h3>
                <p class="fw-bold" style="color: #CBD5E1; font-size: 1.1rem;">Vilas gastronômicas completas, desde algodão doce brilhante até restaurantes temáticos de alta culinária.</p>
            </div>
        </div>
    </div>
</div>

@endsection
