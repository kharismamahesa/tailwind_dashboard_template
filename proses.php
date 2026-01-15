<?php
require_once 'config.php';

header('Content-Type: application/json');

// Handle different actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'tambah':
            tambahUser($conn);
            break;
        case 'update':
            updateUser($conn);
            break;
        case 'delete':
            deleteUser($conn);
            break;
        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action === 'get') {
        getUser($conn);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
}

// Function to add user
function tambahUser($conn)
{
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); // Hash password with MD5
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // Check if username already exists
    $check = "SELECT id FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Username sudah digunakan!']);
        return;
    }

    $query = "INSERT INTO user (nama, username, password, alamat) VALUES ('$nama', '$username', '$password', '$alamat')";

    if (mysqli_query($conn, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil ditambahkan!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan data: ' . mysqli_error($conn)]);
    }
}

// Function to update user
function updateUser($conn)
{
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // Check if username already exists (except current user)
    $check = "SELECT id FROM user WHERE username = '$username' AND id != $id";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Username sudah digunakan!']);
        return;
    }

    // Build query
    $query = "UPDATE user SET nama = '$nama', username = '$username', alamat = '$alamat'";

    // Update password only if provided
    if (!empty($_POST['password'])) {
        $password = md5($_POST['password']);
        $query .= ", password = '$password'";
    }

    $query .= " WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil diupdate!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate data: ' . mysqli_error($conn)]);
    }
}

// Function to delete user
function deleteUser($conn)
{
    $id = (int)$_POST['id'];

    $query = "DELETE FROM user WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data: ' . mysqli_error($conn)]);
    }
}

// Function to get single user
function getUser($conn)
{
    $id = (int)$_GET['id'];

    $query = "SELECT * FROM user WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode($row);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    }
}

mysqli_close($conn);
