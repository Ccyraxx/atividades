<?php

require_once("Prato.php");

class Pedido
{

    private string $nomeCliente;
    private string $nomeGarcom;
    private Prato $prato;

    function __construct(string $nomeCliente, string $nomeGarcom, Prato $prato)
    {
        $this->nomeCliente = $nomeCliente;
        $this->nomeGarcom = $nomeGarcom;
        $this->prato = $prato;
    }

    public function getNomeCliente(): string
    {
        return $this->nomeCliente;
    }
    public function setNomeCliente(string $nomeCliente): self
    {
        $this->nomeCliente = $nomeCliente;

        return $this;
    }

    public function getNomeGarcom(): string
    {
        return $this->nomeGarcom;
    }
    public function setNomeGarcom(string $nomeGarcom): self
    {
        $this->nomeGarcom = $nomeGarcom;

        return $this;
    }

    public function getPrato(): Prato
    {
        return $this->prato;
    }
    public function setPrato(Prato $prato): self
    {
        $this->prato = $prato;

        return $this;
    }
}
