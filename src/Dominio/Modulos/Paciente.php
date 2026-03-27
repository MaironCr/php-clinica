<?php

namespace Luizlins\Projeto01\Dominio\Modulos;

use DateTimeImmutable;

class Paciente {

    function __construct(
        private string $cpf,
        private string $nome,
        private array $telefone,
        private DateTimeImmutable $dataNascimento
    ) {
        $cpfLimpo = preg_replace('/\D/', '', $cpf);

        if (!$this->cpfValido($cpfLimpo)) {
            throw new \InvalidArgumentException('CPF inválido.');
        }

        $this->cpf = $cpfLimpo;
    }

    private function cpfValido(string $cpf): bool
    {
        if (strlen($cpf) !== 11) {
            return false;
        }

        // rejeita sequências como 111.111.111-11
        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        // primeiro dígito verificador
        $soma = 0;
        for ($i = 0; $i < 9; $i++) {
            $soma += (int) $cpf[$i] * (10 - $i);
        }
        $primeiroDigito = ($soma % 11 < 2) ? 0 : 11 - ($soma % 11);

        if ((int) $cpf[9] !== $primeiroDigito) {
            return false;
        }

        // segundo dígito verificador
        $soma = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma += (int) $cpf[$i] * (11 - $i);
        }
        $segundoDigito = ($soma % 11 < 2) ? 0 : 11 - ($soma % 11);

        return (int) $cpf[10] === $segundoDigito;
    }

    public function recuperarCpf(): string
    {
        return $this->cpf;
    }

    public function recuperarNome(): string
    {
        return $this->nome;
    }

    public function recuperarTelefones(): array
    {
        return $this->telefone;
    }

    public function recuperarDataNascimento(): DateTimeImmutable
    {
        return $this->dataNascimento;
    }

}