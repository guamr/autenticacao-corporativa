<?php
require_once __DIR__ . '/users.php';
require_once __DIR__ . '/roles.php';

if (!isAuthenticated()) {
    header('Location: index.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal Corporativo | Painel</title>
<style>
:root{color-scheme:light;--navy:#14263b;--muted:#657489;--line:#dce3eb;--accent:#2458a6;--paper:#fff;--bg:#f3f6fa;--green:#16704b}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--navy);font:15px/1.5 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}button{font:inherit}a{color:inherit;text-decoration:none}.layout{display:grid;grid-template-columns:244px minmax(0,1fr);min-height:100vh}.sidebar{background:var(--navy);color:#fff;padding:28px 20px;display:flex;flex-direction:column;gap:36px}.brand{display:flex;align-items:center;gap:12px}.mark{width:40px;height:40px;display:grid;place-items:center;background:#fff;color:var(--navy);font-weight:800;border-radius:9px}.brand strong{display:block;font-size:14px}.brand small{font-size:11px;color:#b7c5d7}.nav-label{font-size:10px;text-transform:uppercase;letter-spacing:.12em;color:#9eafc5;margin:0 0 12px 10px}.nav-item{display:flex;align-items:center;gap:10px;padding:11px 12px;margin:3px 0;border-radius:6px;font-size:14px}.nav-item.current{background:#ffffff18;font-weight:650}.nav-item.pending{color:#a7b7cc}.nav-item small{margin-left:auto;font-size:10px}.nav-item svg{width:18px;height:18px;flex:none;stroke:currentColor;fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}.side-bottom{margin-top:auto;border-top:1px solid #ffffff20;padding-top:18px;color:#a7b7cc;font-size:12px}.workspace{min-width:0}.topbar{min-height:76px;background:var(--paper);border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;gap:16px;padding:14px 36px}.breadcrumb{font-size:13px;color:var(--muted)}.breadcrumb strong{color:var(--navy)}.account{display:flex;align-items:center;gap:12px}.account-info{text-align:right}.account-info strong{display:block;font-size:13px}.account-info small{display:block;color:var(--muted);font-size:12px}.logout{border:1px solid var(--line);background:#fff;color:var(--navy);padding:8px 13px;border-radius:6px;cursor:pointer;font-size:13px;font-weight:600}.logout:hover{background:var(--bg)}.logout:focus-visible,a:focus-visible{outline:2px solid var(--accent);outline-offset:3px}main{max-width:1250px;margin:0 auto;padding:38px 36px}.eyebrow{margin:0 0 7px;color:var(--accent);font-weight:750;letter-spacing:.12em;text-transform:uppercase;font-size:11px}h1{font-size:clamp(26px,4vw,36px);letter-spacing:-.04em;line-height:1.15;margin:0 0 9px}.intro{color:var(--muted);margin:0 0 28px}.section-title{font-size:17px;margin:0 0 14px;letter-spacing:-.02em}.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:30px}.card{background:#fff;border:1px solid var(--line);border-radius:10px;padding:22px;box-shadow:0 4px 18px #14263b06}.card-label{color:var(--muted);font-size:12px;margin:0 0 10px}.metric{font-size:23px;line-height:1.3;font-weight:700;letter-spacing:-.035em;overflow-wrap:anywhere}.metric.active{color:var(--green)}.dot{display:inline-block;width:9px;height:9px;border-radius:50%;background:var(--green);margin-right:8px;vertical-align:middle}.card small{display:block;color:var(--muted);font-size:12px;margin-top:8px}.detail-grid{display:grid;grid-template-columns:1.15fr 1fr;gap:18px}.panel-title{font-size:18px;letter-spacing:-.02em;margin:0 0 4px}.panel-description{font-size:13px;color:var(--muted);margin:0 0 20px}dl{margin:0}.detail{display:grid;grid-template-columns:115px 1fr;gap:12px;padding:12px 0;border-bottom:1px solid var(--line);font-size:14px}.detail:last-child{border-bottom:none}dt{color:var(--muted)}dd{margin:0;overflow-wrap:anywhere;font-weight:550}.module{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:13px 0;border-bottom:1px solid var(--line)}.module:last-child{border-bottom:none}.module strong{font-size:14px;display:block}.module p{font-size:12px;color:var(--muted);margin:3px 0 0}.tag{font-size:10px;color:var(--muted);background:var(--bg);padding:4px 7px;border-radius:4px;white-space:nowrap}footer{margin-top:26px;font-size:12px;color:var(--muted)}@media(max-width:900px){.layout{grid-template-columns:190px minmax(0,1fr)}.sidebar{padding:24px 12px}.topbar{padding:14px 22px}main{padding:28px 22px}.detail-grid{grid-template-columns:1fr}.stats{grid-template-columns:1fr 1fr}.stats .card:last-child{grid-column:1/-1}}@media(max-width:620px){.layout{display:block}.sidebar{padding:16px 18px;gap:14px}.sidebar nav{display:block}.sidebar nav .pending{display:none}.side-bottom{display:none}.topbar{padding:12px 18px}.breadcrumb{display:none}.account{width:100%;justify-content:space-between}.account-info{text-align:left}main{padding:24px 18px}.stats{grid-template-columns:1fr;gap:10px}.card{padding:18px}.detail{grid-template-columns:95px 1fr}}
.nav-item:not(.pending):hover{background:#ffffff18}.module-link{color:var(--accent);font-size:13px;font-weight:650}.module-link:hover{text-decoration:underline}
</style>
</head>
<body>
<div class="layout">
<aside class="sidebar">
  <div class="brand"><div class="mark" aria-hidden="true">PC</div><div><strong>Portal Corporativo</strong><small>Gestão e inteligência de negócios</small></div></div>
  <nav aria-label="Menu principal"><p class="nav-label">Área de trabalho</p>
    <a class="nav-item current" href="dashboard.php" aria-current="page"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg> Visão geral</a>
    <?php if (hasPermission("users.list")): ?>
    <a class="nav-item" href="usersManager.php"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 4v2"/></svg> Usuários</a>
    <?php endif; ?>
    <div class="nav-item pending"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4v16h16M8 16v-4m5 4V7m5 9v-6"/></svg> Indicadores</div>
    <div class="nav-item pending"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 12h7m-7 4h7"/></svg> Relatórios</div>
    <div class="nav-item pending"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v6c0 4-4 7-8 9-4-2-8-5-8-9V7zM9 12l2 2 4-4"/></svg> Auditoria</div>
  </nav>
  <div class="side-bottom">Ambiente de desenvolvimento<br>Portal interno · v0.1</div>
</aside>
<div class="workspace">
<header class="topbar"><div class="breadcrumb">Portal / <strong>Visão geral</strong></div><div class="account"><div class="account-info"><strong><?= htmlspecialchars((string) ($_SESSION['name']), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars((string) (getCurrentUserRole()), ENT_QUOTES, 'UTF-8') ?></small></div><form action="auth.php" method="POST"><input type="hidden" name="action" value="logout"><button class="logout" type="submit">Sair da conta</button></form></div></header>
<main>
<p class="eyebrow">Área autenticada</p>
<h1>Bem-vindo, <?= htmlspecialchars((string) ($_SESSION['name']), ENT_QUOTES, 'UTF-8') ?>!</h1>
<p class="intro">Acompanhe suas informações de acesso e os módulos do portal corporativo.</p>
<h2 class="section-title">Resumo da sessão</h2>
<div class="stats">
  <article class="card"><p class="card-label">Status da sessão</p><div class="metric active"><span class="dot"></span>Autenticado</div><small>Área restrita do portal</small></article>
  <article class="card"><p class="card-label">Nível de acesso</p><div class="metric"><?= htmlspecialchars((string) (getCurrentUserRole()), ENT_QUOTES, 'UTF-8') ?></div><small>Cargo vinculado à sua conta</small></article>
  <article class="card"><p class="card-label">Identificador do usuário</p><div class="metric">#<?= htmlspecialchars((string) ($_SESSION['id']), ENT_QUOTES, 'UTF-8') ?></div><small>Registro no sistema</small></article>
</div>
<div class="detail-grid">
  <section class="card"><h2 class="panel-title">Minha conta</h2><p class="panel-description">Informações da conta e do acesso atual.</p>
  <dl><div class="detail"><dt>Nome</dt><dd><?= htmlspecialchars((string) ($_SESSION['name']), ENT_QUOTES, 'UTF-8') ?></dd></div><div class="detail"><dt>E-mail</dt><dd><?= htmlspecialchars((string) ($_SESSION['email']), ENT_QUOTES, 'UTF-8') ?></dd></div><div class="detail"><dt>Cargo</dt><dd><?= htmlspecialchars((string) (getCurrentUserRole()), ENT_QUOTES, 'UTF-8') ?></dd></div><div class="detail"><dt>Login em</dt><dd><?= htmlspecialchars((string) (date("d/m/Y H:i", $_SESSION['logged_as'])), ENT_QUOTES, 'UTF-8') ?></dd></div></dl></section>
  <section class="card"><h2 class="panel-title">Módulos do portal</h2><p class="panel-description">Acesse os módulos disponíveis conforme suas permissões.</p>
  <?php if (hasPermission('users.list')): ?>
  <div class="module"><div><strong>Gerenciamento de usuários</strong><p>Contas e níveis de acesso</p></div><a class="module-link" href="usersManager.php">Acessar →</a></div>
  <?php endif; ?>
  <div class="module"><div><strong>Indicadores e BI</strong><p>Metas e acompanhamento de dados</p></div><span class="tag">Em breve</span></div>
  <div class="module"><div><strong>Relatórios gerenciais</strong><p>Consultas e exportações</p></div><span class="tag">Em breve</span></div>
  <div class="module"><div><strong>Auditoria</strong><p>Histórico de atividades do sistema</p></div><span class="tag">Em breve</span></div></section>
</div>
<footer>Portal Corporativo · Projeto de autenticação PHP · Ambiente de desenvolvimento</footer>
</main></div></div>
</body></html>
