<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/db.php';

function makeSlug($str) {
    $str = strtolower(trim($str));
    $str = preg_replace('/[^a-z0-9-]+/', '-', $str);
    return trim($str, '-') . '-' . rand(10, 99);
}

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch();
            if (!$data) {
                http_response_code(404);
                echo json_encode(["success" => false, "message" => "Artikel tidak ditemukan"]);
                exit;
            }
            echo json_encode(["success" => true, "data" => $data]);
        } else {
            $stmt = $pdo->query("SELECT * FROM articles ORDER BY id DESC");
            echo json_encode(["success" => true, "data" => $stmt->fetchAll()]);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true) ?: $_POST;
        $title    = trim($input['title'] ?? '');
        $category = trim($input['category'] ?? 'Wisata Alam');
        $excerpt  = trim($input['excerpt'] ?? '');
        $content  = trim($input['content'] ?? '');
        $imageUrl = trim($input['image_url'] ?? '') ?: null;

        if ($title === '' || $content === '') {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "title dan content wajib diisi"]);
            exit;
        }

        if ($excerpt === '') {
            $excerpt = mb_substr($content, 0, 150) . '...';
        }

        $slug = makeSlug($title);
        $stmt = $pdo->prepare("
            INSERT INTO articles (title, slug, category, excerpt, content, image_url)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $slug, $category, $excerpt, $content, $imageUrl]);

        $newId = $pdo->lastInsertId();
        http_response_code(201);
        echo json_encode([
            "success" => true,
            "message" => "Artikel berhasil ditambahkan",
            "id" => (int)$newId,
            "slug" => $slug
        ]);
        break;

    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Parameter id wajib ada"]);
            exit;
        }

        $input = json_decode(file_get_contents("php://input"), true);
        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Body harus format JSON"]);
            exit;
        }

        $cek = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
        $cek->execute([$id]);
        $existing = $cek->fetch();
        if (!$existing) {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Artikel tidak ditemukan"]);
            exit;
        }

        $title    = trim($input['title'] ?? $existing['title']);
        $category = trim($input['category'] ?? $existing['category']);
        $excerpt  = trim($input['excerpt'] ?? $existing['excerpt']);
        $content  = trim($input['content'] ?? $existing['content']);
        $imageUrl = array_key_exists('image_url', $input) ? $input['image_url'] : $existing['image_url'];

        $stmt = $pdo->prepare("
            UPDATE articles
            SET title = ?, category = ?, excerpt = ?, content = ?, image_url = ?
            WHERE id = ?
        ");
        $stmt->execute([$title, $category, $excerpt, $content, $imageUrl, $id]);

        echo json_encode(["success" => true, "message" => "Artikel berhasil diupdate"]);
        break;

    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Parameter id wajib ada"]);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(["success" => false, "message" => "Artikel tidak ditemukan"]);
            exit;
        }

        echo json_encode(["success" => true, "message" => "Artikel berhasil dihapus"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["success" => false, "message" => "Method tidak didukung"]);
        break;
}