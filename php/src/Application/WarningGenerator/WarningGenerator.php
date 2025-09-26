<?php

namespace App\Application\WarningGenerator;


interface WarningGenerator
{
    public function generate() : WarningGenerationReport;
}
