# Eventos RTC

- Conforme NT 2025.002 v1.20 
- 14 novos eventos de NFe


## 2.3 - Evento: Informação de efetivo pagamento integral para liberar crédito presumido do adquirente
> Função: Permitir que o Emitente da NF-e, ou o Destinatário da NF-e na hipótese de a solicitação de apropriação do 
> crédito presumido ser feita na nota fiscal emitida pelo adquirente, informe o efetivo pagamento integral da operação
> a fim de liberar crédito presumido do adquirente.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Emitente (se tpNF=”1-Saída”) ou Destinatário (se tpNF=”0-Entrada”) da NF-e\
> Código do Tipo de Evento: 112110\
> vide NT2026.011_v1.0 para as regras de negócios

### ............ Método sefazInfoPagtoIntegral();

```php
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente ou 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.   
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO chave da NFe
    //$std->nSeqEvento = 1;  //opcional DEFAULT = 1
    
    $response = $tools->sefazInfoPagtoIntegral($std);
```

## 2.4 - Evento: Importação em ALC/ZFM não convertida em isenção
> Função: Permitir que o adquirente das regiões incentivadas (ALC/ZFM) informe que a tributação na importação não se 
> converteu em isenção de um determinado item por não atender às condições da legislação.\
> Modelo: NF-e modelo 55
> Autor do Evento: Emitente da NF-e (adquirente)
> Código do Tipo de Evento: 112120
> Observação: Evento incremental, passível de cancelamento.

### ............ Método sefazImportacaoZFM()

```php
    $itens = [];
    $itens[] = (object)[
        'item' => 1,
        'vIBS' => 10.00,
        'vCBS' => 10.00,
        'quantidade' => 10,
        'unidade' => 'PC'
    ];
    $itens[] = (object)[
        'item' => 2,
        'vIBS' => 1234.32,
        'vCBS' => 786.20,
        'quantidade' => 1,
        'unidade' => 'UN'
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.   
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = $itens;

    $response = $tools->sefazImportacaoZFM($std);
```

# 2.5 - Evento: Declaração de tributo de bem não internalizado em área incentivada
> Função: Permitir ao fornecedor informar que não ocorreu a internalização em área incentivada, nos termos do art. 445
> § 4º, podendo retificar as informações do grupo gTribRegular da NF-e referenciada.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Emitente da NF-e (fornecedor).\ 
> Código do Tipo de Evento: 112124\
>Observação: Evento passível de cancelamento, podendo ter somente 1 ativo (não cancelado) por vez.

### ............ Método sefazDeclaracaoTributoBemNaoInternalizado()

```php
    $itens = [
        [
            'item' => 1, 
            //Corresponde ao atributo “nItem” do elemento “det” do documento referenciado.
            'CSTReg' => '000',
            //Código de Situação Tributária do IBS e CBS
            'cClassTribReg' => '000001',
            //Código de Classificação Tributária do IBS e CBS
            
            'pAliqEfetRegIBSUF' => '0.1',
            //Valor da alíquota do IBS da UF (em percentual)
            'vTribRegIBSUF' => '1.00',
            //Valor do Tributo do IBS da UF
            
            'pAliqEfetRegIBSMun' => '0.1',
            //Valor da alíquota do IBS do Município (em percentual)
            'vTribRegIBSMun' => '1.00',
            //Valor do Tributo do IBS do Município
            
            'pAliqEfetRegCBS' => '52.0',
            //Valor da alíquota da CBS (em percentual)
            'vTribRegCBS' => '140.00',
            //Valor do Tributo da CBS
        ]
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.   
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->indInternalizacao = 0; //opcional default = 0
    $std->itens = json_decode(json_encode($itens));
    $response = $tools->sefazDeclaracaoTributoBemNaoInternalizado($std);

```

