<?php

namespace Luizlins\Projeto01\Infraestrutura\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Repositorios\RepositorioPacienteInterface;
use Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao;
use DateTimeImmutable;
use PDO;
use PDOStatement;

class RepositorioPaciente implements RepositorioPacienteInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function listar(): array
    {
        $sqlQuery = "SELECT * FROM pacientes;";
        $stmt = $this->conexao->query($sqlQuery);

        return $this->hidratacao($stmt);
    }

    public function inserir(Paciente $paciente): bool
    {
        $inserirQuery = "INSERT INTO pacientes (
            cpf,
            nome,
            telefone,
            data_nascimento
        ) VALUES (
            :cpf,
            :nome,
            :telefone,
            :data_nascimento
        );";
        $stmt = $this->conexao->prepare($inserirQuery);

        return $stmt->execute([
            ':cpf'             => $paciente->recuperarCpf(),
            ':nome'            => $paciente->recuperarNome(),
            ':telefone'        => implode(',', $paciente->recuperarTelefones()),
            ':data_nascimento' => $paciente->recuperarDataNascimento()->format('Y-m-d'),
        ]);
    }

    public function deletar(Paciente $paciente): bool
    {
        $stmt = $this->conexao->prepare("DELETE FROM pacientes WHERE cpf = ?;");
        $stmt->bindValue(1, $paciente->recuperarCpf());
        return $stmt->execute();
    }

    public function atualizar(Paciente $paciente): bool
    {
        $atualizarQuery = "UPDATE pacientes
                            SET
                                nome = :nome,
                                telefone = :telefone,
                                data_nascimento = :data_nascimento
                            WHERE
                                cpf = :cpf;";
        $stmt = $this->conexao->prepare($atualizarQuery);
        $stmt->bindValue(':nome', $paciente->recuperarNome());
        $stmt->bindValue(':telefone', implode(',', $paciente->recuperarTelefones()));
        $stmt->bindValue(':data_nascimento', $paciente->recuperarDataNascimento()->format('Y-m-d'));
        $stmt->bindValue(':cpf', $paciente->recuperarCpf());

        return $stmt->execute();
    }

    public function recuperar(Paciente $paciente): bool
    {
        return false;
    }

    private function hidratacao(PDOStatement $stmt): array
    {
        $listaDados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $listaPacientes = [];

        foreach ($listaDados as $dados) {
            $listaPacientes[] = new Paciente(
                $dados['cpf'],
                $dados['nome'],
                explode(',', $dados['telefone']),
                new DateTimeImmutable($dados['data_nascimento']),
            );
        }

        return $listaPacientes;
    }
}
