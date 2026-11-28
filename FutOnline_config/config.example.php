<?php
/**
 * MODELO de configuração do FutOnline.
 *
 * COMO USAR:
 *   1. Copie este arquivo para config.php (na mesma pasta).
 *   2. Preencha com as credenciais do seu banco de dados — ou defina as
 *      variáveis de ambiente FUTONLINE_DB_* no servidor.
 *   3. Em produção, mantenha a pasta FutOnline_config/ FORA da pasta pública.
 *
 * NUNCA faça commit do config.php real com senha de verdade.
 */

define('DB_HOST', getenv('FUTONLINE_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('FUTONLINE_DB_NAME') ?: 'futonline');
define('DB_USER', getenv('FUTONLINE_DB_USER') ?: 'seu_usuario_do_banco');
define('DB_PASS', getenv('FUTONLINE_DB_PASS') ?: 'sua_senha_forte_aqui');

try {
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
    ];
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log("FutOnline DB Connection Error: " . $e->getMessage());
    http_response_code(503);
    die("Serviço temporariamente indisponível. Tente novamente em instantes.");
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
