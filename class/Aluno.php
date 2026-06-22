<?php

class Aluno
{
    private ?int $codigo;
    private string $nome;
    private string $plano;
    private float $mensalidade;
    private int $meses;

    public function __construct(
        string $nome,
        string $plano,
        float $mensalidade,
        int $meses,
        ?int $codigo = null
    ) {
        $this->codigo = $codigo;
        $this->nome = $nome;
        $this->plano = $plano;
        $this->mensalidade = $mensalidade;
        $this->meses = $meses;
    }

    public function getCodigo(): ?int
    {
        return $this->codigo;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getPlano(): string
    {
        return $this->plano;
    }

    public function getMensalidade(): float
    {
        return $this->mensalidade;
    }

    public function getMeses(): int
    {
        return $this->meses;
    }

    public function calcularTotalContrato(): float
    {
        return $this->mensalidade * $this->meses;
    }
}
