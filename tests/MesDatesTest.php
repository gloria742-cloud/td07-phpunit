<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Validator.php';

class MesDatesTest extends TestCase
{
    public function testRetourneDuJson()
    {
        $validator = new Validator();
        $resultat = $validator->obtenirDateDemain();

        $this->assertJson($resultat);
    }

    public function testDateEstDemain()
    {
        $validator = new Validator();
        $resultat = json_decode(
            $validator->obtenirDateDemain(),
            true
        );

        $demain = date('Y-m-d', strtotime('+1 day'));

        $this->assertEquals($demain, $resultat['date']);
    }
}
