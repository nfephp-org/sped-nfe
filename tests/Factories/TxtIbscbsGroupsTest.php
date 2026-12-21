<?php

declare(strict_types=1);

namespace NFePHP\NFe\Tests\Factories;

use NFePHP\NFe\Common\ValidTXT;
use NFePHP\NFe\Convert;
use PHPUnit\Framework\TestCase;

/**
 * Regressao do parser TXT LOCAL_V13 para grupos IBS/CBS que o builder XML ja
 * suportava, mas que faltavam na conversao TXT->XML:
 *  - gRedBC (UB16a): reducao de base IBS/CBS, achatado em campos do UB12
 *    (gRedBC_vRedBCIBS / gRedBC_vRedBCCBS), como os demais sub-grupos de IBSCBS;
 *  - gTribSN (UB124): tributacao do Simples Nacional IBS/CBS, linha-filha
 *    UB124|pIBSSN|vIBSSN|pCBSSN|vCBSSN| -> Make::taggTribSN.
 *
 * Fixture inteiramente ficticia (CNPJs, nomes e valores de teste).
 */
class TxtIbscbsGroupsTest extends TestCase
{
    private string $fixture;

    protected function setUp(): void
    {
        $this->fixture = dirname(__DIR__)
            . '/fixtures/txt/nfe_4.00_local_v13_ibscbs_gredbc_tribsn.txt';
    }

    public function test_fixture_txt_is_valid_for_local_v13(): void
    {
        $txt = file_get_contents($this->fixture);
        $this->assertNotFalse($txt);
        $this->assertSame([], ValidTXT::isValid($txt, ValidTXT::LOCAL_V13));
    }

    public function test_convert_emits_gredbc_and_tribsn_from_txt(): void
    {
        $txt = file_get_contents($this->fixture);
        $this->assertNotFalse($txt);

        $xmls = Convert::parse($txt, Convert::LOCAL_V13);

        $this->assertCount(1, $xmls);
        $xml = $xmls[0];
        $this->assertStringContainsString('<gRedBC>', $xml);
        $this->assertStringContainsString('<vRedBCIBS>1.00</vRedBCIBS>', $xml);
        $this->assertStringContainsString('<vRedBCCBS>2.00</vRedBCCBS>', $xml);
        $this->assertStringContainsString('<gTribSN>', $xml);
        $this->assertStringContainsString('<gIBSSN>', $xml);
        $this->assertStringContainsString('<pIBSSN>0.1234</pIBSSN>', $xml);
        $this->assertStringContainsString('<vIBSSN>1.23</vIBSSN>', $xml);
        $this->assertStringContainsString('<gCBSSN>', $xml);
        $this->assertStringContainsString('<pCBSSN>0.5678</pCBSSN>', $xml);
        $this->assertStringContainsString('<vCBSSN>5.67</vCBSSN>', $xml);
    }
}
