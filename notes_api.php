<?php
header("Content-Type: application/json");
require "db.php";

// Helper function to send response
function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['REQUEST_URI'];
$parts = explode("/", trim(parse_url($path, PHP_URL_PATH), "/"));
$id = $parts[count($parts)-1] ?? null;

// CRUD Routes
try {
    // CREATE (POST /notes)
    if ($method === "POST" && $id === "notes") {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!isset($input["title"])) {
            respond(["error" => "Title is required"], 400);
        }
        $stmt = $pdo->prepare("INSERT INTO notes (title, descriptive_text) VALUES (:title, :text)");
        $stmt->execute([
            ":title" => $input["title"],
            ":text" => $input["descriptive_text"] ?? null
        ]);
        $newId = $pdo->lastInsertId();
        $note = $pdo->query("SELECT * FROM notes WHERE id = $newId")->fetch(PDO::FETCH_ASSOC);
        respond($note, 201);
    }

    // READ ALL (GET /notes)
    if ($method === "GET" && $id === "notes") {
        $notes = $pdo->query("SELECT * FROM notes ORDER BY last_modified DESC")->fetchAll(PDO::FETCH_ASSOC);
        respond($notes);
    }

    // READ ONE (GET /notes/{id})
    if ($method === "GET" && is_numeric($id)) {
        $stmt = $pdo->prepare("SELECT * FROM notes WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $note = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($note) {
            respond($note);
        } else {
            respond(["error" => "Note not found"], 404);
        }
    }

    // UPDATE (PUT /notes/{id})
    if ($method === "PUT" && is_numeric($id)) {
        $input = json_decode(file_get_contents("php://input"), true);
        $stmt = $pdo->prepare("UPDATE notes SET title = :title, descriptive_text = :text WHERE id = :id");
        $stmt->execute([
            ":title" => $input["title"] ?? "",
            ":text" => $input["descriptive_text"] ?? "",
            ":id" => $id
        ]);
        $note = $pdo->query("SELECT * FROM notes WHERE id = $id")->fetch(PDO::FETCH_ASSOC);
        respond($note);
    }

    // DELETE (DELETE /notes/{id})
    if ($method === "DELETE" && is_numeric($id)) {
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = :id");
        $stmt->execute([":id" => $id]);
        respond(["message" => "Note deleted"]);
    }

    respond(["error" => "Invalid endpoint"], 404);

} catch (Exception $e) {
    respond(["error" => "Server error", "details" => $e->getMessage()], 500);
}
