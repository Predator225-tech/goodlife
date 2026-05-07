<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'CommeJ aime') ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Space+Grotesk:wght@400;500;700&display=swap');

        :root {
            --bg: #f5efe4;
            --bg-soft: #fffaf1;
            --ink: #1f2a2c;
            --accent: #d97706;
            --accent-dark: #b45309;
            --mint: #0f766e;
            --danger: #b91c1c;
            --card: #ffffff;
            --shadow: 0 16px 50px rgba(20, 20, 20, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            color: var(--ink);
            min-height: 100vh;
            background:
                radial-gradient(circle at 5% 0%, rgba(217, 119, 6, 0.2), transparent 35%),
                radial-gradient(circle at 95% 20%, rgba(15, 118, 110, 0.16), transparent 40%),
                linear-gradient(140deg, var(--bg) 0%, var(--bg-soft) 100%);
            animation: fadeIn 450ms ease-out;
        }

        .container {
            width: min(980px, 92vw);
            margin: 32px auto;
        }

        .card {
            background: var(--card);
            border-radius: 20px;
            padding: 24px;
            box-shadow: var(--shadow);
        }

        h1,
        h2,
        h3 {
            font-family: 'Fraunces', serif;
            margin-top: 0;
            letter-spacing: 0.3px;
        }

        .topbar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .topbar-right {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .topbar a {
            text-decoration: none;
            color: var(--ink);
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(31, 42, 44, 0.12);
            border-radius: 999px;
            padding: 8px 14px;
            transition: 0.2s ease;
            font-size: 0.9em;
        }

        .topbar a:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
        }

        .user-info {
            display: flex;
            gap: 8px;
            align-items: center;
            padding: 8px 12px;
            background: rgba(217, 119, 6, 0.1);
            border-radius: 999px;
            font-size: 0.9em;
            font-weight: 500;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: inline-block;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            font: inherit;
        }

        button,
        .btn {
            background: var(--accent);
            color: #fff;
            border: none;
            cursor: pointer;
            transition: 0.2s ease;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        button:hover,
        .btn:hover {
            background: var(--accent-dark);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: var(--mint);
        }

        .alert {
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .kpi {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 14px;
            padding: 12px;
        }

        .muted {
            opacity: 0.8;
            font-size: 0.95rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .container {
                margin: 16px auto;
            }

            .card {
                padding: 16px;
            }

            .topbar {
                flex-direction: column;
            }

            .topbar-left,
            .topbar-right {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <nav class="topbar">
            <div class="topbar-left">
                <a href="<?= site_url('/') ?>">Accueil</a>
                <?php if (session()->get('user_id')): ?>
                    <?php if (session()->get('user_role') === 'admin'): ?>
                        <a href="<?= site_url('/back/dashboard') ?>">Admin Dashboard</a>
                        <a href="<?= site_url('/back/regimes') ?>">Regimes</a>
                        <a href="<?= site_url('/back/sports') ?>">Sports</a>
                        <a href="<?= site_url('/back/wallet') ?>">Wallet</a>
                    <?php else: ?>
                        <a href="<?= site_url('/front/program') ?>">Programme</a>
                        <a href="<?= site_url('/front/health') ?>">Profil</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="topbar-right">
                <?php if (session()->get('user_id')): ?>
                    <a href="<?= site_url('/front/credit') ?>" style="
                        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
                        color: white !important;
                        font-weight: 700;
                        padding: 8px 16px;
                        border: none !important;
                        font-size: 0.95em;
                        box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3);
                    ">
                        💰 <?= number_format((float) (session()->get('user_solde') ?? 0), 0, ',', ' ') ?> Ar
                    </a>
                    <div class="user-info">
                        <?= esc(session()->get('user_name') ?? 'Utilisateur') ?>
                    </div>
                    <a href="<?= site_url('/front/account') ?>">Mon compte</a>
                    <a href="<?= site_url('/auth/logout') ?>" style="background: rgba(185, 28, 28, 0.1); color: var(--danger);">Deconnexion</a>
                <?php else: ?>
                    <a href="<?= site_url('/auth/login') ?>">Connexion</a>
                    <a href="<?= site_url('/auth/register') ?>">Inscription</a>
                <?php endif; ?>
            </div>
        </nav>
