<?php
namespace Models;
use Interfaces\Locavel;

/**
 * Classe que representa um Carro no sistema
 */
class Carro extends Veiculo implements Locavel {
    public function calcularAluguel(int $dias): float {
        return $dias * DIARIA_CARRO;
    }

    public function alugar(): string {
        if ($this->disponivel) {
            $this->disponivel = false;
            return "Jogo '{$this->modelo}' alugado com sucesso!";
        }
        return "Jogo '{$this->modelo}' não está disponível.";
    }

    public function devolver(): string {
        if (!$this->disponivel) {
            $this->disponivel = true;
            return "Jogo '{$this->modelo}' devolvido com sucesso!";
        }
        return "Jogo '{$this->modelo}' já está na locadora.";
    }
}