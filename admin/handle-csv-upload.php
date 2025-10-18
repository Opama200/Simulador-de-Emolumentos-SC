<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Função para salvar a taxa de ISS
function cesc_handle_save_settings() {
    // --- INÍCIO DA CORREÇÃO DEFINITIVA ---
    // A verificação de segurança foi ajustada para corresponder à forma como o WordPress envia o formulário.
    if ( ! current_user_can('manage_options') || ! isset($_POST['_wpnonce']) || ! wp_verify_nonce($_POST['_wpnonce'], 'cesc_save_settings_nonce') ) {
        wp_die('Falha de segurança ao salvar o ISS. Por favor, volte e tente novamente.');
    }
    // --- FIM DA CORREÇÃO DEFINITIVA ---
    
    update_option( 'cesc_iss_rate', sanitize_text_field($_POST['cesc_iss_rate']) );
    wp_redirect( admin_url('admin.php?page=calculadora-emolumentos-sc&status=success&message=' . urlencode('Taxa de ISS salva com sucesso.')) );
    exit;
}

// Função para processar o upload do CSV (já estava correta)
function cesc_handle_csv_upload() {
    if ( ! current_user_can('manage_options') || ! isset($_POST['_wpnonce']) || ! wp_verify_nonce($_POST['_wpnonce'], 'cesc_upload_nonce') ) {
        wp_die('Falha de segurança ao enviar o arquivo. Por favor, volte e tente novamente.');
    }

    if ( isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0 ) {
        $file_path = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($file_path, "r");

        if ($handle === FALSE) {
            wp_redirect( admin_url('admin.php?page=calculadora-emolumentos-sc&status=error&message=' . urlencode('Não foi possível abrir o arquivo.')) );
            exit;
        }

        $header_line = fgets($handle);
        $delimiter = (substr_count($header_line, ';') > substr_count($header_line, ',')) ? ';' : ',';
        rewind($handle);

        $header = fgetcsv($handle, 2000, $delimiter);
        if (count($header) < 2) {
            $msg = 'Formato de CSV inválido. O cabeçalho não pôde ser lido corretamente. Por favor, baixe o modelo oficial e tente novamente.';
            wp_redirect( admin_url('admin.php?page=calculadora-emolumentos-sc&status=error&message=' . urlencode($msg)) );
            exit;
        }

        $data = [];
        while (($row = fgetcsv($handle, 2000, $delimiter)) !== FALSE) {
            $cleaned_row = array_map(function($field) {
                return trim($field, " \t\n\r\0\x0B\"");
            }, $row);
            
            if (count(array_filter($cleaned_row)) > 0) {
                 $data[] = $cleaned_row;
            }
        }
        fclose($handle);

        if (empty($data)) {
            wp_redirect( admin_url('admin.php?page=calculadora-emolumentos-sc&status=error&message=' . urlencode('O arquivo CSV está vazio ou não contém dados válidos.')) );
            exit;
        }

        update_option('cesc_emolumentos_data', $data);
        wp_redirect( admin_url('admin.php?page=calculadora-emolumentos-sc&status=success&message=' . urlencode('Tabela de emolumentos atualizada com sucesso!')) );
        exit;
    } else {
        wp_redirect( admin_url('admin.php?page=calculadora-emolumentos-sc&status=error&message=' . urlencode('Nenhum arquivo enviado ou erro no upload.')) );
        exit;
    }
}