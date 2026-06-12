<?php

declare(strict_types=1);

require_once 'Receita.php';
require_once 'Despesa.php';

class Carteira
{
    private float $saldo = 0;

    private array $historico = [];

    public function adicionarTransacao(Transacao $transacao): void
    {
        if ($transacao instanceof Receita) {
            $this->saldo += $transacao->getValor();
        }

        if ($transacao instanceof Despesa) {

            if ($transacao->getValor() > $this->saldo) {
                throw new Exception(
                    'Saldo insuficiente para realizar esta despesa.'
                );
            }

            $this->saldo -= $transacao->getValor();
        }

        $this->historico[] = $transacao;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getHistorico(): array
    {
        return $this->historico;
    }
}