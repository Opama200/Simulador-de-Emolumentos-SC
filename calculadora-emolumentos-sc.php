<?php
/**
 * Plugin Name:       Calculadora de Emolumentos SC (Versão Avançada)
 * Description:       Uma calculadora avançada para simular os custos de emolumentos de Registro de Imóveis em SC, considerando regras especiais.
 * Version:           2.0.7
 * Author:            Evoweb
 * Text Domain:       calculadora-emolumentos-sc
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'CESC_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'CESC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once CESC_PLUGIN_PATH . 'admin/admin-page.php';
require_once CESC_PLUGIN_PATH . 'admin/handle-csv-upload.php';
require_once CESC_PLUGIN_PATH . 'public/shortcode-calculator.php';

function cesc_admin_menu() {
    add_menu_page('Calculadora Emolumentos', 'Calc. Emolumentos', 'manage_options', 'calculadora-emolumentos-sc', 'cesc_render_admin_page', 'dashicons-calculator', 20);
}
add_action( 'admin_menu', 'cesc_admin_menu' );

function cesc_enqueue_scripts() {
    // CSS do front
    wp_enqueue_style('csec-style', CESC_PLUGIN_URL . 'public/assets/css/style.css', [], '2.0.0');

    // JS principal do cálculo
    wp_enqueue_script('cesc-calculator-js', CESC_PLUGIN_URL . 'public/assets/js/calculator.js', ['jquery'], '2.0.0', true);

    // Dados para o JS principal (já existentes no seu plugin)
    wp_localize_script('cesc-calculator-js', 'calculatorData', [
        'emolumentos' => get_option('cesc_emolumentos_data', []),
        'issRate'     => floatval(get_option('cesc_iss_rate', 0)),
    ]);

    // >>> NOVO: JS que insere o detalhamento dos adicionais no painel de resultados
    wp_enqueue_script(
        'csec-additional-breakdown',
        CESC_PLUGIN_URL . 'public/assets/js/additional-breakdown.js',
        ['jquery','cesc-calculator-js'],
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'cesc_enqueue_scripts' );

function cesc_register_shortcode() {
    add_shortcode( 'calculadora_emolumentos', 'cesc_render_calculator_shortcode' );
}
add_action( 'init', 'cesc_register_shortcode' );

add_action( 'admin_post_cesc_upload_csv', 'cesc_handle_csv_upload' );
add_action( 'admin_post_cesc_save_settings', 'cesc_handle_save_settings' );