## 2.6 - Evento: Perecimento, perda, roubo ou furto durante o transporte contratado pelo fornecedor
> Função: Permitir ao fornecedor informar quando um bem for objeto de roubo, perda, furto ou perecimento antes da 
> entrega, durante o transporte contratado pelo fornecedor. O evento atual está relacionado aos bens móveis materiais 
> que foram objeto de perecimento, perda, roubo ou furto em trânsito, em fornecimentos com frete CIF.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Emitente da NF-e em notas de saída\
> Código do Tipo de Evento: 112130\
> Observação: Evento incremental, passível de cancelamento.

### ............ Método sefazRouboPerdaTransporteFornecedor()

```php
    $itens = [];
    $itens[] = (object)[
        'item' => 1,
        'vIBS' => 10.00,
        'vCBS' => 10.00,
        'quantidade' => 10,
        'unidade' => 'PC'
    ];
    $itens[] = (object)[
        'item' => 2,
        'vIBS' => 1234.32,
        'vCBS' => 786.20,
        'quantidade' => 1,
        'unidade' => 'UN'
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = $itens;

    $response = $tools->sefazRouboPerdaTransporteFornecedor($std);
```

## 2.7. Evento: Fornecimento não realizado com pagamento antecipado
> Função: Permitir ao fornecedor informar que um pagamento antecipado não teve o respectivo fornecimento realizado.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Emitente da Nota de Débito do tipo “06-Pagamento antecipado”\
> Código do Tipo de Evento: 112140\
> Observação: Evento incremental, passível de cancelamento.\

### ............ Método sefazFornecimentoNaoRealizadoPagAntecipado()

```php
    $itens = []; //Informações por item da Nota de Pagamento antecipado de 1 a 990 itens
    $itens[] = (object)[
        'item' => 1,
        'vIBS' => 10.00,
        'vCBS' => 10.00,
        'quantidade' => 10,
        'unidade' => 'PC'
    ];
    $itens[] = (object)[
        'item' => 2,
        'vIBS' => 1234.32,
        'vCBS' => 786.20,
        'quantidade' => 1,
        'unidade' => 'UN'
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = $itens;

    $response = $tools->sefazFornecimentoNaoRealizadoPagAntecipado($std)
```

## 2.8 - Evento: Atualização da Data de Previsão de Entrega
> Função: Permitir ao fornecedor atualizar a data da previsão de entrega ou disponibilização do bem ao adquirente, de 
> forma a remover o débito do mês em que foi previsto inicialmente. A data de previsão de entrega será desconsiderada 
> caso o débito já tenha sido lançado na apuração assistida, ou seja, caso a data informada seja posterior a uma data
> de previsão já vencida.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Emitente da NF-e\
> Código do Tipo de Evento: 112150\
> Observação: Evento substitutivo, não passível de cancelamento.

### ............ Método sefazAtualizacaoDataEntrega()

```php
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->dPrevEntrega = '2026-12-24';
    $response = $tools->sefazAtualizacaoDataEntrega($std)
```

## 2.9. Evento: Informação de Pagamento Antecipado (SEM XSD NÃO FUNCIONAL)
> Função: Permitir que o emitente da NF-e relacione as notas de pagamento antecipado às notas de fornecimento, a fim
> de abater as parcelas de antecipação de pagamento, conforme Art. 10. § 4º.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Emitente da NF-e\
> Código do Tipo de Evento: 112160\
> Observação: Evento incremental, passível de cancelamento

### ............ Método sefazInfoPagamentoAntecipado()

```php
    //NOTA: SEM XSD não é possivel validar estrutura do XML
    //NÃO FINCIONAL !!!!!!!
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1; //opcional DEFAULT = 1
    
    $response = $tools->sefazInfoPagamentoAntecipado($std)
```

## 2.10 - Evento: Solicitação de Apropriação de crédito presumido
> Função: Evento a ser gerado pelo destinatário da NF-e, em relação às notas fiscais de aquisição emitidas por
> terceiros que lhe gerem o direito à apropriação de crédito presumido, ou pelo emitente da NF-e, em relação às 
> notas fiscais de aquisição emitidas pelo próprio adquirente que lhe gerem o direito à apropriação de crédito
> presumido.\
> Autor do Evento: Emitente (se tpNF=”0-Entrada”) ou Destinatário (se tpNF=”1-Saída”) da NF-e\
> Modelo: NF-e modelo 55\
> Código do Tipo de Evento: 211110\
> Observação: Evento incremental, não passível de cancelamento. Em caso de erro no preenchimento, emitir 
> evento “211118 - Solicitação de Estorno de Crédito presumido apropriado via evento”.
> TODO: acompanhar nos XSD pois está prevista alteração deste evento

