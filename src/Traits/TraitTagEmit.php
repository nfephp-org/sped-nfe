<?php

namespace NFePHP\NFe\Traits;

use NFePHP\Common\DOMImproved as Dom;
use stdClass;
use DOMElement;
use NFePHP\Common\Strings;

/**
 * @property Dom $dom
 * @property DOMElement $emit
 * @property DOMElement $enderEmit
 * @property DOMElement $emitIdeAdicional
 * @property int $crt
 * @method equilizeParameters($std, $possible)
 */
trait TraitTagEmit
{
    /**
     * Identificação do emitente da NF-e C01 pai A01
     * tag NFe/infNFe/emit
     */
    public function tagEmit(stdClass $std): DOMElement
    {
        $possible = [
            'xNome',
            'xFant',
            'IE',
            'IEST',
            'IM',
            'CNAE',
            'CRT',
            'CNPJ',
            'CPF',
            'ISUFEmit',
            'tpRegimeIBSCBS',
            'cIndOpCN'
        ];
        $std = $this->equilizeParameters($std, $possible);
        $this->crt = $std->CRT;
        $identificador = 'C01 emit -';
        $this->emit = $this->dom->createElement("emit");
        if (!empty($std->CNPJ)) {
            $this->dom->addChild(
                $this->emit,
                "CNPJ",
                $std->CNPJ,
                false,
                $identificador . "CNPJ do emitente"
            );
        } elseif (!empty($std->CPF)) {
            $this->dom->addChild(
                $this->emit,
                "CPF",
                Strings::onlyNumbers($std->CPF),
                false,
                $identificador . "CPF do remetente"
            );
        }
        $this->dom->addChild(
            $this->emit,
            "xNome",
            $std->xNome,
            true,
            $identificador . "Razão Social ou Nome do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "xFant",
            $std->xFant,
            false,
            $identificador . "Nome fantasia do emitente"
        );
        //NT2026.007-Emissão por Contribuinte exclusivo do IBS/CBS
        if (!empty($std->IE) && $std->IE !== 'ISENTO') {
            $std->IE = Strings::onlyNumbers($std->IE);
        }
        $this->dom->addChild(
            $this->emit,
            "IE",
            $std->IE,
            false,
            $identificador . "Inscrição Estadual do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "IEST",
            Strings::onlyNumbers($std->IEST),
            false,
            $identificador . "IE do Substituto Tributário do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "IM",
            Strings::onlyNumbers($std->IM),
            false,
            $identificador . "Inscrição Municipal do Prestador de Serviço do emitente"
        );
        if (!empty($std->IM) && !empty($std->CNAE)) {
            $this->dom->addChild(
                $this->emit,
                "CNAE",
                Strings::onlyNumbers($std->CNAE),
                false,
                $identificador . "CNAE fiscal do emitente"
            );
        }
        $this->dom->addChild(
            $this->emit,
            "CRT",
            $std->CRT,
            true,
            $identificador . "Código de Regime Tributário do emitente"
        );
        //PL_010h
        $this->dom->addChild(
            $this->emit,
            "tpRegimeIBSCBS",
            $std->tpRegimeIBSCBS,
            false,
            $identificador . "ipo de Regime de Apuração do IBS e da CBS (tpRegimeIBSCBS)"
        );
        //NT 2005.002 v1.50
        if ($this->schema > 9 && !empty($std->ISUFEmit)) {
            $this->dom->addChild(
                $this->emit,
                "ISUFEmit",
                $std->ISUFEmit,
                false,
                $identificador . "Inscrição do emitente da Suframa"
            );
        }
        if (!empty($std->cIndOpCN)) {
            $gContranotaPR = $this->dom->createElement("gContranotaPR");
            $this->dom->addChild(
                $gContranotaPR,
                "cIndOpCN",
                $std->cIndOpCN,
                true,
                $identificador . "Código do tipo de operação da contranota de produtor rural"
            );
            $this->emit->appendChild($gContranotaPR);
        }
        $this->buildEmit();
        return $this->emit;
    }

