<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once('config.php');
$db = new PDO("mysql:host=$hostname;dbname=$dbname", $username, $password);

parse_str(file_get_contents('php://input'), $parsedBody);

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $day = $_GET;

        if (empty($day['day'])) {
            read_food($db);
        } else {
            //echo "here";
            read_food_by_day($db, $day);
        }
        break;
    case 'POST':
        create_food_entry($db, $_POST);
        break;
    case 'PUT':
        update_food_price($db, $parsedBody ?: $_GET);
        break;
    case 'DELETE':
        $restaurant = $_GET['restaurant'] ?? '';
        delete_parsed($db, $restaurant);
        break;
}

function read_food($db)
{
    $stmt = $db->query('SELECT * from parsed;');
    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($foods);
}

function read_food_by_day($db, $day)
{
    $stmt = $db->prepare('SELECT * from parsed WHERE day = :day;');
    $stmt->bindParam(':day', $day['day']);
    $stmt->execute();
    $foods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($foods);
}


function create_food_entry($db, $data)
{
    $food = isset($data['food']) ? trim($data['food']) : '';
    $price = isset($data['price']) ? trim($data['price']) : '';
    $restaurant = isset($data['restaurant']) ? trim($data['restaurant']) : '';

    if ($food === '' || $price === '' || $restaurant === '') {
        http_response_code(400);
        echo json_encode(array('error' => 'Missing data'));
        return;
    }

    $days = array("pondelok", "utorok", "streda", "štvrtok", "piatok", "sobota", "nedeľa");
    for ($i = 0; $i < 7; $i++) {
        $image = null;
        $sql = "INSERT INTO parsed (food, price, restaurant, day, image) VALUES (:food, :price, :restaurant, :day, :image)";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":food", $food);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":restaurant", $restaurant);
        $stmt->bindParam(":day", $days[$i]);
        $stmt->bindParam(":image", $image);
        $stmt->execute();
        echo json_encode(array('success' => 'Data created successfully'));
    }
}

function update_food_price($db, $data)
{
    $id = isset($data['id']) ? $data['id'] : null;
    $price = isset($data['price']) ? $data['price'] : null;

    if ($id === null || $price === null) {
        http_response_code(400);
        echo json_encode(array('error' => 'Missing data'));
        return;
    }

    $stmt = $db->prepare('UPDATE parsed SET price = :price WHERE id = :id;');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':price', $price);
    $stmt->execute();
    echo json_encode(array('success' => 'Data update'));
}

function delete_parsed($db, $restaurant)
{
    if (empty($restaurant)) {
        echo json_encode(array('error' => 'Delete error'));
        http_response_code(400);
        return;
    } else {
        $stmt = $db->prepare('DELETE FROM parsed WHERE restaurant = :restaurant');
        $stmt->bindParam(':restaurant', $restaurant);
        $stmt->execute();
        echo json_encode(array('success' => 'Data delete!'));
    }
}