### ............ Método sefazSolApropCredPresumido();

```php
    $itens = []; //de 1 até 990 itens
    $itens[] = [
        'item' => 1,
        'vBC' => 100.00, //valor da base de calculo do IBS/CBS do item
        'cCredPres' => '01',
        //Código de Classificação do Crédito presumido, conforme tabela cCredPres (Anexo IV)  
        'gIBSCredPres' => [
            'pCredPres' => 2.5000,
            'vCredPres' => 2.50
        ],
        'gCBSCredPres' => [
            'cCredPres' => '01',
            'pCredPres' => 2.5000,
            'vCredPres' => 2.50
        ],
        'xDetPag' => null
        //xDecPag está definido na NT2026.011_v1.0 mas não existe no XSD */
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente ou 2=Empresa destinatária
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857';
    $std->nSeqEvento = 1;  //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));
    
    $response = $tools->sefazSolApropCredPresumido($std);
```

## 2.11 - Evento: Solicitação de Estorno de Crédito presumido apropriado via nota  (SEM XSD NÃO FUNCIONAL)
> Função: Evento a ser gerado pelo destinatário da NF-e em relação às notas fiscais de aquisição de emissão de
> terceiros e que tenham solicitação de apropriação de crédito presumido na nota, ou pelo emitente da NF-e em
> relação às notas fiscais de aquisição emitidas pelo próprio adquirente e que lhe gerem o direito à apropriação de
> crédito presumido.\ 
> Autor do Evento: Emitente (se tpNF=”0-Entrada”) ou Destinatário (se tpNF=”1-Saída”) da NF-e\
> Modelo: NF-e modelo 55\
> Código do Tipo de Evento: 211114\
> Observação: Evento incremental, não passível de cancelamento 

### ............ Método sefazSolicitacaoEstornCredPresNota()

```php
    //NOTA: SEM XSD não é possivel validar estrutura do XML
    //NÃO FINCIONAL !!!!!!!
    $itens[] = (object) [
        'item' => 1,
        'vCredPresIBS' => 100.00,
        'vCredPresCBS' => 100.00,
    ];
    $itens[] = (object) [
        'item' => 2,
        'vCredPresIBS' => 200.00,
        'vCredPresCBS' => 200.00,
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente ((se tpNF=”0-Entrada”)) ou 2=Empresa destinatária (se tpNF=”1-Saída”)
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857';
    $std->nSeqEvento = 1;  //opcional DEFAULT = 1
    $std->itens = $itens;
    $tools->sefazSolicitacaoEstornCredPresNota($std) 
```

## 2.12. Evento: Solicitação de Estorno de Crédito presumido apropriado via evento (SEM XSD NÃO FUNCIONAL)
> Função: Evento a ser gerado pelo destinatário da NF-e em relação às notas fiscais de aquisição de emissão de
> terceiros e que tenham evento de solicitação de apropriação de crédito presumido, ou pelo emitente da NF-e em 
> relação às notas fiscais de aquisição emitidas pelo próprio adquirente e que lhe gerem o direito à apropriação de
> crédito presumido. Evento incremental, não passível de cancelamento.\
> Autor do Evento: Emitente (se tpNF=”0-Entrada”) ou Destinatário (se tpNF=”1-Saída”) da NF-e\
> Modelo: NF-e modelo 55\
> Código do Tipo de Evento: 211118\
> Observação: Evento incremental, não passível de cancelamento.

### ............ Método sefazSolicitacaoEstornCredPresEvento()

