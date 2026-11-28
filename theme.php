<?php
// Gera CSS dinâmico com base nas cores do banco de dados
header('Content-Type: text/css; charset=UTF-8');
require_once __DIR__ . '/config.php';

$default_colors = [
    'theme_primary_color' => '#00e676',
    'theme_secondary_color' => '#0d0d0d',
    'theme_bg_color' => '#121212',
    'theme_text_color' => '#e8e8e8',
];
$colors = $default_colors;

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('theme_primary_color','theme_secondary_color','theme_bg_color','theme_text_color')");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Só aceita cores hexadecimais válidas (#fff, #ffffff, #ffffffff).
            // Qualquer outra coisa é ignorada para não injetar CSS arbitrário.
            if (!empty($row['setting_value']) && preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $row['setting_value'])) {
                $colors[$row['setting_key']] = $row['setting_value'];
            }
        }
    } catch (PDOException $e) {
        error_log("theme.php: " . $e->getMessage());
    }
}
?>
/*
 * Define apenas as variáveis de cor do tema (personalizáveis em
 * admin > Configurações). O design em si (sombras, gradientes,
 * espaçamentos, etc.) vive em css/style.css, que já consome
 * estas mesmas variáveis — por isso aqui não usamos !important
 * nem redeclaramos seletores: isso sobrescreveria o design novo.
 */
:root {
    --primary-color: <?php echo $colors['theme_primary_color']; ?>;
    --secondary-color: <?php echo $colors['theme_secondary_color']; ?>;
    --bg-color: <?php echo $colors['theme_bg_color']; ?>;
    --text-color: <?php echo $colors['theme_text_color']; ?>;
}
