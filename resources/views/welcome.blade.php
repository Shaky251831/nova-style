<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Style</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; background: #f5f5f0; }

        /* NAVBAR */
        nav {
            background: #1a1a1a;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            color: white;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 3px;
        }
        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            letter-spacing: 2px;
        }
        .nav-links a:hover { text-decoration: underline; }
        .btn-login {
            color: white;
            border: 1px solid white;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 13px;
            letter-spacing: 2px;
        }
        .btn-login:hover { background: white; color: black; }

        /* HERO */
        .hero {
            background: #f0ede8;
            padding: 80px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 500px;
        }
        .hero-content { max-width: 500px; }
        .hero-subtitle {
            font-size: 13px;
            letter-spacing: 3px;
            color: #666;
            margin-bottom: 20px;
        }
        .hero-title {
            font-size: 72px;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 20px;
            color: #1a1a1a;
        }
        .hero-date {
            font-size: 13px;
            letter-spacing: 2px;
            color: #666;
            margin-bottom: 40px;
        }
        .hero-buttons { display: flex; gap: 15px; }
        .btn-primary {
            background: #1a1a1a;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            font-size: 13px;
            letter-spacing: 2px;
        }
        .btn-secondary {
            background: transparent;
            color: #1a1a1a;
            border: 1px solid #1a1a1a;
            padding: 15px 30px;
            text-decoration: none;
            font-size: 13px;
            letter-spacing: 2px;
        }
        .hero-image {
            width: 350px;
            height: 300px;
            background: #e8e4df;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
        }

        /* CATEGORIAS */
        .categorias {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
        }
        .categoria-item {
            position: relative;
            cursor: pointer;
        }
        .categoria-img {
            width: 100%;
            height: 200px;
            background: #e8e4df;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 12px;
        }
        .categoria-img:nth-child(1) { background: #e8e3dc; }
        .categoria-nombre {
            text-align: center;
            padding: 15px;
            font-size: 13px;
            letter-spacing: 3px;
            background: white;
            color: #1a1a1a;
        }

        /* BENEFICIOS */
        .beneficios {
            background: #1a1a1a;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            padding: 40px 60px;
            gap: 40px;
        }
        .beneficio-titulo {
            color: white;
            font-size: 13px;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }
        .beneficio-desc {
            color: #aaa;
            font-size: 13px;
            line-height: 1.6;
        }

        /* FOOTER */
        .footer {
            background: #1a1a1a;
            text-align: center;
            padding: 20px;
            border-top: 1px solid #333;
        }
        .footer-arrow { color: white; font-size: 20px; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">NOVA STYLE</div>
        <ul class="nav-links">
            <li><a href="#">ROPA DE CABALLERO</a></li>
            <li><a href="#">ACCESORIOS</a></li>
            <li><a href="#">NIÑOS</a></li>
        </ul>
        <a href="/login" class="btn-login">INICIAR SESIÓN</a>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <p class="hero-subtitle">COLECCIÓN OTOÑO 2026</p>
            <h1 class="hero-title">40% DE<br>DESCUENTO<br>EN TODA LA<br>TIENDA</h1>
            <p class="hero-date">DEL 1 DE MAYO AL 8</p>
            <div class="hero-buttons">
                <a href="/login" class="btn-primary">COMPRAR AHORA</a>
                <a href="#categorias" class="btn-secondary">VER CATÁLOGO</a>
            </div>
        </div>
        <div class="hero-image">[ img ]</div>
    </section>

    <!-- CATEGORIAS -->
    <section class="categorias" id="categorias">
        <div class="categoria-item">
            <div class="categoria-img">[ img ]</div>
            <div class="categoria-nombre">NOVEDADES</div>
        </div>
        <div class="categoria-item">
            <div class="categoria-img">[ img ]</div>
            <div class="categoria-nombre">ZAPATOS</div>
        </div>
        <div class="categoria-item">
            <div class="categoria-img">[ img ]</div>
            <div class="categoria-nombre">COLLECCIÓN</div>
        </div>
        <div class="categoria-item">
            <div class="categoria-img">[ img ]</div>
            <div class="categoria-nombre">EDICIÓN ESPECIAL</div>
        </div>
    </section>

    <!-- BENEFICIOS -->
    <section class="beneficios">
        <div>
            <p class="beneficio-titulo">ENVÍO GRATIS</p>
            <p class="beneficio-desc">En pedidos mayores a $200 antes de impuestos.</p>
        </div>
        <div>
            <p class="beneficio-titulo">PRICE MATCHING</p>
            <p class="beneficio-desc">Presenta el anuncio del competidor y lo igualamos.</p>
        </div>
        <div>
            <p class="beneficio-titulo">STORE PICK UP</p>
            <p class="beneficio-desc">Compra en línea o recoge en tienda.</p>
        </div>
    </section>

    <!-- FOOTER -->
    <div class="footer">
        <span class="footer-arrow">⌄</span>
    </div>

</body>
</html>