```php
    //NOTA: SEM XSD não é possivel validar estrutura do XML
    //NÃO FINCIONAL !!!!!!!
    $itens[] = (object) [
        'item' => 1,
        'vCredPresIBS' => 100.00,
        'vCredPresCBS' => 100.00,
    ];
    $itens[] = (object) [
        'item' => 2,
        'vCredPresIBS' => 200.00,
        'vCredPresCBS' => 200.00,
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente ((se tpNF=”0-Entrada”)) ou 2=Empresa destinatária (se tpNF=”1-Saída”)
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857';
    $std->nSeqEvento = 1;  //opcional DEFAULT = 1
    $std->itens = $itens;
    $tools->sefazSolicitacaoEstornCredPresEvento($std) 
```

## 2.13. Evento: Solicitação de Apropriação de Crédito de CBS relativo a bens recebidos em devolução de vendas anteriores a janeiro/2027
> Função: Evento a ser gerado pelo fornecedor para apropriação de crédito de CBS relativo a bens recebidos em devolução
> a partir de 1º de janeiro de 2027, de vendas realizadas anteriormente à referida data, correspondente ao valor das
> contribuições do PIS e da COFINS que tenham incidido sobre as respectivas operações. Legislação: art. 379 da
> LCP 214/25.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Emitente (se tpNF=”0-Entrada”) ou Destinatário (se tpNF=”1-Saída”) da NF-e\
> Código do Tipo de Evento: 211122\
> Observação: Evento não é incremental, passível de cancelamento. Só pode haver um evento ativo deste tipo.
> A autorização deste evento é efetuada no Ambiente Nacional da NF-e. As URLs de produção e homologação podem ser 
> encontradas no Portal Nacional da NF-e (www.nfe.fazenda.gov.br), na aba “Serviços”, opção “Relação de Serviços Web”.

### ............ Método sefazSolicitacaoApropriacaoCredCBSDevolVenda2026()

```php
    $itens[] = (object) [
        'item' => 1,
        'vCredCBS' => 100.00,
    ];
    $itens[] = (object) [
        'item' => 2,
        'vCredCBS' => 200.00,
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 1; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 1=Empresa emitente ((se tpNF=”0-Entrada”)) ou 2=Empresa destinatária (se tpNF=”1-Saída”)
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857';
    $std->nSeqEvento = 1;  //opcional DEFAULT = 1
    $std->itens = $itens;
    $tools->sefazSolicitacaoApropriacaoCredCBSDevolVenda2026($std) 
```

## 2.14. Evento: Perecimento, perda, roubo ou furto durante o transporte contratado pelo adquirente
> Função: Permitir ao adquirente informar quando uma aquisição for objeto de roubo, perda, furto ou perecimento.
> O evento atual está relacionado aos bens que foram objeto de perecimento, perda, roubo ou furto em trânsito, em 
> fornecimentos com frete FOB.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Destinatário da NF-e em notas de saída\
> Código do Tipo de Evento: 211124\
> Observação: Evento incremental, passível de cancelamento.

### ............ Método sefazRouboPerdaTransporteAdquirente()

```php
    $itens = [];
    $itens[] = (object)[
        'item' => 1,
        'vIBS' => 10.00,
        'vCBS' => 10.00,
        'quantidade' => 10,
        'unidade' => 'PC'
    ];
    $itens[] = (object)[
        'item' => 2,
        'vIBS' => 1234.32,
        'vCBS' => 786.20,
        'quantidade' => 1,
        'unidade' => 'UN'
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = $itens;

    $response = $tools->sefazRouboPerdaTransporteAdquirente($std);
```

## 2.15 - Evento: Aceite de débito na apuração por emissão de nota de crédito
> Função: Permitir ao destinatário da Nota de Crédito informar se concorda com os valores que serão lançados a débito
> na apuração assistida de IBS e CBS. Evento exigido para Nota de Crédito do tipo “01-Multa e Juros” e 
> “04-Redução de valores ou quantidades”.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Destinatário da NF-e\
> Código do Tipo de Evento: 211128\
> Observação: Evento substitutivo, não passível de cancelamento.

