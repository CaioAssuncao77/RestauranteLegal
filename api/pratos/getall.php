
<?php
// localhost/restaurantelegal/api/pratos/getall.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../../Config/Database.php';
require_once '../../DAO/PratoDAO.php';
require_once '../../DAO/BebidaDAO.php';

use RestauranteLegal\Config\Database;
use RestauranteLegal\DAO\PratoDAO;
use RestauranteLegal\DAO\BebidaDAO;


try {
    $database = new Database();
    $db = $database->conectar();
    
    $pratoDAO = new PratoDAO($db);
    $bebidaDAO = new BebidaDAO($db);
    // Buscar pratos e bebidas
    $stmtPratos = $pratoDAO->getall();
    $stmtBebidas = $bebidaDAO->getall();

    $pratos_arr = array();
    $bebidas_arr = array();

    // Percorrer os pratos
    while ($row = $stmtPratos->fetch(PDO::FETCH_ASSOC)) {
        $pratos_arr[] = array(
            "idPrato" => $row['idPrato'],
            "nomePrato" => $row['nomePrato'],
            "descricao" => $row['descricao'],
            "preco" => $row['preco']
        );
    }

    // Percorrer as bebidas
    while ($row = $stmtBebidas->fetch(PDO::FETCH_ASSOC)) {
        $bebidas_arr[] = array(
            "idBebida" => $row['idBebida'],
            "nomeBebida" => $row['nomeBebida'],
            "volumeML" => $row['volumeML'],
            "alcoolico" => $row['alcoolico'],
            "preco" => $row['preco']
        );
    }

    // Retornar pratos e bebidas
    if (count($pratos_arr) > 0 || count($bebidas_arr) > 0) {
        http_response_code(200);

        echo json_encode(array(
            "pratos" => $pratos_arr,
            "bebidas" => $bebidas_arr
        ));
    } else {
        http_response_code(404);

        echo json_encode(array(
            "Mensagem" => "Nenhum prato ou bebida encontrado."
        ));
    }

} catch (PDOException $e) {
    echo json_encode(array("Erro de Banco de Dados:" => $e->getMessage()));
} catch (Throwable $e) {
    echo json_encode(array("Erro:" => $e->getMessage()));
}
