<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — SwiftDrop</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF4D00;
            --primary-dark: #cc3d00;
            --bg: #F5F5F7;
            --white: #FFFFFF;
            --gray: #F0F0F2;
            --border: #E2E2E6;
            --text: #1A1A2E;
            --text-muted: #888899;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            overflow: auto;
        }

        .left-panel {
            width: 55%;
            background: var(--primary);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        .glow {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 40px;
        }

        .logo {
            font-family: 'Syne', sans-serif;
            font-size: 48px;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 8px;
            color: #fff;
        }

        .logo span { color: rgba(255,255,255,0.7); }

        .tagline {
            color: rgba(255,255,255,0.75);
            font-size: 15px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 60px;
        }

        .stats-row {
            display: flex;
            gap: 40px;
            justify-content: center;
            margin-top: 40px;
        }

        .stat { text-align: center; }

        .stat-num {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: #fff;
        }

        .stat-label {
            font-size: 12px;
            color: rgba(255,255,255,0.7);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 4px;
        }

        .floating-cards {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .float-card {
            position: absolute;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 13px;
            color: #fff;
            backdrop-filter: blur(10px);
            animation: float 6s ease-in-out infinite;
        }

        .float-card:nth-child(1) { top: 15%; left: 8%; animation-delay: 0s; }
        .float-card:nth-child(2) { top: 25%; right: 10%; animation-delay: 1.5s; }
        .float-card:nth-child(3) { bottom: 20%; left: 12%; animation-delay: 3s; }
        .float-card:nth-child(4) { bottom: 30%; right: 8%; animation-delay: 4.5s; }

        .float-card .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
        .dot-green { background: #10b981; }
        .dot-white { background: #fff; }
        .dot-blue { background: #93c5fd; }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }

        .right-panel {
            width: 45%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
            position: relative;
            overflow-y: auto;
            background: var(--white);
        }

        .form-box {
            width: 100%;
            max-width: 380px;
        }

        .tabs {
            display: flex;
            gap: 0;
            margin-bottom: 32px;
            background: var(--gray);
            border-radius: 10px;
            padding: 4px;
            border: 1px solid var(--border);
        }

        .tab-btn {
            flex: 1;
            padding: 10px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .tab-btn.active {
            background: var(--primary);
            color: white;
            font-weight: 600;
        }

        .form-title {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 6px;
            color: var(--text);
        }

        .form-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group { margin-bottom: 18px; }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 16px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            background: var(--gray);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 13px 16px 13px 46px;
            color: var(--text);
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(255,77,0,0.08);
        }

        input::placeholder { color: var(--text-muted); }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 16px;
            padding: 0;
        }

        .role-selector {
            display: flex;
            gap: 10px;
        }

        .role-option {
            flex: 1;
            position: relative;
        }

        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
        }

        .role-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 16px 12px;
            background: var(--gray);
            border: 2px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .role-label:hover {
            border-color: rgba(255,77,0,0.4);
        }

        .role-option input[type="radio"]:checked + .role-label {
            border-color: var(--primary);
            background: rgba(255,77,0,0.06);
        }

        .role-icon { font-size: 24px; }

        .role-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .role-desc {
            font-size: 11px;
            color: var(--text-muted);
        }

        .btn-submit {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Syne', sans-serif;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 8px;
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(255,77,0,0.25);
        }

        .error-box {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.3);
            border-left: 3px solid #ef4444;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #dc2626;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-panel {
            display: none;
            animation: fadeInUp 0.4s ease forwards;
        }

        .form-panel.active { display: block; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            color: var(--text-muted);
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
    </style>
</head>
<body>

    <div class="left-panel">
        <div class="grid-bg"></div>
        <div class="glow"></div>

        <div class="floating-cards">
            <div class="float-card">
                <span class="dot dot-green"></span> Livreur disponible · Fès
            </div>
            <div class="float-card">
                <span class="dot dot-white"></span> Colis en cours · Rabat
            </div>
            <div class="float-card">
                <span class="dot dot-blue"></span> 12 nouvelles inscriptions
            </div>
            <div class="float-card">
                <span class="dot dot-green"></span> Livreur disponible · Agadir
            </div>
        </div>

        <div class="brand-content">
            <div class="logo">Swift<span>Drop</span></div>
            <div class="tagline">Plateforme de livraison</div>
            <div class="stats-row">
                <div class="stat">
                    <div class="stat-num">98%</div>
                    <div class="stat-label">Livraisons</div>
                </div>
                <div class="stat">
                    <div class="stat-num">24h</div>
                    <div class="stat-label">Délai moyen</div>
                </div>
                <div class="stat">
                    <div class="stat-num">500+</div>
                    <div class="stat-label">Villes</div>
                </div>
            </div>
        </div>
    </div>

    <div class="right-panel">
        <div class="form-box">

            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('login')">
                    Se connecter
                </button>
                <button class="tab-btn" onclick="switchTab('register')">
                    S'inscrire
                </button>
            </div>

            <?php if($errors->any()): ?>
                <div class="error-box">
                    ⚠️ <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <div class="form-panel active" id="panel-login">
                <div class="form-title">Bon retour 👋</div>
                <div class="form-subtitle">Connectez-vous à votre espace</div>

                <form method="POST" action="/login" autocomplete="off">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label class="form-label">Adresse email</label>
                        <div class="input-wrap">
                            <span class="input-icon">✉</span>
                            <input type="email" name="email"
                                   value="<?php echo e(old('email')); ?>"
                                   placeholder="vous@exemple.com"
                                   autocomplete="off"
                                   required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <div class="input-wrap">
                            <span class="input-icon">🔒</span>
                            <input type="password" name="password"
                                   id="pwd" placeholder="••••••••"
                                   autocomplete="new-password"
                                   required>
                            <button type="button" class="toggle-password"
                                    onclick="togglePwd('pwd')">👁</button>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">
                        Se connecter →
                    </button>
                </form>

                <div class="divider">ou</div>
                <div style="text-align:center; font-size:14px; color:var(--text-muted);">
                    Pas encore de compte ?
                    <a href="#" onclick="switchTab('register')"
                       style="color:var(--primary); text-decoration:none; font-weight:600;">
                        Créer un compte
                    </a>
                </div>
            </div>

            <div class="form-panel" id="panel-register">
                <div class="form-title">Créer un compte 🚀</div>
                <div class="form-subtitle">Rejoignez la plateforme SwiftDrop</div>

                <form method="POST" action="/register" autocomplete="off">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label class="form-label">Nom complet</label>
                        <div class="input-wrap">
                            <span class="input-icon">👤</span>
                            <input type="text" name="name"
                                   value="<?php echo e(old('name')); ?>"
                                   placeholder="Votre nom complet"
                                   autocomplete="off"
                                   required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Adresse email</label>
                        <div class="input-wrap">
                            <span class="input-icon">✉</span>
                            <input type="email" name="email"
                                   value="<?php echo e(old('email')); ?>"
                                   placeholder="vous@exemple.com"
                                   autocomplete="off"
                                   required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Téléphone</label>
                        <div class="input-wrap">
                            <span class="input-icon">📱</span>
                            <input type="text" name="telephone"
                                   value="<?php echo e(old('telephone')); ?>"
                                   placeholder="06XXXXXXXX"
                                   autocomplete="off"
                                   required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <div class="input-wrap">
                            <span class="input-icon">🔒</span>
                            <input type="password" name="password"
                                   id="pwd2" placeholder="••••••••"
                                   autocomplete="new-password"
                                   required>
                            <button type="button" class="toggle-password"
                                    onclick="togglePwd('pwd2')">👁</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirmer le mot de passe</label>
                        <div class="input-wrap">
                            <span class="input-icon">🔒</span>
                            <input type="password" name="password_confirmation"
                                   id="pwd3" placeholder="••••••••"
                                   autocomplete="new-password"
                                   required>
                            <button type="button" class="toggle-password"
                                    onclick="togglePwd('pwd3')">👁</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Je suis un</label>
                        <div class="role-selector">
                            <div class="role-option">
                                <input type="radio" name="role"
                                       id="role-commercant"
                                       value="commercant" checked>
                                <label class="role-label" for="role-commercant">
                                    <span class="role-icon">🏪</span>
                                    <span class="role-name">Commerçant</span>
                                    <span class="role-desc">Je vends et j'envoie des colis</span>
                                </label>
                            </div>
                            <div class="role-option">
                                <input type="radio" name="role"
                                       id="role-livreur"
                                       value="livreur">
                                <label class="role-label" for="role-livreur">
                                    <span class="role-icon">🚚</span>
                                    <span class="role-name">Livreur</span>
                                    <span class="role-desc">Je livre les commandes</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        Créer mon compte →
                    </button>
                </form>

                <div class="divider">ou</div>
                <div style="text-align:center; font-size:14px; color:var(--text-muted);">
                    Déjà un compte ?
                    <a href="#" onclick="switchTab('login')"
                       style="color:var(--primary); text-decoration:none; font-weight:600;">
                        Se connecter
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script>
        function switchTab(tab) {
            document.querySelectorAll('.tab-btn').forEach((btn, i) => {
                btn.classList.toggle('active', (i === 0 && tab === 'login') || (i === 1 && tab === 'register'));
            });
            document.querySelectorAll('.form-panel').forEach(p => p.classList.remove('active'));
            document.getElementById('panel-' + tab).classList.add('active');
        }

        function togglePwd(id) {
            const pwd = document.getElementById(id);
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
        }

        <?php if(old('name') || old('role')): ?>
            switchTab('register');
        <?php endif; ?>
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\Administrator\Pictures\swiftdrop\resources\views/auth/login.blade.php ENDPATH**/ ?>