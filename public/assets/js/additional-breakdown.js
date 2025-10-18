(function($){
  function parseTableValue(value){
    if(typeof value !== 'string' || value.trim() === '') return 0;
    return parseFloat(value.replace(',', '.')) || 0;
  }
  function fmt(n){
    return isNaN(n) ? 'R$ 0,00' : n.toLocaleString('pt-BR', { style:'currency', currency:'BRL' });
  }

  // Mapeia os valores dos checkboxes para as linhas da tabela
  var MAP = {
    'certidao': '6.1. Certidão de inteiro teor da matrícula',
    'abertura_matricula': '1.1. Abertura de matrícula',
    'notificacao': '5. NOTIFICAÇÃO EXTRAJUDICIAL'
  };

  function coletarItens(){
    var itens = [];
    if(!window.calculatorData || !Array.isArray(calculatorData.emolumentos)) return itens;
    var rows = calculatorData.emolumentos;

    $('input[name="additional_service"]:checked').each(function(){
      var key = $(this).val();
      var searchKey = MAP[key];
      if(!searchKey) return;

      // encontra a linha correspondente no array emolumentos
      var row = rows.find(function(r){
        return r && String(r[0]).toLowerCase().includes(searchKey.toLowerCase());
      });
      if(!row) return;

      var label = String(row[0] || searchKey);
      var em = parseTableValue(String(row[1] || '0'));
      var fr = parseTableValue(String(row[2] || '0'));
      itens.push({label: label, total: (em||0) + (fr||0)});
    });
    return itens;
  }

  function render(){
    var $content = $('#csec-results-content');
    if(!$content.length) return;

    // remove bloco de execução anterior
    $('#csec-additional-breakdown').remove();

    var itens = coletarItens();
    if(!itens.length) return;

    // insere antes do "Total Estimado"
    var $totalNode = $content.find('#csec-total');
    var $wrap = $('<div id="csec-additional-breakdown" style="margin:8px 0;"></div>');
    var $title = $('<div class="csec-result-item" style="font-weight:600; border-top:1px solid #e9ecef; padding-top:8px;"><span>Serviços Adicionais Selecionados</span><span></span></div>');
    $wrap.append($title);

    itens.forEach(function(it){
      var $row = $('<div class="csec-result-item csec-result-item--addon"></div>');
      $row.append($('<span></span>').text(it.label));
      $row.append($('<span></span>').text(fmt(it.total)));
      $wrap.append($row);
    });

    if($totalNode.length){
      $wrap.insertBefore($totalNode);
    }else{
      $content.append($wrap);
    }
  }

  // roda depois do cálculo principal do seu plugin
  $(document).on('click', '#csec-calculate-btn', function(){
    setTimeout(render, 200); // pequeno delay para o resultado base aparecer
  });
})(jQuery);
