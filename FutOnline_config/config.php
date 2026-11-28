<?php
/**
 * FutOnline - Configuração principal (conexão com o banco de dados)
 *
 * SEGURANÇA:
 *  - NÃO versione este arquivo com credenciais reais. Em produção, mantenha
 *    a pasta FutOnline_config/ FORA da pasta pública (public_html).
 *  - Prefira definir as credenciais por variáveis de ambiente
 *    (FUTONLINE_DB_HOST, FUTONLINE_DB_NAME, FUTONLINE_DB_USER, FUTONLINE_DB_PASS).
 *    Se as variáveis não existirem, os valores abaixo são usados como padrão.
 *  - Veja config.example.php para um modelo limpo.
 */

define('DB_HOST', getenv('FUTONLINE_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('FUTONLINE_DB_NAME') ?: 'futonline');
define('DB_USER', getenv('FUTONLINE_DB_USER') ?: 'CHANGE_ME_DB_USER');
define('DB_PASS', getenv('FUTONLINE_DB_PASS') ?: 'CHANGE_ME_DB_PASS');

try {
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
    ];
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
        DB_USER,
        DB_PASS,
        $options
    );
} catch (PDOException $e) {
    // Nunca exponha detalhes do banco ao visitante: registre no log e mostre algo genérico.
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
