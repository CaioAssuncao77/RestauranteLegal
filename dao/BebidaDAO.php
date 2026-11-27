<?php
namespace RestauranteLegal\DAO;

use PDO;

class BebidaDAO
{
    private PDO $db;
    private string $tabela = "bebidas";

    public function __construct(PDO $conexao)
    {
        $this->db = $conexao;
    }

    // Métodos da API
    public function getall()
    {
        $query = "SELECT idBebida, nomeBebida, volumeML, alcoolico, preco FROM " . $this->tabela;

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt;
    }
}
?>
