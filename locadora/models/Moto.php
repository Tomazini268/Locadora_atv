<?php
namespace Models;
use Interfaces\Locavel;

/**
 * Classe que representa uma Moto no sistema
 */
class Moto extends Veiculo implements Locavel {
    public function calcularAluguel(int $dias): float {
        return $dias * DIARIA_MOTO;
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