### ............ Método sefazAceiteDebito()

```php
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1;  //opcional DEFAULT = 1
    $std->indAceitacao = 1; //OBRIGATÓRIO
    //Indicador de concordância com os valores da nota de crédito que lançou IBS e CBS na apuração assistida.
    //Valores: 0=Não aceite; 1=Aceite.
    $response = $tools->sefazAceiteDebito($std);
```

## 2.16 - Evento: Imobilização de Item
> Função: Evento a ser gerado pelo adquirente de bem, quando este for integrado ao seu ativo imobilizado, a fim de
> viabilizar a adequada identificação, pelos sistemas da administração tributária, de prazo-limite para apreciação de
> eventuais pedidos de ressarcimento do respectivo crédito, nos termos do art. 40, I da LC 214/2025.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Destinatário da NF-e (Adquirente)\
> Código do Tipo de Evento: 211130\
> Observação: Evento incremental, passível de cancelamento.

### ............ Método sefazImobilizacaoItem()

```php
    $itens = []; //de 1 até 990 itens
    $itens[] = (object)[
        'item' => 1,
        'vIBS' => 10.00,
        'vCBS' => 10.00,
        'quantidade' => 10.0000,
        'unidade' => 'PC'
    ];
    $itens[] = (object)[
        'item' => 2,
        'vIBS' => 1234.32,
        'vCBS' => 786.20,
        'quantidade' => 1.0000,
        'unidade' => 'UN'
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = $itens;

    $response = $tools->sefazImobilizacaoItem($std);
```

## 2.17 - Evento: Aceite de crédito na apuração por emissão de nota de débito
> Função: Permitir ao fornecedor (destinatário da NF-e de débito) informar se concorda com os valores, constantes em
> nota de débito emitida pelo adquirente, que serão lançados a crédito na apuração assistida de IBS e CBS do fornecedor.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Destinatário da NF-e\
> Código do Tipo de Evento: 211134\
> Observação: Evento substitutivo, não passível de cancelamento. Exigido para nota de débito do tipo “09-Retorno por recusa parcial na entrega”.

### ............ Método sefazAceiteCreditoNotaDebito()

```php
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->indAceitacao = 1; //OBRIGATÓRIO
    //Indicador de concordância com os valores da nota de débito que lançou IBS e CBS na apuração assistida.
    //Valores: 0=Não aceite; 1=Aceite.
    $response = $tools->sefazAceiteCreditoNotaDebito($std);
```

## 2.18 - Evento: Solicitação de Apropriação de Crédito de Combustível
> Função: Evento a ser gerado pelo adquirente de combustível listado no art. 172 da LC 214/2025 e que pertença à
> cadeia de produção, distribuição e varejo desses combustíveis, para solicitar a apropriação de crédito referente à
> parcela que for consumida em sua atividade comercial, observada a exceção do art. 180 da LC 214/2025.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Destinatário da NF-e (Adquirente de combustível que faça parte da cadeia produtiva de combustíveis)\
> Código do Tipo de Evento: 211140\
> Observação: Evento incremental, não passível de cancelamento.
> Em caso de erro no preenchimento, emitir evento 211144 - Solicitação de Estorno de Apropriação de
> Crédito de Combustível.
 
### ............ Método sefazApropriacaoCreditoComb()

```php
    $itens = []; //de 1 até 990 itens
    $itens[] = [
        'item' => 1,
        'vIBS' => 10.00,
        'vCBS' => 10.00,
        'quantidade' => 10.0000,
        'unidade' => 'LT'
    ];
    $itens[] = [
        'item' => 2,
        'vIBS' => 210.00,
        'vCBS' => 210.00,
        'quantidade' => 210.0000,
        'unidade' => 'LT'
    ];
    $itens[] = [
        'item' => 3,
        'vIBS' => 1210.00,
        'vCBS' => 1210.00,
        'quantidade' => 1210.0000,
        'unidade' => 'LT'
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));

    $response = $tools->sefazApropriacaoCreditoComb($std);
```

