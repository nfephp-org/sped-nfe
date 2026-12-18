<?php

namespace NFePHP\NFe\Traits;

use NFePHP\Common\UFList;
use NFePHP\NFe\Exception\InvalidArgumentException;
use stdClass;

/**
 * @property stdClass $config
 * @property int $cUF
 * @property int $modelo
 * @property string $timezone
 * @method sefazEvento($uf,$chave,$tpEvento,$nSeqEvento,$tagAdic,$dhEvento,$lote)
 */
trait TraitEventsRTC
{
    /**
     * 2.1 - Evento: Cancelamento de Evento
     * Permitir que o autor de um Evento já autorizado possa proceder o seu cancelamento.
     * Modelo: NF-e modelo 55/65, Autor do Evento: O mesmo Autor do Evento que está sendo cancelado.
     * Tipo de Evento (Código - Descrição): 110001 - Cancelamento de Evento
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazCancelaEvento(stdClass $std, ?string $verAplic = null): string
    {
        $this->checkModel($std, [55, 65]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '110001';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $allowed = [
            "112120",
            "112124",
            "112130",
            "112140",
            "112160",
            "211122",
            "211124",
            "211130",
            "211158",
            "211170",
            "211190",
        ];
        if (!in_array($std->tpEventoAut, $allowed)) {
            throw new InvalidArgumentException(
                "Não é permitido o cancelamento do evento tpEventoAut = {$std->tpEventoAut}"
            );
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<verAplic>{$verAplic}</verAplic>"
            . "<tpEventoAut>{$std->tpEventoAut}</tpEventoAut>"
            . "<nProtEvento>{$std->nProtEvento}</nProtEvento>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.2 - Evento: Evento de Vinculação da Transação de Pagamento no DF-e (NT 2026.006)
     * Este Evento deverá ser gerado pelo emitente do DF-e sempre que se desejar vincular uma ou mais transações
     * financeiras a um documento fiscal previamente autorizado. Obs.: É possível que a transação financeira vinculada
     * esteja em situação iniciada, ainda pendente de pagamento e/ou liquidação (ex. boleto emitido
     * ou QR code Pix gerado). Múltiplas vinculações usam nSeqEvento distintos (XSD e110300: 1 gPgto por evento).
     * Modelo: NF-e modelo 55/65, Autor: Emitente da NFe/NFCe, Código do Tipo de Evento:110300
     * descEvento: "Vinculação Pagamento"
     */
    public function sefazVinculoPagamento(stdClass $std, ?string $verAplic = null): string
    {
        $this->checkModel($std, [55, 65]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '110300';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $cnpjReceb = $std->CNPJReceb ?? $std->cnpjRecebedor ?? '';
        $cnpjBasePsp = $std->CNPJBasePSP ?? $std->cnpjBasePSP ?? '';
        $idTransacao = htmlspecialchars((string) $std->idTransacao, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"  //1=Empresa Emitente
            . "<verAplic>{$verAplic}</verAplic>"
            . "<nProt>{$std->nProt}</nProt>"
            . '<gPgto idTransacao="' . $idTransacao . '">'
            . "<tpMeioPgto>{$std->tpMeioPgto}</tpMeioPgto>"
            . "<CNPJReceb>{$cnpjReceb}</CNPJReceb>"
            . "<CNPJBasePSP>{$cnpjBasePsp}</CNPJBasePSP>"
            . "</gPgto>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.3 - Evento: Informação de efetivo pagamento integral para liberar crédito presumido do adquirente
     * Função: Permitir que o Emitente da NF-e, ou o Destinatário da NF-e na hipótese de a solicitação de apropriação
     * do crédito presumido ser feita na nota fiscal emitida pelo adquirente, informe o efetivo pagamento integral da
     * operação a fim de liberar crédito presumido do adquirente.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Emitente (se tpNF=”1-Saída”) ou Destinatário (se tpNF=”0-Entrada”) da NF-e
     * Código do Tipo de Evento: 112110
     *
     * $std = (object) [
     *     'chNFe' => '12345678901234567890123456789012345678901234', //OBRIGATÓRIO
     *     'nSeqEvento' => 1  //opcional, Default = 1
     * ];
     *
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazInfoPagtoIntegral(stdClass $std, ?string $verAplic = null): string
    {
        $this->checkModel($std, [55]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '112110';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>" //Código da UF do autor do Evento
            . "<tpAutor>{$std->tpAutor}</tpAutor>"  //1 - tipo de emitente
            . "<verAplic>{$verAplic}</verAplic>"
            . "<indQuitacao>1</indQuitacao>";

        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.4 - Evento: Importação em ALC/ZFM não convertida em isenção
     * Função: Permitir que o adquirente das regiões incentivadas (ALC/ZFM) informe que a tributação na importação
     * não se converteu em isenção de um determinado item por não atender às condições da legislação.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Emitente da NF-e (adquirente)
     * Código do Tipo de Evento: 112120
     * Observação: Evento incremental, passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     * @throws \Exception
     */
    public function sefazImportacaoZFM(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std, [55]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '112120';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>" //1=Emitente
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = self::formatValue($item->vIBS, 2);
            $vc = self::formatValue($item->vCBS, 2);
            $qtd = self::formatValue($item->quantidade, 4);
            $gc = "<gConsumo nItem=\"{$item->item}\">"
                . "<vIBS>{$vi}</vIBS>"
                . "<vCBS>{$vc}</vCBS>"
                . "<gControleEstoque>"
                . "<qtde>{$qtd}</qtde>"
                . "<unidade>{$item->unidade}</unidade>"
                . "</gControleEstoque>"
                . "</gConsumo>";
            $tagAdic .= $gc;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.5. Evento: Declaração de tributo de bem não internalizado em área incentivada
     * Função: Permitir ao fornecedor informar que não ocorreu a internalização em área incentivada, nos termos do
     * art. 445 § 4º, podendo retificar as informações do grupo gTribRegular da NF-e referenciada.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Emitente da NF-e (fornecedor).
     * Código do Tipo de Evento: 112124
     * Observação: Evento passível de cancelamento, podendo ter somente 1 ativo (não cancelado) por vez.
     */
    public function sefazDeclaracaoTributoBemNaoInternalizado(stdClass $std, ?string $verAplic = null): string
    {
        /* @todo FALTA XSD PARA DEFINIR A ESTRUTURA DAS TAG DO XML */
        //apenas 55
        $this->checkModel($std, [55]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '112124';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        if (!isset($std->indInternalizacao) || $std->indInternalizacao != 0) {
            $std->indInternalizacao = 0;
        }
        $comp = '';
        foreach ($std->itens as $item) {
            $pAliqEfetRegIBSUF = self::formatValue($item->pAliqEfetRegIBSUF, 4);
            $vTribRegIBSUF = self::formatValue($item->vTribRegIBSUF, 2);
            $pAliqEfetRegIBSMun = self::formatValue($item->pAliqEfetRegIBSMun, 4);
            $vTribRegIBSMun = self::formatValue($item->vTribRegIBSMun, 2);
            $pAliqEfetRegCBS = self::formatValue($item->pAliqEfetRegCBS, 4);
            $vTribRegCBS = self::formatValue($item->vTribRegCBS, 2);
            $comp .= "<gTribRegular>"
                . "<nItem>{$item->item}</nItem>"
                . "<CSTReg>{$item->CSTReg}</CSTReg>"
                . "<cClassTribReg>{$item->cClassTribReg}</cClassTribReg>"
                . "<pAliqEfetRegIBSUF>{$pAliqEfetRegIBSUF}</pAliqEfetRegIBSUF>"
                . "<vTribRegIBSUF>{$vTribRegIBSUF}</vTribRegIBSUF>"
                . "<pAliqEfetRegIBSMun>{$pAliqEfetRegIBSMun}</pAliqEfetRegIBSMun>"
                . "<vTribRegIBSMun>{$vTribRegIBSMun}</vTribRegIBSMun>"
                . "<pAliqEfetRegCBS>{$pAliqEfetRegCBS}</pAliqEfetRegCBS>"
                . "<vTribRegCBS>{$vTribRegCBS}</vTribRegCBS>"
                . "</gTribRegular>";
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"  //1=Empresa Emitente
            . "<verAplic>{$verAplic}</verAplic>"
            . "<indInternalizacao>{$std->indInternalizacao}</indInternalizacao>"
            . $comp;
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.6. Evento: Perecimento, perda, roubo ou furto durante o transporte contratado pelo fornecedor
     * Função: Permitir ao fornecedor informar quando um bem for objeto de roubo, perda, furto ou perecimento antes da
     * entrega, durante o transporte contratado pelo fornecedor. O evento atual está relacionado aos bens móveis
     * materiais que foram objeto de perecimento, perda, roubo ou furto em trânsito, em fornecimentos com frete CIF.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Emitente da NF-e em notas de saída
     * Código do Tipo de Evento: 112130
     * Observação: Evento incremental, passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     * @throws \Exception
     */
    public function sefazRouboPerdaTransporteFornecedor(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '112130';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>" //1 - Empresa emitente
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = self::formatValue($item->vIBS, 2);
            $vc = self::formatValue($item->vCBS, 2);
            $gvi = self::formatValue($item->gControleEstoque_vIBS, 2);
            $gvc = self::formatValue($item->gControleEstoque_vCBS, 2);
            $qtd = self::formatValue($item->quantidade, 4);
            $gc = "<gPerecimento nItem=\"{$item->item}\">"
                . "<vIBS>{$vi}</vIBS>"
                . "<vCBS>{$vc}</vCBS>"
                . "<gControleEstoque>"
                . "<qPerecimento>{$qtd}</qPerecimento>"
                . "<uPerecimento>{$item->unidade}</uPerecimento>"
                . "<vIBS>{$gvi}</vIBS>"
                . "<vCBS>{$gvc}</vCBS>"
                . "</gControleEstoque>"
                . "</gPerecimento>";
            $tagAdic .= $gc;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.7. Evento: Fornecimento não realizado com pagamento antecipado
     * Função: Permitir ao fornecedor informar que um pagamento antecipado não teve o respectivo fornecimento realizado.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Emitente da Nota de Débito do tipo “06-Pagamento antecipado”
     * Código do Tipo de Evento: 112140
     * Observação: Evento incremental, passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazFornecimentoNaoRealizadoPagAntecipado(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std, [55]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '112140';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>" //1=Empresa emitente
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = self::formatValue($item->vIBS, 2);
            $vc = self::formatValue($item->vCBS, 2);
            $qtd = self::formatValue($item->quantidade, 4);
            $gc = "<gItemNaoFornecido nItem=\"{$item->item}\">"
                . "<vIBS>{$vi}</vIBS>"
                . "<vCBS>{$vc}</vCBS>"
                . "<gControleEstoque>"
                . "<qNaoFornecida>{$qtd}</qNaoFornecida>"
                . "<uNaoFornecida>{$item->unidade}</uNaoFornecida>"
                . "</gControleEstoque>"
                . "</gItemNaoFornecido>";
            $tagAdic .= $gc;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.8. Evento: Atualização da Data de Previsão de Entrega
     * Função: Permitir ao fornecedor atualizar a data da previsão de entrega ou disponibilização do bem ao adquirente,
     * de forma a remover o débito do mês em que foi previsto inicialmente. A data de previsão de entrega será
     * desconsiderada caso o débito já tenha sido lançado na apuração assistida, ou seja, caso a data informada seja
     * posterior a uma data de previsão já vencida.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Emitente da NF-e
     * Código do Tipo de Evento: 112150
     * Observação: Evento substitutivo, não passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazAtualizacaoDataEntrega(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '112150';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>" //1=Empresa emitente
            . "<verAplic>{$verAplic}</verAplic>"
            . "<dPrevEntrega>{$std->dPrevEntrega}</dPrevEntrega>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.9. Evento: Informação de Pagamento Antecipado
     * Função: Permitir que o emitente da NF-e relacione as notas de pagamento antecipado às notas de fornecimento,
     * a fim de abater as parcelas de antecipação de pagamento, conforme Art. 10. § 4º.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Emitente da NF-e
     * Código do Tipo de Evento: 112160
     * Observação: Evento incremental, passível de cancelamento.
     */
    public function sefazInfoPagamentoAntecipado(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '112160';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        /* @todo FALTA XSD PARA DEFINIR A ESTRUTURA DAS TAG DO XML */
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>" //1=Empresa emitente
            . "<verAplic>{$verAplic}</verAplic>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.10. Evento: Solicitação de Apropriação de crédito presumido
     * Função: Evento a ser gerado pelo destinatário da NF-e, em relação às notas fiscais de aquisição emitidas por
     * terceiros que lhe gerem o direito à apropriação de crédito presumido, ou pelo emitente da NF-e, em relação às
     * notas fiscais de aquisição emitidas pelo próprio adquirente que lhe gerem o direito à apropriação de crédito
     * presumido.
     * Autor do Evento: Emitente (se tpNF=”0-Entrada”) ou Destinatário (se tpNF=”1-Saída”) da NF-e
     * Modelo: NF-e modelo 55
     * Código do Tipo de Evento: 211110
     * $std = new stdClass();
     * $std->chNFe = '12345678901234567890123456789012345678901234';
     * $std->nSeqEvento = 1;
     * $std->itens = json_decode(json_encode($itens));
     *
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazSolApropCredPresumido(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211110';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";

        /* @TODO acompanhar nos XSD pois está prevista alteração deste evento */
        /* xDecPag está definido na NT2026.011_v1.0 mas não existe no XSD */
        $xDecPag = 'Declaro, para fins de apropriacao do credito presumido solicitado, relativo a operacao registrada '
            . 'no documento fiscal eletronico a que se refere este evento: I - ja ter efetuado o pagamento integral do '
            . 'valor da operacao ao fornecedor, nos termos do art. 126, paragrafo 5o, II, da Lei Complementar no 214, '
            . 'de 16 de janeiro de 2025; II - estar ciente de que a prestacao de declaracao falsa sujeita-me as '
            . 'penalidades administrativas e sancoes penais previstas na legislacao, sem prejuizo do estorno do '
            . 'credito indevidamente apropriado com os acrescimos legais.';
        $gcred = '';
        foreach ($std->itens as $item) {
            $bc = self::formatValue($item->vBC, 2);
            $gcred .= "<gCredPresOper nItem=\"{$item->item}\">"
                . "<vBCCredPres>{$bc}</vBCCredPres>"
                . "<cCredPres>{$item->cCredPres}</cCredPres>";
            if (!empty($item->gIBSCredPres)) {
                $g = $item->gIBSCredPres;
                $pc = self::formatValue($g->pCredPres, 4);
                $vc = self::formatValue($g->vCredPres, 2);
                $gibs = "<gIBSCredPres>"
                    . "<pCredPres>{$pc}</pCredPres>"
                    . "<vCredPres>{$vc}</vCredPres>"
                    . "</gIBSCredPres>";
                $gcred .= $gibs;
            }
            if (!empty($item->gCBSCredPres)) {
                $g = $item->gCBSCredPres;
                $pc = self::formatValue($g->pCredPres, 4);
                $vc = self::formatValue($g->vCredPres, 2);
                $gcbs = "<gCBSCredPres>"
                    . "<pCredPres>{$pc}</pCredPres>"
                    . "<vCredPres>{$vc}</vCredPres>"
                    . "</gCBSCredPres>";
                $gcred .= $gcbs;
            }
            /* @todo aguardando alteração no XSD para incluir xDecPag*/
            //if (!empty($std->xDecPag)) {
            //    $gcred .= "<xDecPag>{$xDecPag}</xDecPag>";
            //}
            $gcred .= "</gCredPresOper>";
        }
        $tagAdic .= $gcred;

        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.11. Evento: Solicitação de Estorno de Crédito presumido apropriado via nota
     * Função: Evento a ser gerado pelo destinatário da NF-e em relação às notas fiscais de aquisição de emissão de
     * terceiros e que tenham solicitação de apropriação de crédito presumido na nota, ou pelo emitente da NF-e em
     * relação às notas fiscais de aquisição emitidas pelo próprio adquirente e que lhe gerem o direito à apropriação
     * de crédito presumido.
     * Autor do Evento: Emitente (se tpNF=”0-Entrada”) ou Destinatário (se tpNF=”1-Saída”) da NF-e
     * Modelo: NF-e modelo 55
     * Código do Tipo de Evento: 211114
     * Observação: Evento incremental, não passível de cancelamento.
     */
    public function sefazSolicitacaoEstornoCredPresNota(stdClass $std, ?string $verAplic = null): string
    {
        /* @todo FALTA XSD PARA DEFINIR A ESTRUTURA DAS TAG DO XML */
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211114';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vCredPresIBS = self::formatValue($item->vCredPresIBS, 2);
            $vCredPresCBS = self::formatValue($item->vCredPresCBS, 2);
            $tagAdic .= "<gCredPresOper nItem=\"{$item->item}\">"
                . "<vCredPresIBS>{$vCredPresIBS}</vCredPresIBS>"
                . "<vCredPresCBS>{$vCredPresCBS}</vCredPresCBS>"
                . "</gCredPresOper>";
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.12. Evento: Solicitação de Estorno de Crédito presumido apropriado via evento
     * Função: Evento a ser gerado pelo destinatário da NF-e em relação às notas fiscais de aquisição de emissão de
     * terceiros e que tenham evento de solicitação de apropriação de crédito presumido, ou pelo emitente da NF-e em
     * relação às notas fiscais de aquisição emitidas pelo próprio adquirente e que lhe gerem o direito à apropriação
     * de crédito presumido. Evento incremental, não passível de cancelamento.
     * Autor do Evento: Emitente (se tpNF=”0-Entrada”) ou Destinatário (se tpNF=”1-Saída”) da NF-e
     * Modelo: NF-e modelo 55
     * Código do Tipo de Evento: 211118
     * Observação: Evento incremental, não passível de cancelamento.
     */
    public function sefazSolicitacaoEstornoCrePresEvento(stdClass $std, ?string $verAplic = null): string
    {
        /* @todo FALTA XSD PARA DEFINIR A ESTRUTURA DAS TAG DO XML */
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211118';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vCredPresIBS = self::formatValue($item->vCredPresIBS, 2);
            $vCredPresCBS = self::formatValue($item->vCredPresCBS, 2);
            $tagAdic .= "<gCredPresOper nItem=\"{$item->item}\">"
                . "<vCredPresIBS>{$vCredPresIBS}</vCredPresIBS>"
                . "<vCredPresCBS>{$vCredPresCBS}</vCredPresCBS>"
                . "</gCredPresOper>";
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.13. Evento: Solicitação de Apropriação de Crédito de CBS relativo a bens recebidos em devolução de
     * vendas anteriores a janeiro/2027
     * Função: Evento a ser gerado pelo fornecedor para apropriação de crédito de CBS relativo a bens recebidos em
     * devolução a partir de 1º de janeiro de 2027, de vendas realizadas anteriormente à referida data, correspondente
     * ao valor das contribuições do PIS e da COFINS que tenham incidido sobre as respectivas operações. Legislação:
     * art. 379 da LCP 214/25.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Emitente (se tpNF=”0-Entrada”) ou Destinatário (se tpNF=”1-Saída”) da NF-e
     * Código do Tipo de Evento: 211122
     * Observação: Evento não é incremental, passível de cancelamento.
     * Só pode haver um evento ativo deste tipo. A autorização deste evento é efetuada no Ambiente Nacional da NF-e.
     * As URLs de produção e homologação podem ser encontradas no Portal Nacional da NF-e (www.nfe.fazenda.gov.br),
     * na aba “Serviços”, opção “Relação de Serviços Web”.
     */
    public function sefazSolicitacaoApropriacaoCredCBSDevolVenda2026(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211122';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 1;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vCredCBS = self::formatValue($item->vCredCBS, 2);
            $tagAdic .= "<gCreditoCBS nItem=\"{$item->item}\">"
                . "<vCredCBS>{$vCredCBS}</vCredCBS>"
                . "</gCreditoCBS>";
        }
        return $this->sefazEvento(
            'AN',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.14. Evento: Perecimento, perda, roubo ou furto durante o transporte contratado pelo adquirente
     * Função: Permitir ao adquirente informar quando uma aquisição for objeto de roubo, perda, furto ou perecimento.
     * O evento atual está relacionado aos bens que foram objeto de perecimento, perda, roubo ou furto em trânsito,
     * em fornecimentos com frete FOB.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Destinatário da NF-e em notas de saída
     * Código do Tipo de Evento: 211124
     * Observação: Evento incremental, passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     * @throws \Exception
     */
    public function sefazRouboPerdaTransporteAdquirente(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211124';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = self::formatValue($item->vIBS, 2);
            $vc = self::formatValue($item->vCBS, 2);
            $qtd = self::formatValue($item->quantidade, 4);
            $gc = "<gPerecimento nItem=\"{$item->item}\">"
                . "<vIBS>{$vi}</vIBS>"
                . "<vCBS>{$vc}</vCBS>"
                . "<gControleEstoque>"
                . "<qPerecimento>{$qtd}</qPerecimento>"
                . "<uPerecimento>{$item->unidade}</uPerecimento>"
                . "</gControleEstoque>"
                . "</gPerecimento>";
            $tagAdic .= $gc;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.15. Evento: Aceite de débito na apuração por emissão de nota de crédito
     * Função: Permitir ao destinatário da Nota de Crédito informar se concorda com os valores que serão lançados a
     * débito na apuração assistida de IBS e CBS.
     * Evento exigido para Nota de Crédito do tipo “01-Multa e Juros” e “04-Redução de valores ou quantidades”.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Destinatário da NF-e
     * Código do Tipo de Evento: 211128
     * Observação: Evento substitutivo, não passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazAceiteDebito(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211128';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>"
            . "<indAceitacao>{$std->indAceitacao}</indAceitacao>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.16. Evento: Imobilização de Item
     * Função: Evento a ser gerado pelo adquirente de bem, quando este for integrado ao seu ativo imobilizado, a fim
     * de viabilizar a adequada identificação, pelos sistemas da administração tributária, de prazo-limite para
     * apreciação de eventuais pedidos de ressarcimento do respectivo crédito, nos termos do art. 40, I da LC 214/2025.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Destinatário da NF-e (Adquirente)
     * Código do Tipo de Evento: 211130
     * Observação: Evento incremental, passível de cancelamento.
     *
     * $itens[1] = (object) [
     *      'item' => 1,
     *      'vIBS' => 10.00,
     *      'vCBS' => 10.00,
     *      'quantidade' => 10,
     *      'unidade' => 'PC'
     *  ];
     *
     *  $std = new stdClass;
     *  $std->chNFe = '12345678901234567890123456789012345678901234';
     *  $std->nSeqEvento = 1;
     *  $std->lote = null;
     *  $std->itens = $itens;
     *
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazImobilizacaoItem(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211130';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = self::formatValue($item->vIBS, 2);
            $vc = self::formatValue($item->vCBS, 2);
            $qtd = self::formatValue($item->quantidade, 4);
            $gc = "<gImobilizacao nItem=\"{$item->item}\">"
                . "<vIBS>{$vi}</vIBS>"
                . "<vCBS>{$vc}</vCBS>"
                . "<gControleEstoque>"
                . "<qImobilizado>{$qtd}</qImobilizado>"
                . "<uImobilizado>{$item->unidade}</uImobilizado>"
                . "</gControleEstoque>"
                . "</gImobilizacao>";
            $tagAdic .= $gc;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.17. Evento: Aceite de crédito na apuração por emissão de nota de débito
     * Função: Permitir ao fornecedor (destinatário da NF-e de débito) informar se concorda com os valores, constantes
     * em nota de débito emitida pelo adquirente, que serão lançados a crédito na apuração assistida de IBS e CBS
     * do fornecedor.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Destinatário da NF-e
     * Código do Tipo de Evento: 211134
     * Observação: Evento substitutivo, não passível de cancelamento.
     * Exigido para nota de débito do tipo “09-Retorno por recusa parcial na entrega”.
     */
    public function sefazAceiteCreditoNotaDebito(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211134';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>"
            . "<indAceitacao>{$std->indAceitacao}</indAceitacao>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.18. Evento: Solicitação de Apropriação de Crédito de Combustível
     * Função: Evento a ser gerado pelo adquirente de combustível listado no art. 172 da LC 214/2025 e que pertença à
     * cadeia de produção, distribuição e varejo desses combustíveis, para solicitar a apropriação de crédito referente
     * à parcela que for consumida em sua atividade comercial, observada a exceção do art. 180 da LC 214/2025.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Destinatário da NF-e (Adquirente de combustível que faça parte da cadeia
     * produtiva de combustíveis)
     * Código do Tipo de Evento: 211140
     * Observação: Evento incremental, não passível de cancelamento. Em caso de erro no preenchimento,
     * emitir evento 211144 - Solicitação de Estorno de Apropriação de Crédito de Combustível.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazApropriacaoCreditoComb(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211140';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = self::formatValue($item->vIBS, 2);
            $vc = self::formatValue($item->vCBS, 2);
            $qtd = self::formatValue($item->quantidade, 4);
            $gc = "<gConsumoComb nItem=\"{$item->item}\">"
                . "<vIBS>{$vi}</vIBS>"
                . "<vCBS>{$vc}</vCBS>"
                . "<gControleEstoque>"
                . "<qComb>{$qtd}</qComb>"
                . "<uComb>{$item->unidade}</uComb>"
                . "</gControleEstoque>"
                . "</gConsumoComb>";
            $tagAdic .= $gc;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.19. Evento: Solicitação de Estorno de Apropriação de Crédito de Combustível
     * Função: Permitir ao adquirente informar quando uma aquisição relacionada a combustível monofásico tiver o
     * crédito apropriado indevidamente, de forma a estornar o crédito a pedido do adquirente por meio deste evento.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Destinatário da NF-e
     * Código do Tipo de Evento: 211144
     * Observação: Evento incremental, não passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazEstornoCreditoComb(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211144';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = self::formatValue($item->vIBS, 2);
            $vc = self::formatValue($item->vCBS, 2);
            $qtd = self::formatValue($item->quantidade, 4);
            $gc = "<gConsumoComb nItem=\"{$item->item}\">"
                . "<vIBS>{$vi}</vIBS>"
                . "<vCBS>{$vc}</vCBS>"
                . "<gControleEstoque>"
                . "<qComb>{$qtd}</qComb>"
                . "<uComb>{$item->unidade}</uComb>"
                . "</gControleEstoque>"
                . "</gConsumoComb>";
            $tagAdic .= $gc;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.20. Evento: Solicitação de Apropriação de Crédito para bens e serviços que dependem de atividade do adquirente
     * Função: Evento a ser gerado pelo adquirente para apropriação de crédito de bens e serviços que dependam da sua
     * atividade.
     * Modelo: NF-e modelo 55/65
     * Autor do Evento: Destinatário da NF-e (adquirente).
     * Código do Tipo de Evento: 211150
     * Observação: Evento incremental, não passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazApropriacaoCreditoBens(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std, [55,65]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211150';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = number_format($item->vCredIBS, 2, '.', '');
            $vc = number_format($item->vCredCBS, 2, '.', '');
            $cred = "<gCredito nItem=\"{$item->item}\">"
                . "<vCredIBS>{$vi}</vCredIBS>"
                . "<vCredCBS>{$vc}</vCredCBS>"
                . "</gCredito>";
            $tagAdic .= $cred;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.21. Evento: Solicitação de Estorno de Crédito para bens e serviços que dependem de atividade do
     * adquirente (apropriado por solicitação)
     * Função: Permitir ao adquirente informar quando uma aquisição relacionada ao art. 57, I, tiver o crédito
     * apropriado indevidamente, de forma a estornar o crédito a pedido do adquirente por meio deste evento.
     * Modelo: NF-e modelo 55 / NFC-e modelo 65
     * Autor do Evento: Destinatário da NF-e (adquirente).
     * Código do Tipo de Evento: 211154
     * Observação: Evento incremental, não passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazEstornoCreditoBens(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std, [55,65]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211154';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = number_format($item->vCredIBS, 2, '.', '');
            $vc = number_format($item->vCredCBS, 2, '.', '');
            $cred = "<gCredito nItem=\"{$item->item}\">"
                . "<vCredIBS>{$vi}</vCredIBS>"
                . "<vCredCBS>{$vc}</vCredCBS>"
                . "</gCredito>";
            $tagAdic .= $cred;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.22. Evento: Solicitação de Estorno de Crédito para bens e serviços que dependem de atividade do
     * adquirente (apropriado automaticamente)
     * Função: Permitir ao adquirente informar quando uma aquisição relacionada ao art. 57, I, tiver o crédito
     * apropriado indevidamente, de forma a estornar o crédito a pedido do adquirente por meio deste evento.
     * Modelo: NF-e modelo 55 / NFC-e modelo 65
     * Autor do Evento: Destinatário da NF-e (adquirente).
     * Código do Tipo de Evento: 211158
     * Observação: Evento incremental, passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazEstonoCreditoBensAutomatico(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std, [55,65]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211158';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $vi = number_format($item->vCredIBS, 2, '.', '');
            $vc = number_format($item->vCredCBS, 2, '.', '');
            $cred = "<gCredito nItem=\"{$item->item}\">"
                . "<vCredIBS>{$vi}</vCredIBS>"
                . "<vCredCBS>{$vc}</vCredCBS>"
                . "</gCredito>";
            $tagAdic .= $cred;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.23. Evento: Declaração de IBS incidente sobre entrada de bem em área incentivada
     * Função: Permitir ao adquirente informar o IBS incidente sobre a entrada de bem em área incentivada, nos
     * termos do art. 446 da LC 214/25, quando tiverem sido beneficiados com alíquota zero.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Destinatário da NF-e (adquirente).
     * Código do Tipo de Evento: 211170
     * Observação: Evento incremental, passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazDeclaracaoIBSIncidenteALC(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std, [55]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211170';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>"
            . "<indInternalizacao>{$std->indInternalizacao}</indInternalizacao>";
        foreach ($std->itens as $item) {
            $vBC = self::formatValue($item->vBC, 2);
            $pAliqEfetIBSUF = self::formatValue($item->pAliqEfetIBSUF, 4);
            $vTribIBSUF = self::formatValue($item->vTribIBSUF, 2);
            $pAliqEfetIBSMun = self::formatValue($item->pAliqEfetIBSMun, 4);
            $vTribIBSMun = self::formatValue($item->vTribIBSMun, 2);
            $trib = "<gTribIBS nItem=\"{$item->item}\">"
                . "<vBC>{$vBC}</vBC>"
                . "<CST>{$item->CST}</CST>"
                . "<cClassTrib>{$item->cClassTrib}</cClassTrib>"
                . "<pAliqEfetIBSUF>{$pAliqEfetIBSUF}</pAliqEfetIBSUF>"
                . "<vTribIBSUF>{$vTribIBSUF}</vTribIBSUF>"
                . "<pAliqEfetIBSMun>{$pAliqEfetIBSMun}</pAliqEfetIBSMun>"
                . "<vTribIBSMun>{$vTribIBSMun}</vTribIBSMun>"
                . "</gTribIBS>";
            $tagAdic .= $trib;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.24. Evento: Percentuais de participação na aquisição de consórcio
     * Função: Permitir ao consórcio público informar a proporção de participação de cada ente consorciado no
     * financiamento da aquisição, nos termos do art. 473, § 5º, da LC 214/2025.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Destinatário da NF-e
     * Código do Tipo de Evento: 211180
     * Observação: Evento substitutivo, não passível de cancelamento.
     */
    public function sefazPercParticipacaoConsorcio(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std, [55]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211180';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        foreach ($std->itens as $item) {
            $perc = self::formatValue($item->percParticipacao, 4);
            $gperc = "<gPercParticipacao nOcorr=\"{$item->item}\">"
                . "<cUFEnteGov>{$item->cUFEnteGov}</cUFEnteGov>"
                . "<cMunEnteGov>{$item->cMunEnteGov}</cMunEnteGov>"
                . "<cUniao>{$item->cUniao}</cUniao>"
                . "<pParticipacao>{$perc}</pParticipacao>"
                . "</gPercParticipacao>";
            $tagAdic .= $gperc;
        }
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.25. Evento: Solicitação de Estorno de Crédito (Genérico)
     * Função: Evento a ser gerado pelo adquirente para estorno de crédito de bens e serviços.
     * Modelo: NF-e modelo 55
     * Autor do Evento: Destinatário da NF-e (adquirente).
     * Código do Tipo de Evento: 211190
     * Observação: Evento incremental, passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazSolEstonoCreditoGenerico(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std, [55]);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '211190';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 2;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.26. Evento: Manifestação sobre Pedido de Transferência de Crédito de IBS em Operações de Sucessão
     * Função: Evento a ser gerado pela sucessora em relação às notas fiscais de transferência de crédito de outra
     * sucessora da mesma empresa sucedida para informar aceite da transferência de crédito de IBS.
     * Autor: Empresa sucessora
     * Modelo: NF-e modelo 55
     * Código do Tipo de Evento: 212110
     * Observação: Evento Substitutivo, não passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazManifestacaoTransfCredIBS(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '212110';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 8;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>"
            . "<indAceitacao>{$std->indAceitacao}</indAceitacao>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * 2.27. Evento: Manifestação sobre Pedido de Transferência de Crédito de CBS em Operações de Sucessão
     * Função: Evento a ser gerado pela sucessora em relação às notas fiscais de transferência de crédito de outra
     * sucessora da mesma empresa sucedida para informar aceite da transferência de crédito de CBS.
     * Autor: Empresa sucessora
     * Modelo: NF-e modelo 55
     * Código do Tipo de Evento: 212120
     * Observação: Evento Substitutivo, não passível de cancelamento.
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazManifestacaoTransfCredCBS(stdClass $std, ?string $verAplic = null): string
    {
        //apenas 55
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '212120';
        if (empty($std->cUF)) {
            $std->cUF = $this->cUF;
        }
        if (empty($std->tpAutor)) {
            $std->tpAutor = 8;
        }
        $tagAdic = "<cOrgaoAutor>{$std->cUF}</cOrgaoAutor>"
            . "<tpAutor>{$std->tpAutor}</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>"
            . "<indAceitacao>{$std->indAceitacao}</indAceitacao>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * Evento: Manifestação do Fisco sobre Pedido de Transferência de Crédito de IBS em Operação de Sucessão
     * Modelo: NF-e modelo 55, Autor do Evento: Fisco, Código do Tipo de Evento: 412120
     *
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazManifestacaoFiscoTransfCredIBS(stdClass $std, ?string $verAplic = null): string
    {
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '412120';
        $tagAdic = "<cOrgaoAutor>{$this->cUF}</cOrgaoAutor>"
            . "<tpAutor>5</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>"
            . "<indDeferimento>{$std->indDeferimento}</indDeferimento>"
            . "<cMotivo>{$std->cMotivo}</cMotivo>"
            . "<xMotivo>{$std->xMotivo}</xMotivo>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * Evento: Manifestação do Fisco sobre Pedido de Transferência de Crédito de CBS em Operação de Sucessão
     * Modelo: NF-e modelo 55, Autor do Evento: Fisco, Código do Tipo de Evento: 412130
     *
     * @param stdClass $std
     * @param string|null $verAplic
     * @return string
     */
    public function sefazManifestacaoFiscoTransfCredCBS(stdClass $std, ?string $verAplic = null): string
    {
        $this->checkModel($std);
        $verAplic = $this->resolveVerAplic($verAplic);
        $tpEvento = '412130';
        $tagAdic = "<cOrgaoAutor>{$this->cUF}</cOrgaoAutor>"
            . "<tpAutor>5</tpAutor>"
            . "<verAplic>{$verAplic}</verAplic>"
            . "<indDeferimento>{$std->indDeferimento}</indDeferimento>"
            . "<cMotivo>{$std->cMotivo}</cMotivo>"
            . "<xMotivo>{$std->xMotivo}</xMotivo>";
        return $this->sefazEvento(
            'SVRS',
            $std->chNFe,
            $tpEvento,
            $std->nSeqEvento ?? 1,
            $tagAdic,
            null,
            null
        );
    }

    /**
     * Somente aceitar modelos permitidos, por padrão apenas 55
     * @param stdClass $std
     * @param array $allowedModels
     * @return void
     */
    protected function checkModel(stdClass $std, array $allowedModels = [55]): void
    {
        if (!in_array($this->modelo, $allowedModels)) {
            throw new InvalidArgumentException(
                'O ambiente está ajustado para o modelo ' . $this->modelo
                . ' e esse evento atende apenas o modelo ' . implode(' e ', $allowedModels)
            );
        }
        if (!empty($std->chNFe)) {
            $modeloChave = substr($std->chNFe, 20, 2);
            if (!in_array($modeloChave, $allowedModels)) {
                throw new InvalidArgumentException(
                    'A chave da NFe informada não é uma NFe modelo ' . implode(' e ', $allowedModels)
                );
            }
        }
    }

    /**
     * Resolve variavel verAplic
     * @param string|null $verAplic
     * @return string
     */
    protected function resolveVerAplic(?string $verAplic = null): string
    {
        if (!empty($verAplic)) {
            return $verAplic;
        }
        return !empty($this->verAplic) ? $this->verAplic : '4.00';
    }

    /**
     * Formata um valor numérico como string decimal, retornando null quando o valor for nulo ou não numérico.
     * Quando o valor possuir mais de duas casas decimais e o limite máximo informado for 4, formata com quatro
     * casas decimais.
     * Nos demais casos, formata com duas casas decimais.
     *
     * @param mixed $value Valor a ser formatado.
     * @param int $maxdec Número máximo de casas decimais permitido para a formatação.
     * @return string|null Valor formatado como string decimal ou null quando o valor for nulo ou inválido.
     */
    protected static function formatValue($value = null, int $maxdec = 2): ?string
    {
        if (is_null($value)) {
            return null;
        }
        if (!is_numeric($value)) {
            return null;
        }
        $str = (string) $value;
        $ponto = strrchr($str, '.');
        $numdec = ($ponto !== false) ? strlen($ponto) - 1 : 0;
        if ($numdec > 2 && $maxdec == 4) {
            return number_format((float) $value, 4, '.', '');
        }
        return number_format((float) $value, $maxdec, '.', '');
    }
}
