@extends('layouts.app')

@section('content')
<style>
    /* Full Page Immersive Background for Register */
    body {
        color: white;
    }
    
    /* Force the main container to be the dark background and ignore Bootstrap bg-light */
    main.bg-light {
        background: radial-gradient(circle at top, #1A0B2E 0%, #0F0518 100%) !important;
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
    
    .floating-icon {
        position: absolute;
        opacity: 0.4;
        animation: floatAnimation 15s infinite ease-in-out;
    }

    @keyframes floatAnimation {
        0% { transform: translateY(110vh) rotate(0deg) scale(0.8); opacity: 0; }
        20% { opacity: 0.5; }
        80% { opacity: 0.5; }
        100% { transform: translateY(-30vh) rotate(360deg) scale(1.2); opacity: 0; }
    }

    /* Vibrant Icons for Register */
    .icon-1 { left: 8%; font-size: 7rem; color: #D4ADFC; animation-duration: 18s; animation-delay: 0s; filter: drop-shadow(0 0 15px rgba(138, 43, 226, 0.8)); }
    .icon-2 { left: 30%; font-size: 5rem; color: #00FFCC; animation-duration: 22s; animation-delay: 3s; filter: drop-shadow(0 0 15px rgba(38, 208, 206, 0.8)); }
    .icon-3 { left: 85%; font-size: 9rem; color: #FFD700; animation-duration: 25s; animation-delay: 1s; filter: drop-shadow(0 0 15px rgba(255, 215, 0, 0.8)); }
    .icon-4 { left: 75%; font-size: 6rem; color: #FF007F; animation-duration: 19s; animation-delay: 5s; filter: drop-shadow(0 0 15px rgba(255, 0, 127, 0.8)); }
    .icon-5 { left: 15%; font-size: 8rem; color: #00FFCC; animation-duration: 24s; animation-delay: 2s; filter: drop-shadow(0 0 15px rgba(38, 208, 206, 0.8)); }

    .login-glass-card {
        background: rgba(20, 10, 40, 0.6);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 30px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        padding: 4rem 3rem;
        color: #FFFFFF;
        position: relative;
        overflow: hidden;
    }
    
    .login-glass-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 8px;
        background: linear-gradient(to right, #00FFCC, #FF007F, #FFD700);
    }

    .btn-login-hero {
        background: linear-gradient(45deg, #00FFCC, #FF007F);
        color: #1A0B2E;
        border: none;
        border-radius: 50px;
        padding: 15px 30px;
        font-weight: 900;
        font-size: 1.1rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        box-shadow: 0 10px 20px rgba(0, 255, 204, 0.3);
        transition: all 0.3s;
    }
    .btn-login-hero:hover {
        transform: scale(1.03);
        box-shadow: 0 15px 25px rgba(0, 255, 204, 0.5);
        color: #1A0B2E;
    }
    
    /* Input overrides for dark theme */
    .login-glass-card .form-control {
        background-color: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        color: #FFFFFF !important;
    }
    .login-glass-card .form-control::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }
    .login-glass-card .form-control:focus {
        background-color: rgba(255, 255, 255, 0.2) !important;
        border-color: #00FFCC !important;
        box-shadow: 0 0 0 0.25rem rgba(0, 255, 204, 0.25) !important;
    }
    .login-glass-card .input-group-text {
        background-color: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        border-right: none !important;
        color: #00FFCC !important;
    }
    .login-glass-card .form-control.with-icon {
        border-left: none !important;
    }
    .login-glass-card label {
        color: #94A3B8;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        margin-bottom: 0.3rem;
    }
</style>

<div class="bg-animation-container">
    <div class="stars"></div>
    <i class="fa-solid fa-wand-magic-sparkles floating-icon icon-1"></i>
    <i class="fa-solid fa-rocket floating-icon icon-2"></i>
    <i class="fa-solid fa-ticket floating-icon icon-3"></i>
    <i class="fa-solid fa-masks-theater floating-icon icon-4"></i>
    <i class="fa-solid fa-burger floating-icon icon-5"></i>
</div>

<div class="row justify-content-center position-relative z-1 align-items-center py-4" style="min-height: 80vh;">
    <div class="col-md-10 col-lg-8 col-xl-7">
        <div class="login-glass-card">
            <div class="text-center mb-5">
                <i class="fa-solid fa-ticket fa-4x mb-3" style="color: #00FFCC; filter: drop-shadow(0 0 15px rgba(0,255,204,0.5));"></i>
                <h2 class="fw-black mb-1" style="color: #FFFFFF; letter-spacing: -1px; font-size: 2.5rem; text-shadow: 0 2px 5px rgba(0,0,0,0.5);">Seu Passaporte para a Magia</h2>
                <p class="fw-bold" style="color: #CBD5E1;">Crie sua conta e garanta acesso às melhores atrações.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="row g-4">
                    <div class="col-md-12">
                        <label for="nome" class="fw-black text-uppercase">Nome Completo</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                            <input type="text" class="form-control form-control-lg with-icon" id="nome" name="nome" value="{{ old('nome') }}" required placeholder="Como devemos chamá-lo?">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="data_nasc" class="fw-black text-uppercase">Data de Nascimento</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                            <input type="date" class="form-control form-control-lg with-icon" id="data_nasc" name="data_nasc" value="{{ old('data_nasc') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="telefone" class="fw-black text-uppercase">Telefone</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                            <input type="text" class="form-control form-control-lg with-icon" id="telefone" name="telefone" value="{{ old('telefone') }}" placeholder="(00) 00000-0000">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="rg" class="fw-black text-uppercase">RG</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
                            <input type="text" class="form-control form-control-lg with-icon" id="rg" name="rg" value="{{ old('rg') }}" required placeholder="00.000.000-0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="cpf" class="fw-black text-uppercase">CPF</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-id-badge"></i></span>
                            <input type="text" class="form-control form-control-lg with-icon" id="cpf" name="cpf" value="{{ old('cpf') }}" required placeholder="000.000.000-00">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label for="email" class="fw-black text-uppercase">E-mail</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" class="form-control form-control-lg with-icon" id="email" name="email" value="{{ old('email') }}" required placeholder="seu@email.com">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="senha" class="fw-black text-uppercase">Senha</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control form-control-lg with-icon" id="senha" name="senha" required placeholder="Crie uma senha forte">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="senha_confirmation" class="fw-black text-uppercase">Confirme a Senha</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control form-control-lg with-icon" id="senha_confirmation" name="senha_confirmation" required placeholder="Repita a senha">
                        </div>
                    </div>
                </div>
                
                <div class="d-grid mt-5 pt-2">
                    <button type="submit" class="btn btn-login-hero">
                        Finalizar Cadastro e Explorar o Parque <i class="fa-solid fa-wand-magic-sparkles ms-2"></i>
                    </button>
                </div>
            </form>
            
            <div class="mt-5 pt-4 border-top text-center" style="border-color: rgba(255,255,255,0.1) !important;">
                <p class="fw-bold mb-0" style="color: #94A3B8;">Já tem o seu passaporte? 
                    <a href="{{ route('login') }}" class="fw-black text-decoration-none ms-2" style="color: #FF007F; font-size: 1.1rem; text-shadow: 0 0 10px rgba(255,0,127,0.3);">Entrar no Parque</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