    /**
     * Endereço do emitente C05 pai C01
     * tag NFe/infNFe/emit/endEmit
     */
    public function tagenderEmit(stdClass $std): DOMElement
    {
        $possible = [
            'xLgr',
            'nro',
            'xCpl',
            'xBairro',
            'cMun',
            'xMun',
            'UF',
            'CEP',
            'cPais',
            'xPais',
            'fone'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'C05 enderEmit -';
        $this->enderEmit = $this->dom->createElement("enderEmit");
        $this->dom->addChild(
            $this->enderEmit,
            "xLgr",
            $std->xLgr,
            true,
            $identificador . "Logradouro do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "nro",
            $std->nro,
            true,
            $identificador . "Número do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "xCpl",
            $std->xCpl,
            false,
            $identificador . "Complemento do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "xBairro",
            $std->xBairro,
            true,
            $identificador . "Bairro do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "cMun",
            Strings::onlyNumbers($std->cMun),
            true,
            $identificador . "Código do município do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "xMun",
            $std->xMun,
            true,
            $identificador . "Nome do município do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "UF",
            strtoupper(trim($std->UF)),
            true,
            $identificador . "Sigla da UF do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "CEP",
            Strings::onlyNumbers($std->CEP),
            true,
            $identificador . "Código do CEP do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "cPais",
            Strings::onlyNumbers($std->cPais),
            false,
            $identificador . "Código do País do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "xPais",
            $std->xPais,
            false,
            $identificador . "Nome do País do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "fone",
            trim($std->fone ?? ''),
            false,
            $identificador . "Telefone do Endereço do emitente"
        );
        $this->buildEmit();
        return $this->enderEmit;
    }

    /**
     * Grupo de informações de Identificação Adicional
     * tag NFe/infNFe/emit/gIdentificacaoAdicional C23 pai C01
     */
    public function tagEmitgIdentificacaoAdicional(stdClass $std): DOMElement
    {
        $possible = [
            'CPFAdicional',
            'CNPJAdicional',
        ];
        $std = $this->equilizeParameters($std, $possible);
        $identificador = 'C23 gIdentificacaoAdicional -';
        $ide = $this->dom->createElement("gIdentificacaoAdicional");
        if (!empty($std->CPFAdicional)) {
            $this->dom->addChild(
                $ide,
                "CPFAdicional",
                Strings::onlyNumbers($std->CPFAdicional),
                true,
                "$identificador CPF do emitente"
            );
        } else {
            $this->dom->addChild(
                $ide,
                "CNPJAdicional",
                $std->CNPJAdicional,
                true,
                "$identificador CNPJ do emitente"
            );
        }
        $this->emitIdeAdicional = $ide;
        $this->buildEmit();
        return $ide;
    }

    /**
     * Complementa a TAG emit
     */
    protected function buildEmit()
    {
        $ender = $this->emit->getElementsByTagName("enderEmit")->item(0);
        if (!empty($this->emit) && !empty($this->enderEmit) && $ender === null) {
            $node = $this->emit->getElementsByTagName("IE")->item(0);
            if ($node === null) {
                $node = $this->emit->getElementsByTagName("IEST")->item(0);
            }
            if ($node === null) {
                $node = $this->emit->getElementsByTagName("IM")->item(0);
            }
            if ($node === null) {
                $node = $this->emit->getElementsByTagName("CRT")->item(0);
            }
            $this->emit->insertBefore($this->enderEmit, $node);
        }
        if (!empty($this->emit) && !empty($this->emitIdeAdicional)) {
            $node = $this->emit->getElementsByTagName("gContranotaPR")->item(0);
            if ($node === null) {
                $this->emit->appendChild($this->emitIdeAdicional);
            } else {
                $this->emit->insertBefore($this->emitIdeAdicional, $node);
            }
        }
    }
}
