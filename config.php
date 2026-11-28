<?php
/**
 * FutOnline - Configuração de fallback para páginas públicas.
 *
 * Observação: o arquivo de configuração principal/seguro é
 * FutOnline_config/config.php (de preferência fora da pasta pública).
 * Este arquivo existe porque alguns templates públicos (theme.php,
 * templates/footer.php) o incluem diretamente. Mantenha as credenciais
 * iguais às do config principal, de preferência via variáveis de ambiente.
 *
 * SEGURANÇA: nunca deixe credenciais reais versionadas no Git.
 * Veja config.example.php.
 */

$DB_HOST = getenv('FUTONLINE_DB_HOST') ?: 'localhost';
$DB_NAME = getenv('FUTONLINE_DB_NAME') ?: 'futonline';
$DB_USER = getenv('FUTONLINE_DB_USER') ?: 'CHANGE_ME_DB_USER';
$DB_PASS = getenv('FUTONLINE_DB_PASS') ?: 'CHANGE_ME_DB_PASS';

$pdo = null;
try {
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
    ];
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME}", $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // Página pública: degrada com estilos/padrões, sem expor o erro ao visitante.
    error_log("FutOnline DB Connection Error (public): " . $e->getMessage());
    $pdo = null;
}

if (!function_exists('hexToRgba')) {
    function hexToRgba($hex, $alpha = 1) {
        $hex = str_replace('#', '', $hex);
        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else if (strlen($hex) == 6) {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        } else {
            return '';
        }
        return "rgba({$r}, {$g}, {$b}, {$alpha})";
    }
}
