<?php
header("Content-Type: application/json");

$data = [
  "20201237" => "✔️",
  "20201557" => "✔️",
  "20204218" => "✔️"
];

$id = $_GET['id'] ?? '';

if (array_key_exists($id, $data)) {
  echo json_encode(["status" => $data[$id]]);
} else {
  echo json_encode(["status" => "not_found"]);
}
?>
