<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function cesc_render_admin_page() {
    ?>
    <div class="wrap">
        <h1>Configurações da Calculadora de Emolumentos</h1>
        
        <?php if ( isset( $_GET['status'] ) ) : ?>
            <div id="message" class="<?php echo $_GET['status'] == 'success' ? 'updated' : 'error'; ?> notice is-dismissible">
                <p><?php echo esc_html( urldecode( $_GET['message'] ) ); ?></p>
            </div>
        <?php endif; ?>

        <div id="poststuff">
            <div class="postbox">
                <h2 class="hndle"><span>1. Configuração de Imposto (ISS)</span></h2>
                <div class="inside">
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <input type="hidden" name="action" value="cesc_save_settings">
                        <?php wp_nonce_field( 'cesc_save_settings_nonce' ); ?>
                        <p>
                            <label for="cesc_iss_rate"><strong>Alíquota de ISS (%):</strong></label>
                            <input type="number" step="0.01" id="cesc_iss_rate" name="cesc_iss_rate" value="<?php echo esc_attr( get_option( 'cesc_iss_rate', '5' ) ); ?>" />
                            <em style="margin-left: 10px;">Insira a alíquota de ISS do seu município. Ex: 5 para 5%.</em>
                        </p>
                        <?php submit_button('Salvar ISS'); ?>
                    </form>
                </div>
            </div>

            <div class="postbox">
                <h2 class="hndle"><span>2. Atualizar Tabela de Emolumentos</span></h2>
                <div class="inside">
                    <p>Para garantir que o upload funcione, siga estes passos:</p>
                    <ol>
                        <li><strong>Baixe o modelo oficial:</strong> Clique no botão abaixo para baixar um arquivo <code>.csv</code> com a formatação perfeita.</li>
                        <li><strong>Edite (se necessário):</strong> Se precisar alterar os valores, recomendamos usar o Google Sheets ou o Bloco de Notas para evitar problemas de formatação do Excel.</li>
                        <li><strong>Faça o upload:</strong> Envie o arquivo <code>.csv</code> salvo abaixo.</li>
                    </ol>
                    
                    <a href="<?php echo CESC_PLUGIN_URL . 'data/emolumentos_sc_modelo.csv'; ?>" download="emolumentos_sc_modelo.csv" class="button button-primary">
                        Baixar Tabela Modelo Oficial (.csv)
                    </a>
                    
                    <hr>

                    <form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <input type="hidden" name="action" value="cesc_upload_csv">
                        <?php wp_nonce_field( 'cesc_upload_nonce' ); ?>
                        
                        <p>
                            <label for="csv_file"><strong>Selecione o arquivo <code>.csv</code> para enviar:</strong></label><br>
                            <input type="file" id="csv_file" name="csv_file" accept=".csv" style="margin-top: 5px;">
                        </p>
                        
                        <?php submit_button( 'Atualizar Tabela' ); ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
}