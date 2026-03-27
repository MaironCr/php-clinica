<?php

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Modulos\Consulta;

require_once "./vendor/autoload.php";

$medico = new Medico(
    null,
    "CRM/PI 24546",
    "Luiz Lins",
    "Oftalmologista"
);

$dataNascimento = new DateTimeImmutable("1985-10-27");
$paciente = new Paciente(
    "529.982.247-25",
    "Maria Antonia",
    ["(86) 99992-0976"],
    $dataNascimento
);

$dataConsulta = new DateTimeImmutable("2026-03-01 13:00");
$consulta = new Consulta(
    $medico,
    $paciente,
    $dataConsulta,
    400.00
);

var_dump($consulta);