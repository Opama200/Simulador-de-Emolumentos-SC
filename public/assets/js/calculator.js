jQuery(document).ready(function ($) {
    function parseUserInput(value) {
        if (typeof value !== 'string' || value.trim() === '') return 0;
        return parseFloat(value.replace(/\./g, '').replace(',', '.')) || 0;
    }

    function parseTableValue(value) {
        if (typeof value !== 'string' || value.trim() === '') return 0;
        return parseFloat(value.replace(',', '.')) || 0;
    }
    
    function formatCurrency(value) {
        if (isNaN(value)) return "R$ 0,00";
        return value.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }
    
    function findFixedValue(serviceName) {
        // Esta função está funcionando, então não precisa de logs.
        const services = {
            'certidao': '6.1. Certidão de inteiro teor da matrícula',
            'abertura_matricula': '1.1. Abertura de matrícula',
            'notificacao': '5. NOTIFICAÇÃO EXTRAJUDICIAL'
        };
        const searchKey = services[serviceName];
        if (!searchKey) return { emolumentos: 0, frj: 0 };
        const row = calculatorData.emolumentos.find(r => r && r[0] && r[0].trim().toLowerCase().includes(searchKey.trim().toLowerCase()));
        if (row) { return { emolumentos: parseTableValue(row[1]), frj: parseTableValue(row[2]) }; }
        return { emolumentos: 0, frj: 0 };
    }

    // --- FUNÇÃO COM MODO DE DIAGNÓSTICO ---
    function findRangeValue(propertyValue, serviceType) {
        console.clear(); // Limpa o console para uma nova análise
        console.log(`%c--- INICIANDO DIAGNÓSTICO ---`, 'color: blue; font-weight: bold;');
        console.log(`Data/Hora: ${new Date().toLocaleTimeString()}`);
        console.log(`Valor do Imóvel (numérico):`, propertyValue);
        console.log(`Tipo de Serviço:`, serviceType);
        
        const prefix = serviceType === 'registro_com_valor' ? '2.2.' : '3.2.';
        console.log(`Prefixo de busca na tabela:`, prefix);
        
        let ceilingRule = null;
        let specificMatch = null;

        console.log(`%c--- Procurando por regras na tabela... ---`, 'color: blue;');
        
        for (let i = 0; i < calculatorData.emolumentos.length; i++) {
            const row = calculatorData.emolumentos[i];
            if (!row || !row[0] || !row[0].trim().startsWith(prefix)) {
                continue; // Pula linhas que não correspondem ao serviço
            }

            const serviceName = row[0].trim();
            console.log(`Analisando linha ${i+1}: "${serviceName}"`);

            const rangeMatch = /de\s*([\d.,]+)\s*a\s*([\d.,]+)/i.exec(serviceName);
            const singleMatch = /até\s*([\d.,]+)/i.exec(serviceName);
            const ceilingMatch = /Acima de\s*([\d.,]+)/i.exec(serviceName);

            if (rangeMatch) {
                const min = parseUserInput(rangeMatch[1]);
                const max = parseUserInput(rangeMatch[2]);
                if (propertyValue >= min && propertyValue <= max) {
                    console.log(`%c>>> ENCONTRADA FAIXA (de/a): ${serviceName}`, 'color: green; font-weight: bold;');
                    specificMatch = { emolumentos: parseTableValue(row[1]), frj: parseTableValue(row[2]) };
                    break; // Encontrou a faixa exata, pode parar.
                }
            } else if (singleMatch) {
                const max = parseUserInput(singleMatch[1]);
                if (propertyValue <= max) {
                    console.log(`%c>>> ENCONTRADA FAIXA (até): ${serviceName}`, 'color: green; font-weight: bold;');
                    specificMatch = { emolumentos: parseTableValue(row[1]), frj: parseTableValue(row[2]) };
                    break; // Encontrou a faixa exata, pode parar.
                }
            } else if (ceilingMatch) {
                console.log(`>>> REGRA DO TETO ENCONTRADA: ${serviceName}`);
                ceilingRule = {
                    min: parseUserInput(ceilingMatch[1]),
                    baseEmolumentos: parseTableValue(row[1]),
                    baseFrj: parseTableValue(row[2])
                };
            }
        }

        if (specificMatch) {
            console.log(`%c--- RESULTADO: Usando faixa específica encontrada. ---`, 'color: blue; font-weight: bold;');
            return specificMatch;
        }

        if (ceilingRule && propertyValue > ceilingRule.min) {
            console.log(`%c--- RESULTADO: Nenhuma faixa específica. Aplicando REGRA DO TETO. ---`, 'color: blue; font-weight: bold;');
            const valueExceeded = propertyValue - ceilingRule.min;
            const blocksOf50k = Math.ceil(valueExceeded / 50000);
            const additionalEmolumentos = blocksOf50k * 50;
            const finalEmolumentos = ceilingRule.baseEmolumentos + additionalEmolumentos;
            console.log(`Valor base (Emolumentos): ${ceilingRule.baseEmolumentos}, Valor final: ${finalEmolumentos}`);
            return {
                emolumentos: finalEmolumentos,
                frj: ceilingRule.baseFrj
            };
        }

        console.error(`%c--- ERRO: Nenhuma regra aplicável encontrada para o valor ${propertyValue}. ---`, 'color: red; font-weight: bold;');
        return { emolumentos: 0, frj: 0 };
    }

    $('#csec-calculate-btn').on('click', function () {
        const calculationType = $('#csec-calculation-type').val();
        const serviceType = $('#csec-service-type').val();
        const propertyValue = parseUserInput($('#csec-property-value').val());

        if (propertyValue <= 0) { alert('Por favor, insira um valor de imóvel válido.'); return; }

        let mainServiceCost = findRangeValue(propertyValue, serviceType);
        let totalEmolumentos = 0, totalFrj = 0;
        let multiplier = 1;

        if (calculationType === '1/3' || calculationType === '1/3_judicial') multiplier = 1 / 3;
        else if (calculationType === '1/2') multiplier = 0.5;
        
        totalEmolumentos += mainServiceCost.emolumentos * multiplier;
        totalFrj += mainServiceCost.frj * multiplier;

        $('input[name="additional_service"]:checked').each(function () {
            const additionalCost = findFixedValue($(this).val());
            totalEmolumentos += additionalCost.emolumentos;
            totalFrj += additionalCost.frj;
        });
        
        const issRate = parseTableValue(calculatorData.issRate) / 100;
        const issValue = totalEmolumentos * issRate;
        const totalCost = totalEmolumentos + totalFrj + issValue;
        
        const resultsHtml = `
            <div class="csec-result-item"><span>Total Emolumentos:</span><span>${formatCurrency(totalEmolumentos)}</span></div>
            <div class="csec-result-item"><span>Total FRJ:</span><span>${formatCurrency(totalFrj)}</span></div>
            <div class="csec-result-item"><span>ISS (${calculatorData.issRate}%):</span><span>${formatCurrency(issValue)}</span></div>
            <div id="csec-total"><span>Total Estimado:</span><span>${formatCurrency(totalCost)}</span></div>
        `;
        $('#csec-results-content').html(resultsHtml);
    });
    
    $('#csec-property-value').on('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if(value === '') { e.target.value = ''; return; }
        value = (parseInt(value, 10) / 100).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        e.target.value = value;
    });
});