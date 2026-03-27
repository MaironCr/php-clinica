<?php

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Modulos\Consulta;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioMedico;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

require_once "vendor/autoload.php";

$pdo = \Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao::criarConexao();
$pdo->exec("DELETE FROM medicos; DELETE FROM pacientes;");

// ---------- médicos ----------

$medicos = [
    new Medico(null, "CRM/PI 1234", "Carlos Mendes", "Cardiologia"),
    new Medico(null, "CRM/PI 5678", "Fernanda Lima", "Pediatria"),
    new Medico(null, "CRM/PI 9012", "Rafael Souza", "Ortopedia"),
];

$repoMedico = new RepositorioMedico();

foreach ($medicos as $medico) {
    $ok = $repoMedico->inserir($medico);
    echo $ok
        ? "Médico '{$medico->recuperarNome()}' inserido.\n"
        : "Falha ao inserir médico '{$medico->recuperarNome()}'.\n";
}


$pacientes = [
    new Paciente("173.116.816-00", "Ana Paula",      ["(86) 99111-2233"], new DateTimeImmutable("1990-04-15")),
    new Paciente("908.436.641-77", "Bruno Oliveira", ["(86) 98222-3344"], new DateTimeImmutable("1985-08-22")),
    new Paciente("724.234.232-50", "Carla Santos",   ["(86) 97333-4455"], new DateTimeImmutable("2000-01-30")),
];

$repoPaciente = new RepositorioPaciente();

foreach ($pacientes as $paciente) {
    $ok = $repoPaciente->inserir($paciente);
    echo $ok
        ? "Paciente '{$paciente->recuperarNome()}' inserido.\n"
        : "Falha ao inserir paciente '{$paciente->recuperarNome()}'.\n";
}

echo "\nPronto! Banco populado com sucesso.\n";