## 2.19 - Evento: Solicitação de Estorno de Apropriação de Crédito de Combustível
> Função: Permitir ao adquirente informar quando uma aquisição relacionada a combustível monofásico tiver o crédito 
> apropriado indevidamente, de forma a estornar o crédito a pedido do adquirente por meio deste evento.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Destinatário da NF-e\
> Código do Tipo de Evento: 211144\
> Observação: Evento incremental, não passível de cancelamento.

### ............ Método sefazEstornoCreditoComb()

```php
    $itens = []; //de 1 até 990 itens
    $itens[] = [
        'item' => 1,
        'vIBS' => 10.00,
        'vCBS' => 10.00,
        'quantidade' => 10.0000,
        'unidade' => 'LT'
    ];
    $itens[] = [
        'item' => 2,
        'vIBS' => 210.00,
        'vCBS' => 210.00,
        'quantidade' => 210.0000,
        'unidade' => 'LT'
    ];
    $itens[] = [
        'item' => 3,
        'vIBS' => 1210.00,
        'vCBS' => 1210.00,
        'quantidade' => 1210.0000,
        'unidade' => 'LT'
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));

    $response = $tools->sefazEstornoCreditoComb($std);
```

## 2.20 - Evento: Solicitação de Apropriação de Crédito para bens e serviços que dependem de atividade do adquirente
> Função: Evento a ser gerado pelo adquirente para apropriação de crédito de bens e serviços que dependam da sua
> atividade.\
> Modelo: NF-e modelo 55/65\
> Autor do Evento: Destinatário da NF-e (adquirente).
> Código do Tipo de Evento: 211150\
> Observação: Evento incremental, não passível de cancelamento.

### ............ Método sefazApropriacaoCreditoBens()

```php
    $itens = []; //de 1 até 990 itens
    $itens[] = [
        'item' => 1,
        'vCredIBS' => 10.00,
        'vCredCBS' => 10.00,
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));

    $response = $tools->sefazApropriacaoCreditoBens($std);
```

## 2.21 - Evento: Solicitação de Estorno de Crédito para bens e serviços que dependem de atividade do adquirente (apropriado por solicitação)
> Função: Permitir ao adquirente informar quando uma aquisição relacionada ao art. 57, I, tiver o crédito apropriado 
> indevidamente, de forma a estornar o crédito a pedido do adquirente por meio deste evento.\
> Modelo: NF-e modelo 55 / NFC-e modelo 65\
> Autor do Evento: Destinatário da NF-e (adquirente).\
> Código do Tipo de Evento: 211154\
> Observação: Evento incremental, não passível de cancelamento.

### ............ Método sefazEstonoCreditoBens()

```php
    $itens = []; //de 1 até 990 itens
    $itens[] = [
        'item' => 1,
        'vCredIBS' => 10.00,
        'vCredCBS' => 10.00,
    ];
    $std = new stdClass();
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.

    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));

    $response = $tools->sefazEstonoCreditoBens($std);
```

## 2.22 - Evento: Solicitação de Estorno de Crédito para bens e serviços que dependem de atividade do adquirente (apropriado automaticamente)
> Função: Permitir ao adquirente informar quando uma aquisição relacionada ao art. 57, I, tiver o crédito apropriado
> indevidamente, de forma a estornar o crédito a pedido do adquirente por meio deste evento.
> Modelo: NF-e modelo 55 / NFC-e modelo 65\
> Autor do Evento: Destinatário da NF-e (adquirente).\
> Código do Tipo de Evento: 211158\
> Observação: Evento incremental, passível de cancelamento.\

### ............ Método sefazEstonoCreditoBensAutomatico()

```php
    $itens = []; //de 1 até 990 itens
    $itens[] = [
        'item' => 1,
        'vCredIBS' => 10.00,
        'vCredCBS' => 10.00,
    ];
    $std = new stdClass();
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.

    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));

    $response = $tools->sefazEstonoCreditoBensAutomatico($std);
``` 

