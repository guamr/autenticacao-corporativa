<?php
    require_once __DIR__ . '/roles.php';
    require_once __DIR__ . '/users.php';

    $roles = getAllRules();


    if (isAuthenticated()) {
        header("Location: dashboard.php");
        exit();
    };
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Corporativo | Acesso</title>
    <style>
        :root {
            color-scheme: light;
            --navy: #14263b;
            --muted: #657489;
            --line: #dce3eb;
            --accent: #2458a6;
            --paper: #ffffff;
            --bg: #f3f6fa;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font: 15px/1.5 system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: var(--navy); background: var(--bg); }
        .shell { max-width: 1080px; margin: 0 auto; padding: 0 28px; }
        header { background: var(--paper); border-bottom: 1px solid var(--line); }
        .header-inner { min-height: 78px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .brand { display: flex; gap: 13px; align-items: center; }
        .brand-mark { width: 40px; height: 40px; background: var(--navy); color: white; border-radius: 9px; display: grid; place-items: center; font-weight: 750; letter-spacing: -.06em; }
        .brand strong { display: block; font-size: 15px; }
        .brand small, .environment { color: var(--muted); font-size: 12px; }
        .environment { border: 1px solid var(--line); padding: 5px 10px; border-radius: 5px; }
        main { padding-block: 64px 40px !important; }
        .eyebrow { text-transform: uppercase; letter-spacing: .13em; font-size: 11px; font-weight: 750; color: var(--accent); margin: 0 0 8px; }
        h1 { font-size: clamp(30px, 5vw, 43px); line-height: 1.12; letter-spacing: -.045em; margin: 0 0 12px; }
        .intro { max-width: 600px; color: var(--muted); margin: 0 0 34px; }
        .forms { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start; }
        .panel { background: var(--paper); border: 1px solid var(--line); border-radius: 12px; padding: 30px; box-shadow: 0 4px 18px #14263b08; }
        .panel:first-child { border-top: 3px solid var(--accent); }
        h2 { margin: 0 0 5px; font-size: 23px; letter-spacing: -.025em; }
        .description { margin: 0 0 25px; color: var(--muted); font-size: 14px; }
        .field { margin-bottom: 17px; }
        label { display: block; font-size: 13px; font-weight: 650; margin-bottom: 6px; }
        input, select { display: block; width: 100%; font: inherit; color: var(--navy); background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; min-height: 44px; padding: 10px 12px; }
        input::placeholder { color: #8491a0; }
        input:focus, select:focus { outline: 2px solid #2458a6; outline-offset: 2px; }
        button { width: 100%; min-height: 45px; margin-top: 7px; border: 1px solid var(--accent); border-radius: 6px; font: inherit; font-weight: 650; cursor: pointer; background: var(--accent); color: white; transition: background .15s ease; }
        button:hover { background: #194782; }
        button:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }
        .secondary { background: white; color: var(--accent); }
        .secondary:hover { background: #eff5fd; }
        .hint { display: block; color: var(--muted); font-size: 12px; margin-top: 5px; }
        .note { border-top: 1px solid var(--line); margin-top: 24px; padding-top: 17px; font-size: 12px; color: var(--muted); }
        footer { color: var(--muted); font-size: 12px; padding-bottom: 26px; }
        @media (max-width: 680px) { .shell { padding-inline: 18px; } main { padding-block: 36px 28px !important; } .forms { grid-template-columns: 1fr; gap: 18px; } .panel { padding: 24px; } .environment { display: none; } }
    </style>
</head>
<body>
    <header>
        <div class="shell header-inner">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true">PC</div>
                <div><strong>Portal Corporativo</strong><small>Gestão e inteligência de negócios</small></div>
            </div>
            <span class="environment">Ambiente de desenvolvimento</span>
        </div>
    </header>
    <main class="shell">
        <p class="eyebrow">Controle de acesso</p>
        <h1>Acesso ao portal</h1>
        <p class="intro">Entre com sua conta corporativa ou cadastre um usuário de teste para acessar o ambiente de gestão.</p>
        <div class="forms">
            <section class="panel" aria-labelledby="login-title">
                <h2 id="login-title">Entrar</h2>
                <p class="description">Informe suas credenciais para continuar.</p>
                <form action="auth.php" method="POST">
                    <input type="hidden" name="action" value="login">
                    <div class="field">
                        <label for="login-email">E-mail corporativo</label>
                        <input type="email" id="login-email" name="email" placeholder="nome@empresa.com" autocomplete="username" required>
                    </div>
                    <div class="field">
                        <label for="login-password">Senha</label>
                        <input type="password" id="login-password" name="password" placeholder="Digite sua senha" autocomplete="current-password" required>
                    </div>
                    <button type="submit">Acessar portal</button>
                </form>
                <p class="note">Acesso destinado a usuários autorizados.</p>
            </section>
        </div>
    </main>
    <footer class="shell">Portal Corporativo · Projeto de autenticação PHP</footer>
</body>
</html>
