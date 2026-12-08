<?php

class Validator
{
    public function obtenirDateDemain()
    {
        return json_encode([
            'date' => date('Y-m-d', strtotime('+1 day'))
        ]);
    }
}