## 2.23 - Evento: Declaração de IBS incidente sobre entrada de bem em área incentivada
> Função: Permitir ao adquirente informar o IBS incidente sobre a entrada de bem em área incentivada, nos termos do
> art. 446 da LC 214/25, quando tiverem sido beneficiados com alíquota zero.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Destinatário da NF-e (adquirente).\
> Código do Tipo de Evento: 211170\
> Observação: Evento incremental, passível de cancelamento.

### ............ Método sefazDeclaracaoIBSIncidenteALC()

```php
    $itens = []; //de 1 até 990 itens
    $itens[] = [
        'item' => 1,
        'vBC' => 1000,
        'CST' => '000', 
        'cClassTrib' => '000001',
        'pAliqEfetIBSUF' => 0.5
        'vTribIBSUF' => 50,
        'pAliqEfetIBSMun' => 0.5,
        'vTribIBSMun' => 50
    ];
    $std = new stdClass();
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));

    $response = $tools->sefazDeclaracaoIBSIncidenteALC($std);
```

## 2.24 - Evento: Percentuais de participação na aquisição de consórcio
> Função: Permitir ao consórcio público informar a proporção de participação de cada ente consorciado no financiamento
> da aquisição, nos termos do art. 473, § 5º, da LC 214/2025.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Destinatário da NF-e\
> Código do Tipo de Evento: 211180\
> Observação: Evento substitutivo, não passível de cancelamento.

### ............ Método sefazPercParticipacaoConsorcio()

```php
    $itens = []; //de 1 até 6000 tens
    $itens[] = [
        'item' => 1,
        'cUFEnteGov' => '35', 
        'cMunEnteGov' => '3512321',
        'cUniao' => '91'
        'pParticipacao' => 5,
    ];
    $std = new stdClass();
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));

    $response = $tools->sefazPercParticipacaoConsorcio($std);
```

## 2.25 - Evento: Solicitação de Estorno de Crédito (Genérico):
> Função: Evento a ser gerado pelo adquirente para estorno de crédito de bens e serviços.\
> Modelo: NF-e modelo 55\
> Autor do Evento: Destinatário da NF-e (adquirente).\
> Código do Tipo de Evento: 211190\
> Observação: Evento incremental, passível de cancelamento.

### ............ Método sefazSolEstonoCreditoGenerico()

```php
    $itens = [];
    $itens[] = [
        'item' => 1,
        'vCredIBS' => 10.00,
        'vCredCBS' => 890.00,
        'cMotivo' => '9',
        // 1 - NF-e com valor a maior, sem NF-e de Redução emitida pelo Fornecedor;
        // 2 - NF-e emitida com Destinatário errado (CNPJ base errado);
        // 9 - Outros.
        'xMotivo' => 'Sei la to inventando qualquer coisa'
        //Descrição do motivo do estorno de crédito até 500 caracteres
    ];
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 2; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 2=Empresa destinatária.
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));

    $response = $tools->sefazSolEstonoCreditoGenerico($std);
```

## 2.26 - Evento: Manifestação sobre Pedido de Transferência de Crédito de IBS em Operações de Sucessão
> Função: Evento a ser gerado pela sucessora em relação às notas fiscais de transferência de crédito de outra sucessora
> da mesma empresa sucedida para informar aceite da transferência de crédito de IBS.\
> Autor: Empresa sucessora\
> Modelo: NF-e modelo 55\
> Código do Tipo de Evento: 212110\
> Observação: Evento Substitutivo, não passível de cancelamento.

### ............ Método sefazManifestacaoTransfCredIBS()

```php
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 8; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 8=Empresa sucessora
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->indAceitacao = '0'; //OBRIGACTORIO
    //Indicador de aceitação do valor de transferência para a empresa que emitiu a nota referenciada.
    //Valores: 0=Não Aceite; 1=Aceite.
    $response = $tools->sefazManifestacaoTransfCredIBS($std);
```

