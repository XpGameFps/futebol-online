<?php
// Marca o link ativo com base no arquivo atual, para o usuário
// sempre saber em qual tela do painel está.
$current_admin_page = basename($_SERVER['PHP_SELF']);
$admin_nav_links = [
    'index.php'               => ['label' => 'Painel Principal (Jogos)', 'icon' => 'home'],
    'manage_leagues.php'       => ['label' => 'Gerenciar Ligas',          'icon' => 'award'],
    'manage_channels.php'     => ['label' => 'Gerenciar Canais TV',      'icon' => 'tv'],
    'manage_teams.php'         => ['label' => 'Gerenciar Times',          'icon' => 'shield'],
    'manage_saved_streams.php' => ['label' => 'Biblioteca de Streams',    'icon' => 'film'],
    'manage_banners.php'       => ['label' => 'Gerenciar Banners',        'icon' => 'image'],
    'manage_item_reports.php' => ['label' => 'Reportes de Itens',        'icon' => 'alert-triangle'],
    'manage_admins.php'        => ['label' => 'Gerenciar Admins',         'icon' => 'users'],
    'manage_settings.php'      => ['label' => 'Configurações',           'icon' => 'settings'],
];
?>
<nav>
    <div>
        <div class="nav-brand">
            <span>Fut<span class="nav-brand-accent">Online</span></span>
        </div>
        <?php foreach ($admin_nav_links as $href => $link): ?>
            <a href="<?php echo htmlspecialchars($href); ?>"
               class="<?php echo ($current_admin_page === $href) ? 'active-nav' : ''; ?>">
                <i data-feather="<?php echo htmlspecialchars($link['icon']); ?>"></i>
                <span class="nav-label"><?php echo htmlspecialchars($link['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
    <div class="nav-user-info">
        <span id="server-clock"></span>
        Usuário: <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>
        <a href="logout.php" class="logout-link">Logout</a>
        <div id="admin-stats-display-container" class="admin-user-stats" style="margin-top: 8px; clear:both; text-align: left;"></div>
    </div>
</nav>

<script>
function updateServerTime() {
  const now = new Date();
  const hours = String(now.getHours()).padStart(2, '0');
  const minutes = String(now.getMinutes()).padStart(2, '0');
  const seconds = String(now.getSeconds()).padStart(2, '0');
  const timeString = `${hours}:${minutes}:${seconds}`;
  const clockElement = document.getElementById('server-clock');
  if (clockElement) {
    clockElement.textContent = timeString;
  }
}

setInterval(updateServerTime, 1000);
updateServerTime(); // Initial call to display time immediately

// Renderiza os ícones Feather (biblioteca já carregada no <head> do admin)
document.addEventListener('DOMContentLoaded', function() {
    if (window.feather) {
        feather.replace();
    }
});
</script>
