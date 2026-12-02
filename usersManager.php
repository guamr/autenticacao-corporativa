<?php
require_once __DIR__ . '/users.php';
require_once __DIR__ . '/roles.php';

if (!isAuthenticated()) {
    header('Location: index.php');
    exit();
}

if (!hasPermission('users.list')) {
    http_response_code(403);
    exit('Você não possui permissão para acessar este módulo.');
}

$listedUsers = getAllUsers();
$availableRoles = getAllRules();
$currentId = (int) getCurrentUserID();
$canCreate = hasPermission('users.create');
$canEdit = hasPermission('users.edit');
$canChangeRole = hasPermission('users.change_role');
$canDeactivate = hasPermission('users.deactivate');
$canActivate = hasPermission('users.activate');
$activeCount = count(array_filter($listedUsers, fn($user) => (bool) $user['active']));

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$csrfToken = $_SESSION['csrf_token'];

$flash = $_SESSION['users_flash'] ?? null;
unset($_SESSION['users_flash']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal Corporativo | Usuários</title>
<style>
:root{color-scheme:light;--navy:#14263b;--muted:#657489;--line:#dce3eb;--accent:#2458a6;--paper:#fff;--bg:#f3f6fa;--green:#16704b}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--navy);font:15px/1.5 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}button{font:inherit}a{color:inherit;text-decoration:none}.layout{display:grid;grid-template-columns:244px minmax(0,1fr);min-height:100vh}.sidebar{background:var(--navy);color:#fff;padding:28px 20px;display:flex;flex-direction:column;gap:36px}.brand{display:flex;align-items:center;gap:12px}.mark{width:40px;height:40px;display:grid;place-items:center;background:#fff;color:var(--navy);font-weight:800;border-radius:9px}.brand strong{display:block;font-size:14px}.brand small{font-size:11px;color:#b7c5d7}.nav-label{font-size:10px;text-transform:uppercase;letter-spacing:.12em;color:#9eafc5;margin:0 0 12px 10px}.nav-item{display:flex;align-items:center;gap:10px;padding:11px 12px;margin:3px 0;border-radius:6px;font-size:14px}.nav-item.current{background:#ffffff18;font-weight:650}.nav-item.pending{color:#a7b7cc}.nav-item small{margin-left:auto;font-size:10px}.nav-item svg{width:18px;height:18px;flex:none;stroke:currentColor;fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}.side-bottom{margin-top:auto;border-top:1px solid #ffffff20;padding-top:18px;color:#a7b7cc;font-size:12px}.workspace{min-width:0}.topbar{min-height:76px;background:var(--paper);border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;gap:16px;padding:14px 36px}.breadcrumb{font-size:13px;color:var(--muted)}.breadcrumb strong{color:var(--navy)}.account{display:flex;align-items:center;gap:12px}.account-info{text-align:right}.account-info strong{display:block;font-size:13px}.account-info small{display:block;color:var(--muted);font-size:12px}.logout{border:1px solid var(--line);background:#fff;color:var(--navy);padding:8px 13px;border-radius:6px;cursor:pointer;font-size:13px;font-weight:600}.logout:hover{background:var(--bg)}.logout:focus-visible,a:focus-visible{outline:2px solid var(--accent);outline-offset:3px}main{max-width:1250px;margin:0 auto;padding:38px 36px}.eyebrow{margin:0 0 7px;color:var(--accent);font-weight:750;letter-spacing:.12em;text-transform:uppercase;font-size:11px}h1{font-size:clamp(26px,4vw,36px);letter-spacing:-.04em;line-height:1.15;margin:0 0 9px}.intro{color:var(--muted);margin:0 0 28px}.section-title{font-size:17px;margin:0 0 14px;letter-spacing:-.02em}.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:30px}.card{background:#fff;border:1px solid var(--line);border-radius:10px;padding:22px;box-shadow:0 4px 18px #14263b06}.card-label{color:var(--muted);font-size:12px;margin:0 0 10px}.metric{font-size:23px;line-height:1.3;font-weight:700;letter-spacing:-.035em;overflow-wrap:anywhere}.metric.active{color:var(--green)}.dot{display:inline-block;width:9px;height:9px;border-radius:50%;background:var(--green);margin-right:8px;vertical-align:middle}.card small{display:block;color:var(--muted);font-size:12px;margin-top:8px}.detail-grid{display:grid;grid-template-columns:1.15fr 1fr;gap:18px}.panel-title{font-size:18px;letter-spacing:-.02em;margin:0 0 4px}.panel-description{font-size:13px;color:var(--muted);margin:0 0 20px}dl{margin:0}.detail{display:grid;grid-template-columns:115px 1fr;gap:12px;padding:12px 0;border-bottom:1px solid var(--line);font-size:14px}.detail:last-child{border-bottom:none}dt{color:var(--muted)}dd{margin:0;overflow-wrap:anywhere;font-weight:550}.module{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:13px 0;border-bottom:1px solid var(--line)}.module:last-child{border-bottom:none}.module strong{font-size:14px;display:block}.module p{font-size:12px;color:var(--muted);margin:3px 0 0}.tag{font-size:10px;color:var(--muted);background:var(--bg);padding:4px 7px;border-radius:4px;white-space:nowrap}footer{margin-top:26px;font-size:12px;color:var(--muted)}@media(max-width:900px){.layout{grid-template-columns:190px minmax(0,1fr)}.sidebar{padding:24px 12px}.topbar{padding:14px 22px}main{padding:28px 22px}.detail-grid{grid-template-columns:1fr}.stats{grid-template-columns:1fr 1fr}.stats .card:last-child{grid-column:1/-1}}@media(max-width:620px){.layout{display:block}.sidebar{padding:16px 18px;gap:14px}.sidebar nav{display:block}.sidebar nav .pending{display:none}.side-bottom{display:none}.topbar{padding:12px 18px}.breadcrumb{display:none}.account{width:100%;justify-content:space-between}.account-info{text-align:left}main{padding:24px 18px}.stats{grid-template-columns:1fr;gap:10px}.card{padding:18px}.detail{grid-template-columns:95px 1fr}}
.nav-item:not(.pending):hover{background:#ffffff18}.module-link{color:var(--accent);font-size:13px;font-weight:650}.module-link:hover{text-decoration:underline}

.page-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:16px}.toolbar-link{color:var(--accent);font-weight:650;font-size:13px;margin-top:12px}.table-card{padding:0;overflow:hidden}.table-heading{padding:22px 22px 16px}.table-scroll{overflow-x:auto}table{width:100%;border-collapse:collapse;text-align:left;font-size:13px}th{background:#f7f9fc;color:var(--muted);font-weight:650;font-size:11px;letter-spacing:.04em;text-transform:uppercase}th,td{padding:13px 16px;border-top:1px solid var(--line);vertical-align:top}td.email{overflow-wrap:anywhere;min-width:160px}.name{font-weight:650;display:block}.sub{color:var(--muted);font-size:11px}.pill{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:650;border-radius:5px;padding:4px 8px;background:#eaf5ee;color:#16704b;white-space:nowrap}.pill.inactive{background:#f1f3f6;color:#657489}.pill:before{content:'';width:6px;height:6px;background:currentColor;border-radius:50%}.actions{min-width:210px;display:grid;gap:7px}.actions details{border:1px solid var(--line);border-radius:6px;padding:7px 9px}.actions summary{cursor:pointer;color:var(--accent);font-weight:600}.actions form{display:flex;gap:6px;flex-wrap:wrap;margin-top:8px}.actions>form{margin:0}.field label{display:block;font-size:12px;font-weight:650;margin-bottom:5px}input,select{font:inherit;color:var(--navy);background:white;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;min-width:0;width:100%}.actions input,.actions select{flex:1;min-width:110px}.btn{font:inherit;font-weight:650;font-size:12px;border:1px solid var(--line);background:white;color:var(--navy);padding:8px 12px;border-radius:6px;cursor:pointer;white-space:nowrap}.btn:hover{background:var(--bg)}.btn.primary{color:white;background:var(--accent);border-color:var(--accent)}.btn.danger{color:#a32a32;border-color:#e8c5c8}.btn.enable{color:var(--green)}.create{margin-bottom:22px}.create summary{font-weight:700;cursor:pointer;color:var(--accent)}.create-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin:16px 0}.notice{font-size:13px;padding:14px 16px;border:1px solid var(--line);border-radius:7px;background:white;color:var(--muted);margin:0 0 18px}.empty{text-align:center;padding:30px;color:var(--muted)}.flash{margin:0 0 16px;padding:13px 16px;border:1px solid #bfd4c6;background:#f1f8f3;border-radius:6px}.flash.error{border-color:#e8c5c8;background:#fff5f5}@media(max-width:620px){.create-grid{grid-template-columns:1fr}.page-heading{display:block}.toolbar-link{display:inline-block;margin:0 0 16px}th,td{padding:11px 12px}}
</style>
</head>
<body>
<div class="layout">
<aside class="sidebar">
  <div class="brand"><div class="mark" aria-hidden="true">PC</div><div><strong>Portal Corporativo</strong><small>Gestão e inteligência de negócios</small></div></div>
  <nav aria-label="Menu principal"><p class="nav-label">Área de trabalho</p>
    <a class="nav-item" href="dashboard.php"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg> Visão geral</a>
    <?php if (hasPermission("users.list")): ?>
    <a class="nav-item current" href="usersManager.php" aria-current="page"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 4v2"/></svg> Usuários</a>
    <?php endif; ?>
    <div class="nav-item pending"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4v16h16M8 16v-4m5 4V7m5 9v-6"/></svg> Indicadores</div>
    <div class="nav-item pending"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 12h7m-7 4h7"/></svg> Relatórios</div>
    <div class="nav-item pending"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v6c0 4-4 7-8 9-4-2-8-5-8-9V7zM9 12l2 2 4-4"/></svg> Auditoria</div>
  </nav>
  <div class="side-bottom">Ambiente de desenvolvimento<br>Portal interno · v0.1</div>
</aside>
<div class="workspace">
<header class="topbar"><div class="breadcrumb">Portal / <strong>Usuários</strong></div><div class="account"><div class="account-info"><strong><?= htmlspecialchars((string) ($_SESSION['name']), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars((string) (getCurrentUserRole()), ENT_QUOTES, 'UTF-8') ?></small></div><form action="auth.php" method="POST"><input type="hidden" name="action" value="logout"><button class="logout" type="submit">Sair da conta</button></form></div></header>
<main>
  <div class="page-heading"><div><p class="eyebrow">Administração</p><h1>Gerenciamento de usuários</h1><p class="intro">Consulte contas, cargos e status de acesso ao portal.</p></div><a class="toolbar-link" href="dashboard.php">← Voltar à visão geral</a></div>
  <?php if (is_array($flash)): ?>
    <div class="flash <?= !empty($flash['success']) ? '' : 'error' ?>" role="status"><?= htmlspecialchars((string) ($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
  <div class="stats">
    <article class="card"><p class="card-label">Total de usuários</p><div class="metric"><?= count($listedUsers) ?></div><small>Contas cadastradas</small></article>
    <article class="card"><p class="card-label">Contas ativas</p><div class="metric active"><?= $activeCount ?></div><small>Habilitadas para login</small></article>
    <article class="card"><p class="card-label">Contas inativas</p><div class="metric"><?= count($listedUsers) - $activeCount ?></div><small>Acesso desativado</small></article>
  </div>
  <?php if ($canCreate): ?>
  <details class="card create"><summary>+ Cadastrar usuário</summary>
    <form action="usersController.php" method="POST">
      <input type="hidden" name="action" value="create">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <div class="create-grid">
        <div class="field"><label for="new-name">Nome completo</label><input id="new-name" name="name" required></div>
        <div class="field"><label for="new-email">E-mail</label><input id="new-email" type="email" name="email" required></div>
        <div class="field"><label for="new-password">Senha inicial</label><input id="new-password" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
        <div class="field"><label for="new-role">Cargo</label><select id="new-role" name="role" required>
          <?php foreach ($availableRoles as $itemRole): ?>
            <option value="<?= htmlspecialchars($itemRole, ENT_QUOTES, 'UTF-8') ?>" <?= $itemRole === 'Funcionário' ? 'selected' : '' ?>><?= htmlspecialchars($itemRole, ENT_QUOTES, 'UTF-8') ?></option>
          <?php endforeach; ?>
        </select></div>
      </div>
      <button class="btn primary" type="submit">Cadastrar usuário</button>
    </form>
  </details>
  <?php endif; ?>
  <section class="card table-card">
    <div class="table-heading"><h2 class="panel-title">Usuários cadastrados</h2><p class="panel-description" style="margin:0">Gerencie as contas conforme as permissões do seu cargo.</p></div>
    <div class="table-scroll"><table>
      <thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Cargo</th><th>Status</th><th>Criado em</th><th>Ações</th></tr></thead>
      <tbody>
      <?php if (!$listedUsers): ?><tr><td class="empty" colspan="7">Nenhum usuário encontrado.</td></tr><?php endif; ?>
      <?php foreach ($listedUsers as $user): ?>
        <?php $id = (int) $user['id']; $isActive = (bool) $user['active']; $isSelf = $id === $currentId; ?>
        <tr>
          <td>#<?= $id ?></td>
          <td><span class="name"><?= htmlspecialchars((string) $user['name'], ENT_QUOTES, 'UTF-8') ?></span><?php if ($isSelf): ?><span class="sub">Sua conta</span><?php endif; ?></td>
          <td class="email"><?= htmlspecialchars((string) $user['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars((string) $user['role'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><span class="pill <?= $isActive ? '' : 'inactive' ?>"><?= $isActive ? 'Ativo' : 'Inativo' ?></span></td>
          <td><?= htmlspecialchars((string) ($user['created_at'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
          <td><div class="actions">
            <?php if ($canEdit): ?>
              <details><summary>Alterar nome</summary>
                <form action="usersController.php" method="POST">
                  <input type="hidden" name="action" value="change_name"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                  <input name="name" aria-label="Novo nome" value="<?= htmlspecialchars((string) $user['name'], ENT_QUOTES, 'UTF-8') ?>" required><button class="btn" type="submit">Salvar</button>
                </form>
              </details>
            <?php endif; ?>
            <?php if ($canChangeRole && !$isSelf): ?>
              <details><summary>Alterar cargo</summary>
                <form action="usersController.php" method="POST">
                  <input type="hidden" name="action" value="change_role"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                  <select name="role" aria-label="Novo cargo" required>
                    <?php foreach ($availableRoles as $itemRole): ?><option value="<?= htmlspecialchars($itemRole, ENT_QUOTES, 'UTF-8') ?>" <?= $user['role'] === $itemRole ? 'selected' : '' ?>><?= htmlspecialchars($itemRole, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                  </select><button class="btn" type="submit">Salvar</button>
                </form>
              </details>
            <?php endif; ?>
            <?php if ($canDeactivate && $isActive && !$isSelf): ?>
              <form action="usersController.php" method="POST"><input type="hidden" name="action" value="deactivate"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"><button class="btn danger" type="submit">Desativar conta</button></form>
            <?php elseif ($canActivate && !$isActive): ?>
              <form action="usersController.php" method="POST"><input type="hidden" name="action" value="activate"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"><button class="btn enable" type="submit">Ativar conta</button></form>
            <?php endif; ?>
            <?php if (!$canEdit && !($canChangeRole && !$isSelf) && !($canDeactivate && $isActive && !$isSelf) && !($canActivate && !$isActive)): ?><span class="sub">Somente consulta</span><?php endif; ?>
          </div></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </section>
  <footer>Portal Corporativo · Gerenciamento de usuários · Ambiente de desenvolvimento</footer>
</main></div></div>
</body></html>