## 2.27 - Evento: Manifestação sobre Pedido de Transferência de Crédito de CBS em Operações de Sucessão
> Função: Evento a ser gerado pela sucessora em relação às notas fiscais de transferência de crédito de outra sucessora
> da mesma empresa sucedida para informar aceite da transferência de crédito de CBS.\
> Autor: Empresa sucessora\
> Modelo: NF-e modelo 55\
> Código do Tipo de Evento: 212120\
> Observação: Evento Substitutivo, não passível de cancelamento.

### Método sefazManifestacaoTransfCredCBS()

```php
    $std = new stdClass();
    $std->cUF = '35'; //opcional codigo da uf do autor do evento,
    $std->tpAutor = 8; //opcional tipo de autor, caso não informado será enviado o emitente  
    //Informar 8=Empresa sucessora
    //Valores: 1=Empresa Emitente, 2=Empresa destinatária, 3=Empresa, 5=Fisco, 6=RFB, 8=Empresa sucessora, 9=Outros Órgãos.
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->indAceitacao = '0'; //OBRIGACTORIO
    //Indicador de aceitação do valor de transferência para a empresa que emitiu a nota referenciada.
    //Valores: 0=Não Aceite; 1=Aceite.
    $response = $tools->sefazManifestacaoTransfCredCBS($std);
```


## Evento: Destinação de item para consumo pessoal
> Função: Permitir ao adquirente informar quando uma aquisição for destinada para o consumo de pessoa física, hipótese em que não haverá direito à
apropriação de crédito. Evento a ser registrado após a emissão da nota de bens destinados para uso e consumo pessoal.
Uma mesma NFe de aquisição pode receber vários Eventos desse tipo, com nSeqEvento diferentes (eventos cumulativos).\
Modelo: NF-e modelo 55\
Autor do Evento: Destinatário da NF-e\
Código do Tipo de Evento: 211120

### Método sefazDestinoConsumoPessoal()

```php
    
    $itens = []; //de 1 até 990 itens
    $itens[] = [
        'item' => 1,
        'vIBS' => 10.00,
        'vCBS' => 10.00,
        'quantidade' => 10.0000,
        'unidade' => 'PC',
        'chave' => '35250530057049000141550010000280181030656857',
        'nItem' => 1
    ];
    $itens[] = [
        'item' => 2,
        'vIBS' => 123.45,
        'vCBS' => 45.76,
        'quantidade' => 1.0000,
        'unidade' => 'PC',
        'chave' => '35250530057049000141550010000280181030656857',
        'nItem' => 2
    ];
    $std = new stdClass();
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->tpAutor = 2; //OBRIGATÓRIO
    //Caso NF-e de Importação, informar 1-Empresa Emitente, nos demais casos 2-Empresa destinatária.
    //$std->nSeqEvento = 1; //opcional DEFAULT = 1
    $std->itens = json_decode(json_encode($itens));
    
    $response = $tools->sefazDestinoConsumoPessoal($std);
```








## Evento: Cancelamento de Evento
> Função: Permitir que o autor de um Evento já autorizado possa proceder o seu cancelamento.\
Modelo: NF-e modelo 55\
Autor do Evento: O mesmo Autor do Evento que está sendo cancelado.\
Tipo de Evento (Código - Descrição): 110001 - Cancelamento de Evento

### Método sefazCancelaEvento()

```php
    $std = new stdClass();
    $std->chNFe = '35250530057049000141550010000280181030656857'; //OBRIGATÓRIO
    $std->tpEventoAut = '112110';  //OBRIGATÓRIO tipo do evento a ser cancelado
    $std->nProtEvento = '123456789012345';  //OBRIGATÓRIO numero do protocolo de autorização do evento a ser cancelado
    $response = $tools->sefazCancelaEvento($std);
```
|cStat|Erro|Correção|
|:---:|:---|:---|
|459|Rejeição: Cancelamento de Evento inexistente|Verificar os paramêtros e ver se não errou a chNFe e o tipo de evento|
|1113|Rejeição: Autor do Evento de Cancelamento diverge do Autor do Evento a ser cancelado|
|460|Rejeição: Protocolo do Evento difere do cadastrado|Corrija o numero do protocolo|





