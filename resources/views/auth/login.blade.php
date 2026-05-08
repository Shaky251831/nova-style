<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Style - Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Georgia', serif; display: flex; height: 100vh; }

        /* LADO IZQUIERDO */
        .left-panel {
            width: 42%;
            background: #2a2a2a;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 40px;
        }
        .left-logo {
            color: white;
            font-size: 24px;
            letter-spacing: 4px;
            font-weight: bold;
        }
        .left-image {
            width: 100%;
            max-width: 400px;
            height: 350px;
            border: 2px dashed #555;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #aaa;
            font-size: 16px;
            border-radius: 8px;
        }
        .left-image span { font-size: 13px; color: #777; margin-top: 8px; }
        .left-footer { text-align: center; }
        .left-quote {
            color: #ccc;
            font-style: italic;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 10px;
        }
        .left-copy { color: #777; font-size: 12px; }

        /* LADO DERECHO */
        .right-panel {
            width: 58%;
            background: #f8f8f8;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .right-logo-box {
            width: 120px;
            height: 120px;
            border: 2px dashed #ccc;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aaa;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .right-title {
            font-size: 24px;
            letter-spacing: 4px;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 30px;
        }

        /* TABS */
        .tabs {
            display: flex;
            background: #e8e8e8;
            border-radius: 50px;
            padding: 4px;
            margin-bottom: 30px;
        }
        .tab {
            padding: 10px 30px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 15px;
            color: #666;
            border: none;
            background: transparent;
        }
        .tab.active {
            background: #1a1a1a;
            color: white;
        }

        /* FORMULARIO */
        .form-group { width: 100%; max-width: 450px; margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            background: white;
            outline: none;
        }
        .form-input:focus { border-color: #1a1a1a; }

        .btn-login {
            width: 100%;
            max-width: 450px;
            padding: 18px;
            background: #1a1a1a;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            cursor: pointer;
            letter-spacing: 1px;
            margin-top: 10px;
        }
        .btn-login:hover { background: #333; }

        .register-link {
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
        .register-link a {
            color: #1a1a1a;
            font-weight: bold;
            text-decoration: none;
        }
        .register-link a:hover { text-decoration: underline; }

        .error-msg {
            width: 100%;
            max-width: 450px;
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <!-- LADO IZQUIERDO -->
    <div class="left-panel">
        <div class="left-logo">NOVA STYLE</div>

        <div class="left-image">
            [imagen]
            <span>( &lt;img&gt; )</span>
        </div>

        <div class="left-footer">
            <p class="left-quote">"La elegancia es la única belleza<br>que nunca se desvanece."</p>
            <p class="left-copy">Nova Style® Todos los derechos reservados 2026©.</p>
        </div>
    </div>

    <!-- LADO DERECHO -->
    <div class="right-panel">
        <div class="right-logo-box">[ Logo ]</div>
        <h1 class="right-title">NOVA STYLE</h1>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active" onclick="setTab('clientes')">Clientes</button>
            <button class="tab" onclick="setTab('personal')">Personal</button>
        </div>

        <!-- Errores -->
        @if($errors->any())
            <div class="error-msg">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Formulario -->
        <form method="POST" action="{{ route('login') }}" style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            @csrf

            <div class="form-group">
                <label class="form-label">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    placeholder="ejemplo@correo.com"
                    class="form-input" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password"
                    placeholder="......"
                    class="form-input" required>
            </div>

            <button type="submit" class="btn-login">
                Iniciar sesión
            </button>
        </form>

        <p class="register-link">
            ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a>
        </p>
    </div>

    <script>
        function setTab(tab) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            event.target.classList.add('active');
        }
    </script>

</body>
</html>