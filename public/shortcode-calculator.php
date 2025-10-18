<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function cesc_render_calculator_shortcode() {
    ob_start();
    ?>
    <div id="csec-calculator-wrapper">
        <div class="csec-form-container">
            <div class="csec-input-column">
                
                <div class="csec-form-group">
                    <label for="csec-calculation-type">1. Escolha o tipo de cálculo</label>
                    <select id="csec-calculation-type">
                        <option value="1">Registro / Averbação (Valor Integral)</option>
                        <option value="1/3">Promessa de Compra e Venda (1/3 do valor)</option>
                        <option value="1/3_judicial">Registro de Penhora/Arresto (1/3 do valor)</option>
                        <option value="1/2">Usucapião Extrajudicial (Metade do valor)</option>
                    </select>
                </div>

                <div class="csec-form-group">
                    <label for="csec-service-type">2. Escolha o serviço principal</label>
                    <select id="csec-service-type">
                        <option value="registro_com_valor">Registro com Valor</option>
                        <option value="averbacao_com_valor">Averbação com Valor</option>
                    </select>
                </div>

                <div class="csec-form-group">
                    <label for="csec-property-value">3. Informe o valor do imóvel (R$)</label>
                    <input type="text" id="csec-property-value" placeholder="Ex: 150000,00">
                </div>

                <div class="csec-form-group">
                    <label>4. Serviços Adicionais (Opcional)</label>
                    <div class="csec-checkbox-group">
                        <label><input type="checkbox" name="additional_service" value="certidao"> Certidão de Inteiro Teor</label>
                        <label><input type="checkbox" name="additional_service" value="abertura_matricula"> Abertura de Matrícula</label>
                         <label><input type="checkbox" name="additional_service" value="notificacao"> Notificação Extrajudicial</label>
                    </div>
                </div>

                <button id="csec-calculate-btn">Calcular</button>
            </div>

            <div class="csec-results-column">
                <h3>Resultado da Simulação</h3>
                <div id="csec-results-content">
                    <p class="csec-placeholder">Preencha os campos ao lado para simular os custos.</p>
                </div>
                 <p class="csec-disclaimer"><strong>Atenção:</strong> Este é um valor de simulação baseado nas informações fornecidas. Os custos finais podem variar e serão confirmados pelo cartório.</p>
            </div>
        </div>
        
    </div>
    <?php
    return ob_get_clean();
}