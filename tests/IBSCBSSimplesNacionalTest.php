<?php

declare(strict_types=1);

namespace NFePHP\NFe\Tests;

use NFePHP\NFe\Make;

/**
 * Tests targeting gTribSN (item) and gTribSN (IBSCBSTot) for Simples Nacional.
 */
class IBSCBSSimplesNacionalTest extends NFeTestCase
{
    protected Make $make;

    protected function setUp(): void
    {
        $this->make = new Make();
    }

    public function test_taggTribSN_emitsGIBSSN_whenPIBSSNIsZero(): void
    {
        $std = new \stdClass();
        $std->item = 1;
        $std->pIBSSN = 0;
        $std->vIBSSN = 0;
        $std->pCBSSN = 0.9000;
        $std->vCBSSN = 0.90;

        $result = $this->make->taggTribSN($std);

        $xml = $result->ownerDocument->saveXML($result);
        $this->assertStringContainsString('<gIBSSN>', $xml);
        $this->assertStringContainsString('<pIBSSN>0.0000</pIBSSN>', $xml);
        $this->assertStringContainsString('<vIBSSN>0.00</vIBSSN>', $xml);
        $this->assertStringContainsString('<gCBSSN>', $xml);
        $this->assertStringContainsString('<pCBSSN>0.9000</pCBSSN>', $xml);
        $this->assertStringContainsString('<vCBSSN>0.90</vCBSSN>', $xml);
    }

    public function test_taggTribSN_omitsGIBSSN_whenPIBSSNNotInformed(): void
    {
        $std = new \stdClass();
        $std->item = 1;
        $std->pCBSSN = 8.8000;
        $std->vCBSSN = 8.80;

        $result = $this->make->taggTribSN($std);

        $xml = $result->ownerDocument->saveXML($result);
        $this->assertStringNotContainsString('<gIBSSN>', $xml);
        $this->assertStringContainsString('<gCBSSN>', $xml);
    }

    public function test_tagIBSCBSTot_emitsGTribSN_withZeroIBS_whenItemHasOnlyCBSSN(): void
    {
        $item = new \stdClass();
        $item->item = 1;
        $item->pCBSSN = 8.8000;
        $item->vCBSSN = 8.80;
        $this->make->taggTribSN($item);

        $result = $this->make->tagIBSCBSTot(new \stdClass());

        $xml = $result->ownerDocument->saveXML($result);
        $this->assertStringContainsString('<gTribSN>', $xml);
        $this->assertStringContainsString('<vIBSSN>0.00</vIBSSN>', $xml);
        $this->assertStringContainsString('<vCBSSN>8.80</vCBSSN>', $xml);
    }

    public function test_tagIBSCBSTot_omitsGTribSN_whenNoItemHasGTribSN(): void
    {
        $result = $this->make->tagIBSCBSTot(new \stdClass());

        $xml = $result->ownerDocument->saveXML($result);
        $this->assertStringNotContainsString('<gTribSN>', $xml);
    }
}
