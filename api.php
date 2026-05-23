<?php
header("Content-Type: application/json");

$host = 'localhost';
$db   = 'converter_app';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $action = isset($_GET['action']) ? $_GET['action'] : '';

        if ($action === 'get_countries') {
            $stmt = $pdo->query("SELECT * FROM countries");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        elseif ($action === 'get_cities') {
            $c_id = isset($_GET['country_id']) ? $_GET['country_id'] : 0;
            $stmt = $pdo->prepare("SELECT * FROM cities WHERE country_id = ?");
            $stmt->execute(array($c_id));
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);

        $amount = isset($data['amount']) ? $data['amount'] : 0;
        $target = isset($data['to_currency']) ? $data['to_currency'] : 'USD';

        // Example Conversion Rates (Assuming input is in MAD)
        $rates = array("USD" => 0.10, "EUR" => 0.09, "MAD" => 1.0);
        $rate = isset($rates[$target]) ? $rates[$target] : 1.0;
        $converted = $amount * $rate;


        $sql = "INSERT INTO transactions (client, email, country_id, city_id, amount, to_currency, result_amount) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(
            $data['client'], $data['email'], $data['country_id'],
            $data['city_id'], $amount, $target, $converted
        ));

        echo json_encode(array(
            "status" => "success",
            "converted_value" => $converted
        ));
    }
} catch (PDOException $e) {
    echo json_encode(array("status" => "error", "message" => $e->getMessage()));
}
?>