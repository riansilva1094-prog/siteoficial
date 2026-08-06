<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/sanitize.php';




$usuario = getUsuarioLogado();




// Buscar categorias
$stmt = $pdo->query("SELECT * FROM categorias WHERE ativa = 'sim' ORDER BY nome");
$categorias = $stmt->fetchAll();




// Buscar veículos iniciais (todos disponíveis)
$stmt = $pdo->query("SELECT v.*, c.nome as categoria_nome, c.slug as categoria_slug
                    FROM veiculos v
                    JOIN categorias c ON v.categoriaId = c.id
                    WHERE v.status = 'disponivel'
                    ORDER BY v.id DESC");
$veiculos = $stmt->fetchAll();




$HERO_IMAGE = "assets/images/hero.jpg";
$FLEET_IMAGE = "assets/images/frota.jpg";




$csrfToken = gerarTokenCSRF();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocaFácil - Aluguel de Carros</title>
    <meta name="description" content="LocaFácil - Aluguel de carros premium com segurança e conforto.">
   
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
   
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
   
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
   
    <!-- CSS Customizado -->
    <link rel="stylesheet" href="assets/css/style.css">
   
    <style>
        /* Tema escuro com Bootstrap */
        [data-bs-theme="dark"] {
            --bs-body-bg: #0b1725;
            --bs-body-color: #fffdfa;
            --bs-border-color: #444444;
        }
       
        /* Botão de tema */
        .theme-toggle {
            background: transparent;
            border: 1px solid var(--bs-border-color);
            color: var(--bs-body-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
       
        .theme-toggle:hover {
            border-color: #ff7f00;
            color: #ff7f00;
        }
       
        .site-header {
            position: fixed;
            inset: 0 0 auto;
            z-index: 40;
            height: 88px;
            color: #fffdfa;
            border-bottom: 1px solid rgba(255,255,255,.14);
            transition: background .25s ease, box-shadow .25s ease, height .25s ease;
            background: transparent;
        }
       
        .site-header--scrolled {
            height: 76px;
            background: #0b1725;
            box-shadow: 0 8px 26px rgba(0,0,0,.2);
            backdrop-filter: blur(16px);
        }
       
        .header-inner {
            width: min(1180px, calc(100% - 48px));
            height: 100%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
       
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            color: #fffdfa;
            text-decoration: none;
        }
       
        .brand-symbol {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border: 1px solid #ff7f00;
            color: #ff7f00;
            font-size: 17px;
            border-radius: 4px;
        }
       
        .brand-name {
            font-family: "Playfair Display", Georgia, serif;
            font-size: 25px;
            letter-spacing: -.04em;
            line-height: 1;
        }
       
        .brand-name span {
            color: #ff7f00;
        }
       
        .desktop-nav {
            display: flex;
            gap: clamp(16px, 2.2vw, 34px);
            align-items: center;
            margin-left: auto;
        }
       
        .desktop-nav a, .nav-link-button {
            color: #fffdfa;
            padding: 10px 0;
            font-size: 13px;
            letter-spacing: .06em;
            text-transform: uppercase;
            background: transparent;
            border: 0;
            transition: color .2s ease;
            text-decoration: none;
        }
       
        .desktop-nav a:hover, .nav-link-button:hover {
            color: #ff7f00;
        }
       
        .mobile-nav-actions {
            display: none;
        }
       
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: 16px;
        }
       
        .account-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fffdfa;
            background: transparent;
            border: 0;
            font-size: 13px;
            letter-spacing: .04em;
        }
       
        .account-button i {
            color: #ff7f00;
            font-size: 19px;
        }
       
        .menu-button {
            display: none;
            width: 40px;
            height: 40px;
            color: #fffdfa;
            background: transparent;
            border: 1px solid rgba(255,255,255,.14);
            font-size: 22px;
            border-radius: 4px;
        }


        /* Acessibilidade, responsividade e navegação móvel */
        :root { --focus-ring: 0 0 0 4px rgba(255,127,0,.35); }
        html { scroll-behavior: smooth; }
        body { overflow-x: hidden; }
        button, a, input, select { -webkit-tap-highlight-color: transparent; }
        button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible { outline: 3px solid #ff7f00 !important; outline-offset: 3px; box-shadow: var(--focus-ring); }
        .skip-link { position: fixed; top: -100px; left: 16px; z-index: 300; padding: 12px 16px; background: #ff7f00; color: #fff; font-weight: 700; text-decoration: none; border-radius: 4px; }
        .skip-link:focus { top: 16px; }
        .accessibility-toggle { position: fixed; right: 18px; bottom: 18px; z-index: 120; width: 50px; height: 50px; display: grid; place-items: center; border: 0; border-radius: 50%; background: #ff7f00; color: #fff; font-size: 23px; box-shadow: 0 8px 22px rgba(7,18,30,.28); cursor: pointer; }
        .accessibility-toggle:hover { background: #d96500; transform: translateY(-2px); }
        .accessibility-panel { position: fixed; right: 18px; bottom: 78px; z-index: 121; width: min(330px, calc(100vw - 36px)); padding: 20px; display: none; background: var(--paper, #fffdfa); color: var(--ink, #243345); border: 1px solid #ded9ce; border-radius: 8px; box-shadow: 0 16px 40px rgba(7,18,30,.22); }
        .accessibility-panel.is-open { display: block; }
        .accessibility-panel h2 { margin: 0 0 14px; font-size: 20px; }
        .accessibility-panel button { width: 100%; margin-top: 8px; padding: 10px 12px; border: 1px solid #ded9ce; background: transparent; color: inherit; text-align: left; border-radius: 4px; cursor: pointer; }
        .accessibility-panel button:hover { border-color: #ff7f00; color: #d96500; }
        .accessibility-panel .accessibility-reset { background: #ff7f00; color: #fff; border-color: #ff7f00; text-align: center; }
        body.a11y-contrast { filter: contrast(1.25); }
        body.a11y-large-text { font-size: 112.5%; }
        body.a11y-large-text h1 { font-size: clamp(42px, 7vw, 86px) !important; }
        body.a11y-underline-links a { text-decoration: underline !important; text-underline-offset: 3px; }
        body.a11y-grayscale { filter: grayscale(1); }
        body.a11y-reduced-motion *, body.a11y-reduced-motion *::before, body.a11y-reduced-motion *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; transition-duration: .01ms !important; }
        @media (max-width: 900px) {
            .header-inner { width: min(100% - 32px, 1180px); }
            .desktop-nav { position: fixed; top: 76px; left: 16px; right: 16px; display: none; flex-direction: column; align-items: stretch; gap: 0; padding: 12px; background: #0b1725; border: 1px solid rgba(255,255,255,.14); box-shadow: 0 14px 30px rgba(0,0,0,.25); border-radius: 6px; }
            .desktop-nav.is-open { display: flex; }
            .desktop-nav a, .desktop-nav .nav-link-button { display: block; padding: 13px 10px; }
            .mobile-nav-actions { display: block; border-top: 1px solid rgba(255,255,255,.14); margin-top: 6px; padding-top: 6px; }
            .header-actions { margin-left: auto; gap: 8px; }
            .account-button span { display: none; }
            .menu-button { display: grid; place-items: center; }
            .vehicle-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
            .history-section { grid-template-columns: 1fr !important; }
            .history-photo-wrap { min-height: 420px !important; }
            .process-section > div:last-child { grid-template-columns: repeat(2, 1fr) !important; }
            .process-section > div:last-child > div:nth-child(2) { border-right: 0 !important; }
            .signup-section { grid-template-columns: 1fr !important; gap: 44px !important; }
        }
        @media (max-width: 600px) {
            .site-header { height: 72px; }
            .site-header--scrolled { height: 68px; }
            .brand-name { font-size: 21px; }
            .brand-symbol { width: 32px; height: 32px; }
            .theme-toggle { width: 36px; height: 36px; }
            .hero { min-height: 720px !important; padding: 110px 20px 60px !important; background-position: 62% center !important; }
            .hero-content h1 { font-size: clamp(42px, 13vw, 64px) !important; }
            .hero-content > div { flex-direction: column; align-items: stretch; }
            .hero-content .button { justify-content: center; width: 100%; }
            .vehicles-section, .process-section { padding-top: 76px !important; padding-bottom: 76px !important; }
            .vehicle-grid { grid-template-columns: 1fr !important; }
            .vehicle-visual { min-height: 220px !important; }
            .vehicle-title-overlay h3 { font-size: 27px !important; }
            .vehicles-section > div:nth-of-type(2) > div:nth-child(2) { grid-template-columns: 1fr !important; }
            .process-section > div:last-child { grid-template-columns: 1fr !important; }
            .process-section > div:last-child > div { border-right: 0 !important; border-bottom: 1px solid #ded9ce; }
            .process-section > div:last-child > div:last-child { border-bottom: 0; }
            .signup-section { padding-top: 76px !important; padding-bottom: 76px !important; }
            .signup-form { grid-template-columns: 1fr !important; padding: 22px !important; }
            .signup-form > div, .signup-form button, .signup-form p { grid-column: 1 / -1 !important; }
            .history-content { padding: 72px 24px !important; }
            .history-photo-wrap { min-height: 330px !important; }
            .accessibility-toggle { right: 14px; bottom: 14px; }
            .accessibility-panel { right: 14px; bottom: 74px; }
            .login-modal { padding: 14px !important; }
            .login-modal > div { padding: 34px 22px !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#conteudo-principal">Pular para o conteúdo principal</a>
    <button class="accessibility-toggle" type="button" onclick="toggleAccessibilityPanel()" aria-label="Abrir opções de acessibilidade" aria-expanded="false" aria-controls="accessibility-panel">
        <i class="bi bi-universal-access" aria-hidden="true"></i>
    </button>
    <aside class="accessibility-panel" id="accessibility-panel" aria-label="Opções de acessibilidade">
        <h2>Acessibilidade</h2>
        <button type="button" onclick="toggleAccessibility('a11y-large-text')"><i class="bi bi-type" aria-hidden="true"></i> Aumentar texto</button>
        <button type="button" onclick="toggleAccessibility('a11y-contrast')"><i class="bi bi-circle-half" aria-hidden="true"></i> Aumentar contraste</button>
        <button type="button" onclick="toggleAccessibility('a11y-grayscale')"><i class="bi bi-droplet-half" aria-hidden="true"></i> Escala de cinza</button>
        <button type="button" onclick="toggleAccessibility('a11y-underline-links')"><i class="bi bi-link-45deg" aria-hidden="true"></i> Sublinhar links</button>
        <button type="button" onclick="toggleAccessibility('a11y-reduced-motion')"><i class="bi bi-pause-circle" aria-hidden="true"></i> Reduzir animações</button>
        <button class="accessibility-reset" type="button" onclick="resetAccessibility()">Restaurar acessibilidade</button>
    </aside>
    <div class="site-shell" id="inicio">
        <header class="site-header" id="main-header" role="banner">
            <div class="header-inner">
                <a class="brand" href="#inicio" aria-label="LocaFácil - Página inicial">
                    <span class="brand-symbol" aria-hidden="true"><i class="bi bi-car-front-fill"></i></span>
                    <span class="brand-name">loca<span>fácil</span></span>
                </a>




                <nav class="desktop-nav" id="nav-menu" role="navigation" aria-label="Navegação principal">
                    <a href="#veiculos">Veículos</a>
                    <a href="#historia">Nossa História</a>
                    <a href="#processo">Processo</a>
                    <a href="#cadastro">Cadastro</a>
                    <div class="mobile-nav-actions">
                        <?php if ($usuario): ?>
                            <button class="nav-link-button" onclick="logout()" aria-label="Sair">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair
                            </button>
                        <?php else: ?>
                            <button class="nav-link-button" onclick="toggleLoginModal(true)" aria-label="Login">
                                <i class="bi bi-person" aria-hidden="true"></i> Login
                            </button>
                        <?php endif; ?>
                    </div>
                </nav>




                <div class="header-actions">
                    <button class="theme-toggle" onclick="toggleTheme()" aria-label="Alternar tema">
                        <i class="bi bi-moon-fill" id="theme-icon"></i>
                    </button>
                   
                    <?php if ($usuario): ?>
                        <button class="account-button" onclick="logout()" aria-label="Sair da conta">
                            <i class="bi bi-person-check-fill" aria-hidden="true"></i>
                            <span><?php echo htmlspecialchars(explode(' ', $usuario['nome'])[0]); ?></span>
                        </button>
                    <?php else: ?>
                        <button class="account-button" onclick="toggleLoginModal(true)" aria-label="Fazer login">
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                            <span>Login</span>
                        </button>
                    <?php endif; ?>
                   
                    <button class="menu-button" type="button" onclick="toggleMobileMenu()" aria-label="Abrir menu" aria-expanded="false" aria-controls="nav-menu">
                        <i class="bi bi-list" id="menu-icon" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </header>




        <main id="conteudo-principal" role="main">
            <!-- Hero Section - Versão Simplificada -->
            <section class="hero" style="background-image: url('<?php echo $HERO_IMAGE; ?>'); min-height: 100vh; display: flex; align-items: center; padding: 120px 24px 80px; background-size: cover; background-position: center; position: relative; color: #fffdfa;">
                <div style="position: absolute; inset: 0; background: linear-gradient(90deg, rgba(5,13,22,.95) 0%, rgba(5,13,22,.72) 47%, rgba(5,13,22,.15) 100%);"></div>
                <div class="hero-content" style="position: relative; z-index: 1; max-width: 1180px; margin: 0 auto; width: 100%;">
                    <p style="color: #ff7f00; font-size: 11px; letter-spacing: .2em; font-weight: 700; text-transform: uppercase; margin-bottom: 16px;">
                        <i class="bi bi-stars"></i> LOCAÇÃO PREMIUM
                    </p>
                    <h1 style="font-family: 'Playfair Display', Georgia, serif; font-size: clamp(48px, 6.2vw, 86px); font-weight: 500; letter-spacing: -.055em; line-height: .98; max-width: 760px;">
                        O veículo certo para uma jornada <em style="color: #ff7f00; font-style: italic;">excepcional.</em>
                    </h1>
                    <p style="max-width: 525px; margin: 28px 0 0; font-size: 17px; line-height: 1.75;">
                        Uma frota selecionada, condições transparentes e atendimento dedicado para que cada trajeto seja memorável.
                    </p>
                    <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 36px;">
                        <a class="button" href="#veiculos" style="display: inline-flex; align-items: center; gap: 13px; padding: 0 23px; min-height: 52px; background: #ff7f00; color: #fff; border: 1px solid transparent; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; text-decoration: none; border-radius: 4px;">
                            <span>Ver veículos</span><i class="bi bi-arrow-right"></i>
                        </a>
                        <a class="button" href="#cadastro" style="display: inline-flex; align-items: center; gap: 13px; padding: 0 23px; min-height: 52px; background: rgba(7,18,30,.2); color: #fffdfa; border: 1px solid rgba(255,255,255,.14); font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; text-decoration: none; border-radius: 4px;">
                            <i class="bi bi-person-plus"></i><span>Cadastre-se</span>
                        </a>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 24px; margin-top: 48px; font-size: 12px;">
                        <span><i class="bi bi-shield-check" style="color: #ff7f00;"></i> Frota revisada</span>
                        <span><i class="bi bi-headset" style="color: #ff7f00;"></i> Atendimento dedicado</span>
                    </div>
                </div>
            </section>




            <!-- Veículos Section - Versão Simplificada -->
            <section class="vehicles-section section-space" id="veiculos" style="padding: 120px max(24px, calc((100vw - 1180px)/2)); background: var(--canvas);">
                <div style="max-width: 650px; text-align: center; margin: 0 auto 42px;">
                    <p style="color: #ff7f00; font-size: 11px; letter-spacing: .2em; font-weight: 700; text-transform: uppercase;">Frota selecionada</p>
                    <h2 style="font-family: 'Playfair Display', Georgia, serif; font-size: clamp(40px, 5vw, 60px); letter-spacing: -.045em; line-height: 1; font-weight: 500; margin: 0;">Veículos</h2>
                    <p style="margin: 17px auto 0; color: var(--muted); font-size: 16px; line-height: 1.65;">Encontre o equilíbrio perfeito entre design, performance e conveniência.</p>
                </div>




                <div style="max-width: 1180px; margin: 0 auto 42px;">
                    <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 8px;">
                        <button type="button" class="filter-button filter-button--active" onclick="filterCategory('todos', this)" style="display: inline-flex; gap: 8px; align-items: center; padding: 11px 15px; background: #333; border: 1px solid #ded9ce; color: #fff; font-size: 12px; font-weight: 700; border-radius: 4px;">
                            <i class="bi bi-grid-3x3-gap" style="color: #ff7f00;"></i> Todos
                        </button>
                        <?php foreach ($categorias as $cat): ?>
                            <button type="button" class="filter-button" onclick="filterCategory('<?php echo htmlspecialchars($cat['slug']); ?>', this)" style="display: inline-flex; gap: 8px; align-items: center; padding: 11px 15px; background: transparent; border: 1px solid #ded9ce; color: #243345; font-size: 12px; font-weight: 700; border-radius: 4px;">
                                <i class="bi bi-car-front" style="color: #ff7f00;"></i> <?php echo htmlspecialchars($cat['nome']); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 220px; gap: 10px; max-width: 690px; margin: 24px auto 0;">
                        <div style="min-height: 50px; display: flex; align-items: center; gap: 10px; padding: 0 15px; border: 1px solid #ded9ce; background: #fffdfa; color: #ff7f00; border-radius: 4px;">
                            <i class="bi bi-search"></i>
                            <input type="text" id="busca-veiculo" placeholder="Buscar por modelo ou marca" onkeyup="searchVehicles()" style="width: 100%; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 14px;">
                        </div>
                        <div style="min-height: 50px; display: flex; align-items: center; gap: 10px; padding: 0 15px; border: 1px solid #ded9ce; background: #fffdfa; color: #ff7f00; border-radius: 4px;">
                            <i class="bi bi-sliders2"></i>
                            <select id="select-categoria" onchange="filterCategory(this.value)" style="width: 100%; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 14px; appearance: none;">
                                <option value="todos">Todas Categorias</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat['slug']); ?>"><?php echo htmlspecialchars($cat['nome']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>




                <div class="vehicle-grid" id="vehicle-container" style="max-width: 1180px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin: 0 auto;">
                    <?php foreach ($veiculos as $v): ?>
                        <article class="vehicle-card" data-category="<?php echo htmlspecialchars($v['categoria_slug']); ?>" data-name="<?php echo htmlspecialchars(strtolower($v['marca'] . ' ' . $v['modelo'])); ?>" style="overflow: hidden; background: #fffdfa; box-shadow: 0 8px 20px rgba(7,18,30,.05); border-radius: 8px;">
                            <div class="vehicle-visual" style="min-height: 246px; position: relative; padding: 18px; background-color: #07121e; background-image: linear-gradient(180deg, rgba(5, 12, 20, 0.04) 20%, rgba(5, 12, 20, 0.9) 100%), url('<?php echo htmlspecialchars($v['imagemUrl'] ?: 'assets/images/veiculo-padrao.jpg'); ?>'); background-size: cover; background-position: center; color: #fffdfa;">
                                <span class="vehicle-category" style="position: absolute; top: 18px; left: 18px; padding: 6px 9px; border: 1px solid rgba(255,255,255,.14); background: rgba(7,18,30,.45); color: #fffdfa; font-size: 9px; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; backdrop-filter: blur(8px); border-radius: 4px;"><?php echo htmlspecialchars($v['categoria_nome']); ?></span>
                                <span class="vehicle-year" style="position: absolute; top: 18px; right: 18px; padding: 6px 9px; border: 1px solid rgba(255,255,255,.14); background: rgba(7,18,30,.45); color: #ff7f00; font-size: 9px; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; backdrop-filter: blur(8px); border-radius: 4px;"><?php echo htmlspecialchars($v['ano']); ?></span>
                                <div class="vehicle-title-overlay" style="position: absolute; left: 20px; right: 20px; bottom: 18px;">
                                    <p style="margin: 0 0 2px; color: #ff7f00; font-size: 11px; font-weight: 700; letter-spacing: .15em; text-transform: uppercase;"><?php echo htmlspecialchars($v['marca']); ?></p>
                                    <h3 style="margin: 0; font-family: 'Playfair Display', Georgia, serif; font-size: 32px; font-weight: 500; letter-spacing: -.035em;"><?php echo htmlspecialchars($v['modelo']); ?></h3>
                                </div>
                            </div>
                            <div class="vehicle-body" style="padding: 20px;">
                                <p class="vehicle-description" style="min-height: 45px; margin: 0; color: #667283; font-size: 13px; line-height: 1.65;"><?php echo htmlspecialchars($v['descricao'] ?: 'Uma escolha refinada para a sua próxima jornada.'); ?></p>
                                <div class="vehicle-specs" style="display: flex; flex-wrap: wrap; gap: 8px 11px; padding: 17px 0; margin-top: 14px; border-top: 1px solid #ded9ce; border-bottom: 1px solid #ded9ce; color: #243345; font-size: 11px;">
                                    <span><i class="bi bi-gear-wide-connected" style="color: #ff7f00;"></i> <?php echo $v['transmissao'] == 'automatico' ? 'Automático' : 'Manual'; ?></span>
                                    <span><i class="bi bi-fuel-pump" style="color: #ff7f00;"></i> <?php echo ucfirst($v['combustivel']); ?></span>
                                    <span><i class="bi bi-people" style="color: #ff7f00;"></i> <?php echo $v['passageiros']; ?> lugares</span>
                                </div>
                                <div class="vehicle-footer" style="display: flex; align-items: flex-end; justify-content: space-between; gap: 10px; padding-top: 18px;">
                                    <div><small style="display: block; margin-bottom: 2px; color: #667283; font-size: 10px; letter-spacing: .08em; text-transform: uppercase;">A partir de</small><strong style="color: var(--ink); font-family: 'Playfair Display', Georgia, serif; font-size: 26px; line-height: 1; font-weight: 500;">R$ <?php echo number_format($v['diaria'], 0, ',', '.'); ?><span style="margin-left: 3px; color: #667283; font-family: 'DM Sans', Arial, sans-serif; font-size: 11px; font-weight: 400;">/dia</span></strong></div>
                                    <?php if ($usuario): ?>
                                        <button class="vehicle-action" onclick="alert('Funcionalidade de reserva em desenvolvimento.')" style="display: grid; place-items: center; width: 42px; height: 42px; color: #fffdfa; background: #333; border: 0; font-size: 18px; border-radius: 4px;">
                                            <i class="bi bi-arrow-up-right"></i>
                                        </button>
                                    <?php else: ?>
                                        <button class="vehicle-action" onclick="toggleLoginModal(true)" style="display: grid; place-items: center; width: 42px; height: 42px; color: #fffdfa; background: #333; border: 0; font-size: 18px; border-radius: 4px;">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div id="no-results" style="display: none; grid-column: 1/-1; padding: 52px; color: #667283; text-align: center; border: 1px dashed #ded9ce; border-radius: 8px;">
                    <i class="bi bi-car-front" style="color: #ff7f00; font-size: 30px;"></i>
                    <p style="margin: 10px 0;">Nenhum veículo foi encontrado com estes filtros.</p>
                    <button type="button" onclick="resetFilters()" style="color: var(--ink); background: transparent; border: 0; border-bottom: 1px solid #ff7f00; font-size: 13px; padding: 4px 0;">Limpar filtros</button>
                </div>
            </section>




            <!-- História Section - Versão Simplificada -->
            <section class="history-section" id="historia" style="display: grid; grid-template-columns: minmax(0, .92fr) minmax(0, 1.08fr); align-items: stretch; background: #0b1725; color: #fffdfa;">
                <div class="history-photo-wrap" style="min-height: 670px; position: relative; overflow: hidden;">
                    <img src="<?php echo $FLEET_IMAGE; ?>" alt="Nossa História" class="history-photo" style="width: 100%; height: 100%; position: absolute; inset: 0; object-fit: cover; filter: saturate(.7) contrast(1.08);" loading="lazy">
                    <div style="position: absolute; z-index: 1; right: 34px; bottom: 34px; display: flex; align-items: center; gap: 9px; padding: 17px 20px; background: #ff7f00; color: #fffdfa; border-radius: 4px;">
                        <strong style="font-family: 'Playfair Display', Georgia, serif; font-size: 38px; line-height: .8; font-weight: 500;">10+</strong><span style="font-size: 10px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase;">anos</span>
                    </div>
                </div>
                <div class="history-content" style="padding: 104px clamp(32px, 7vw, 110px);">
                    <p style="color: #ff7f00; font-size: 11px; letter-spacing: .2em; font-weight: 700; text-transform: uppercase; margin: 0 0 16px;">Nossa trajetória</p>
                    <h2 style="font-family: 'Playfair Display', Georgia, serif; font-size: clamp(40px, 5vw, 60px); letter-spacing: -.045em; line-height: 1; font-weight: 500; margin: 0; color: #fffdfa;">Nossa História</h2>
                    <p style="margin: 25px 0 40px; color: #fffdfa; font-size: 16px; line-height: 1.8;">Nascemos da convicção de que alugar um veículo pode ser uma experiência simples, elegante e tão bem conduzida quanto o próprio caminho.</p>
                    <div style="display: grid; gap: 18px;">
                        <article style="display: grid; grid-template-columns: 40px 1fr; gap: 15px; padding-bottom: 18px; border-bottom: 1px solid rgba(255,255,255,.14);">
                            <i class="bi bi-compass" style="display: grid; width: 36px; height: 36px; place-items: center; border: 1px solid #ff7f00; color: #ff7f00; border-radius: 4px;"></i>
                            <div><h3 style="margin: 0 0 5px; color: #fffdfa; font-family: 'Playfair Display', Georgia, serif; font-size: 20px; font-weight: 500;">Como começou</h3><p style="margin: 0; color: #fffdfa; font-size: 13px; line-height: 1.65;">Com escuta atenta e uma seleção criteriosa de veículos para quem valoriza cada detalhe.</p></div>
                        </article>
                        <article style="display: grid; grid-template-columns: 40px 1fr; gap: 15px; padding-bottom: 18px; border-bottom: 1px solid rgba(255,255,255,.14);">
                            <i class="bi bi-bullseye" style="display: grid; width: 36px; height: 36px; place-items: center; border: 1px solid #ff7f00; color: #ff7f00; border-radius: 4px;"></i>
                            <div><h3 style="margin: 0 0 5px; color: #fffdfa; font-family: 'Playfair Display', Georgia, serif; font-size: 20px; font-weight: 500;">Nossos objetivos</h3><p style="margin: 0; color: #fffdfa; font-size: 13px; line-height: 1.65;">Oferecer mobilidade confiável, transparente e alinhada ao ritmo de cada cliente.</p></div>
                        </article>
                        <article style="display: grid; grid-template-columns: 40px 1fr; gap: 15px; padding-bottom: 18px; border-bottom: 0;">
                            <i class="bi bi-eye" style="display: grid; width: 36px; height: 36px; place-items: center; border: 1px solid #ff7f00; color: #ff7f00; border-radius: 4px;"></i>
                            <div><h3 style="margin: 0 0 5px; color: #fffdfa; font-family: 'Playfair Display', Georgia, serif; font-size: 20px; font-weight: 500;">Nossa visão</h3><p style="margin: 0; color: #fffdfa; font-size: 13px; line-height: 1.65;">Ser a escolha natural para experiências de locação com padrão superior.</p></div>
                        </article>
                    </div>
                </div>
            </section>




            <!-- Processo Section - Versão Simplificada -->
            <section class="process-section section-space" id="processo" style="padding: 120px max(24px, calc((100vw - 1180px)/2)); background: var(--paper);">
                <div style="max-width: 650px; text-align: center; margin: 0 auto 42px;">
                    <p style="color: #ff7f00; font-size: 11px; letter-spacing: .2em; font-weight: 700; text-transform: uppercase;">Uma jornada sem atritos</p>
                    <h2 style="font-family: 'Playfair Display', Georgia, serif; font-size: clamp(40px, 5vw, 60px); letter-spacing: -.045em; line-height: 1; font-weight: 500; margin: 0;">Processo</h2>
                    <p style="margin: 17px auto 0; color: var(--muted); font-size: 16px; line-height: 1.65;">Da escolha à retirada, cada etapa foi desenhada para ser clara e objetiva.</p>
                </div>
                <div style="max-width: 1180px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; margin: 0 auto; border-top: 1px solid #ded9ce; border-bottom: 1px solid #ded9ce;">
                    <div style="position: relative; padding: 33px 26px 32px; border-right: 1px solid #ded9ce;">
                        <span style="color: #ff7f00; font-family: 'Playfair Display', Georgia, serif; font-size: 17px;">01</span>
                        <i class="bi bi-car-front" style="display: block; margin: 30px 0 20px; color: var(--ink); font-size: 28px;"></i>
                        <h3 style="margin: 0 0 11px; font-family: 'Playfair Display', Georgia, serif; font-size: 23px; font-weight: 500; line-height: 1.1;">Escolha o veículo</h3>
                        <p style="margin: 0; color: #667283; font-size: 13px; line-height: 1.7;">Explore a frota e encontre a opção ideal para sua agenda.</p>
                    </div>
                    <div style="position: relative; padding: 33px 26px 32px; border-right: 1px solid #ded9ce;">
                        <span style="color: #ff7f00; font-family: 'Playfair Display', Georgia, serif; font-size: 17px;">02</span>
                        <i class="bi bi-person-vcard" style="display: block; margin: 30px 0 20px; color: var(--ink); font-size: 28px;"></i>
                        <h3 style="margin: 0 0 11px; font-family: 'Playfair Display', Georgia, serif; font-size: 23px; font-weight: 500; line-height: 1.1;">Faça seu cadastro</h3>
                        <p style="margin: 0; color: #667283; font-size: 13px; line-height: 1.7;">Informe seus dados de forma segura e conclua seu acesso.</p>
                    </div>
                    <div style="position: relative; padding: 33px 26px 32px; border-right: 1px solid #ded9ce;">
                        <span style="color: #ff7f00; font-family: 'Playfair Display', Georgia, serif; font-size: 17px;">03</span>
                        <i class="bi bi-pencil-square" style="display: block; margin: 30px 0 20px; color: var(--ink); font-size: 28px;"></i>
                        <h3 style="margin: 0 0 11px; font-family: 'Playfair Display', Georgia, serif; font-size: 23px; font-weight: 500; line-height: 1.1;">Assine o contrato</h3>
                        <p style="margin: 0; color: #667283; font-size: 13px; line-height: 1.7;">Tudo digital, rápido e com total transparência nas condições.</p>
                    </div>
                    <div style="position: relative; padding: 33px 26px 32px; border-right: 0;">
                        <span style="color: #ff7f00; font-family: 'Playfair Display', Georgia, serif; font-size: 17px;">04</span>
                        <i class="bi bi-key" style="display: block; margin: 30px 0 20px; color: var(--ink); font-size: 28px;"></i>
                        <h3 style="margin: 0 0 11px; font-family: 'Playfair Display', Georgia, serif; font-size: 23px; font-weight: 500; line-height: 1.1;">Retire o veículo</h3>
                        <p style="margin: 0; color: #667283; font-size: 13px; line-height: 1.7;">Sua jornada começa aqui com toda a segurança e suporte.</p>
                    </div>
                </div>
            </section>




            <!-- Cadastro Section - Versão Simplificada -->
            <?php if (!$usuario): ?>
            <section class="signup-section" id="cadastro" style="display: grid; grid-template-columns: 1fr 1fr; gap: clamp(36px, 8vw, 130px); padding: 105px max(24px, calc((100vw - 1040px)/2)); background: var(--cor-fundo-claro);">
                <div class="signup-intro">
                    <p style="color: #ff7f00; font-size: 11px; letter-spacing: .2em; font-weight: 700; text-transform: uppercase; margin: 0 0 16px;">Comece agora</p>
                    <h2 style="font-family: 'Playfair Display', Georgia, serif; font-size: clamp(40px, 5vw, 60px); letter-spacing: -.045em; line-height: 1; font-weight: 500; margin: 0;">Crie sua conta</h2>
                    <p style="max-width: 410px; margin: 24px 0 0; color: var(--muted); line-height: 1.75;">Junte-se à LocaFácil e tenha acesso a uma experiência de locação simplificada e exclusiva.</p>
                    <div style="display: grid; gap: 13px; margin-top: 33px; color: var(--ink-soft); font-size: 13px;">
                        <span><i class="bi bi-check-circle" style="color: #ff7f00;"></i> Acesso rápido a reservas</span>
                        <span><i class="bi bi-check-circle" style="color: #ff7f00;"></i> Histórico de locações</span>
                        <span><i class="bi bi-check-circle" style="color: #ff7f00;"></i> Atendimento prioritário</span>
                    </div>
                </div>
                <form class="signup-form" onsubmit="handleCadastro(event)" style="display: grid; grid-template-columns: 1fr 1fr; gap: 17px; padding: 32px; background: var(--paper); box-shadow: 0 20px 60px rgba(7, 18, 30, 0.12); border-radius: 8px;">
                    <?php echo criarCampoCSRF(); ?>
                    <div style="grid-column: 1 / -1;">
                        <label style="display: block; margin-bottom: 8px; color: var(--ink-soft); font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;">Nome Completo</label>
                        <div style="display: flex; gap: 10px; align-items: center; min-height: 48px; padding: 0 13px; border: 1px solid #ded9ce; background: var(--cor-fundo-claro); color: #ff7f00; border-radius: 4px;">
                            <i class="bi bi-person"></i><input type="text" id="reg-nome" required style="min-width: 0; width: 100%; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 13px;">
                        </div>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; color: var(--ink-soft); font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;">E-mail</label>
                        <div style="display: flex; gap: 10px; align-items: center; min-height: 48px; padding: 0 13px; border: 1px solid #ded9ce; background: var(--cor-fundo-claro); color: #ff7f00; border-radius: 4px;">
                            <i class="bi bi-envelope"></i><input type="email" id="reg-email" required style="min-width: 0; width: 100%; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 13px;">
                        </div>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; color: var(--ink-soft); font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;">Telefone</label>
                        <div style="display: flex; gap: 10px; align-items: center; min-height: 48px; padding: 0 13px; border: 1px solid #ded9ce; background: var(--cor-fundo-claro); color: #ff7f00; border-radius: 4px;">
                            <i class="bi bi-telephone"></i><input type="tel" id="reg-telefone" required style="min-width: 0; width: 100%; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 13px;">
                        </div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label style="display: block; margin-bottom: 8px; color: var(--ink-soft); font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;">Senha</label>
                        <div style="display: flex; gap: 10px; align-items: center; min-height: 48px; padding: 0 13px; border: 1px solid #ded9ce; background: var(--cor-fundo-claro); color: #ff7f00; border-radius: 4px;">
                            <i class="bi bi-lock"></i><input type="password" id="reg-senha" required minlength="8" style="min-width: 0; width: 100%; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 13px;">
                        </div>
                        <small style="color: var(--muted); font-size: 12px; margin-top: 5px; display: block;">Mínimo 8 caracteres, com letra maiúscula e número.</small>
                    </div>
                    <button type="submit" style="grid-column: 1 / -1; min-height: 52px; display: inline-flex; align-items: center; justify-content: center; gap: 13px; padding: 0 23px; border: 1px solid transparent; background: #ff7f00; color: #fffdfa; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; border-radius: 4px;">Criar minha conta</button>
                    <p style="grid-column: 1 / -1; text-align: center; font-size: 13px; color: var(--muted);">Já possui conta? <a href="javascript:void(0)" onclick="toggleLoginModal(true)" style="color: #ff7f00; font-weight: 700;">Fazer login</a></p>
                </form>
            </section>
            <?php endif; ?>
        </main>




        <footer class="site-footer" style="padding: 80px max(24px, calc((100vw - 1180px)/2)); background: #0b1725; color: #fffdfa; text-align: center;">
            <div style="display: flex; flex-direction: column; align-items: center; gap: 32px;">
                <a class="brand" href="#inicio" style="display: inline-flex; align-items: center; gap: 10px; flex-shrink: 0; color: #fffdfa; text-decoration: none;">
                    <span style="display: grid; width: 36px; height: 36px; place-items: center; border: 1px solid #ff7f00; color: #ff7f00; font-size: 17px; border-radius: 4px;"><i class="bi bi-car-front-fill"></i></span>
                    <span style="font-family: 'Playfair Display', Georgia, serif; font-size: 25px; letter-spacing: -.04em; line-height: 1;">loca<span style="color: #ff7f00;">fácil</span></span>
                </a>
                <p style="color: #667283; font-size: 12px; letter-spacing: .04em;">&copy; <?php echo date('Y'); ?> LocaFácil Aluguel de Carros. Todos os direitos reservados.</p>
            </div>
        </footer>




        <!-- Login Modal -->
        <div class="login-modal" id="login-modal" style="display: none; position: fixed; inset: 0; z-index: 100; display: none; place-items: center; padding: 24px; background: rgba(7,18,30,.8); backdrop-filter: blur(8px);">
            <div style="width: min(440px, 100%); position: relative; padding: 48px; background: var(--paper); box-shadow: 0 20px 60px rgba(7, 18, 30, 0.12); border-radius: 8px;">
                <button class="login-modal-close" onclick="toggleLoginModal(false)" style="position: absolute; top: 20px; right: 20px; width: 32px; height: 32px; display: grid; place-items: center; color: var(--muted); background: transparent; border: 0; font-size: 24px; line-height: 1;">×</button>
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-size: clamp(40px, 5vw, 60px); letter-spacing: -.045em; line-height: 1; font-weight: 500; margin: 0 0 32px; text-align: center;">Login</h2>
                <form onsubmit="handleLogin(event)">
                    <?php echo criarCampoCSRF(); ?>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: var(--ink-soft); font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;">E-mail</label>
                        <div style="display: flex; gap: 10px; align-items: center; min-height: 48px; padding: 0 13px; border: 1px solid #ded9ce; background: var(--cor-fundo-claro); color: #ff7f00; border-radius: 4px;">
                            <i class="bi bi-envelope"></i><input type="email" id="login-email" required style="min-width: 0; width: 100%; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 13px;">
                        </div>
                    </div>
                    <div style="margin-bottom: 32px;">
                        <label style="display: block; margin-bottom: 8px; color: var(--ink-soft); font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;">Senha</label>
                        <div style="display: flex; gap: 10px; align-items: center; min-height: 48px; padding: 0 13px; border: 1px solid #ded9ce; background: var(--cor-fundo-claro); color: #ff7f00; border-radius: 4px;">
                            <i class="bi bi-lock"></i><input type="password" id="login-senha" required style="min-width: 0; width: 100%; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 13px;">
                        </div>
                    </div>
                    <button type="submit" style="width: 100%; min-height: 52px; display: inline-flex; align-items: center; justify-content: center; gap: 13px; padding: 0 23px; border: 1px solid transparent; background: #ff7f00; color: #fffdfa; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; border-radius: 4px;">Entrar</button>
                </form>
            </div>
        </div>
    </div>




    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
   
    <!-- JS Customizado -->
    <script src="assets/js/main.js"></script>
   
    <script>
        // Inicializar tema
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.documentElement.setAttribute('data-bs-theme', 'dark');
                document.getElementById('theme-icon').className = 'bi bi-sun-fill';
            }
        });
       
        function toggleTheme() {
            const html = document.documentElement;
            const icon = document.getElementById('theme-icon');
           
            if (html.getAttribute('data-bs-theme') === 'dark') {
                html.removeAttribute('data-bs-theme');
                icon.className = 'bi bi-moon-fill';
                localStorage.setItem('theme', 'light');
            } else {
                html.setAttribute('data-bs-theme', 'dark');
                icon.className = 'bi bi-sun-fill';
                localStorage.setItem('theme', 'dark');
            }
        }


        // Menu responsivo e recursos de acessibilidade
        function toggleMobileMenu() {
            const nav = document.getElementById('nav-menu');
            const button = document.querySelector('.menu-button');
            const open = nav.classList.toggle('is-open');
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            button.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
            document.getElementById('menu-icon').className = open ? 'bi bi-x-lg' : 'bi bi-list';
        }


        function toggleAccessibilityPanel() {
            const panel = document.getElementById('accessibility-panel');
            const button = document.querySelector('.accessibility-toggle');
            const open = panel.classList.toggle('is-open');
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        }


        function toggleAccessibility(className) {
            document.body.classList.toggle(className);
            localStorage.setItem(className, document.body.classList.contains(className) ? '1' : '0');
        }


        function resetAccessibility() {
            ['a11y-large-text', 'a11y-contrast', 'a11y-grayscale', 'a11y-underline-links', 'a11y-reduced-motion'].forEach(function(className) {
                document.body.classList.remove(className);
                localStorage.removeItem(className);
            });
        }


        document.addEventListener('DOMContentLoaded', function() {
            ['a11y-large-text', 'a11y-contrast', 'a11y-grayscale', 'a11y-underline-links', 'a11y-reduced-motion'].forEach(function(className) {
                if (localStorage.getItem(className) === '1') document.body.classList.add(className);
            });
            document.querySelectorAll('#nav-menu a').forEach(function(link) {
                link.addEventListener('click', function() {
                    const nav = document.getElementById('nav-menu');
                    if (nav.classList.contains('is-open')) toggleMobileMenu();
                });
            });
        });
    </script>
</body>
</html>





