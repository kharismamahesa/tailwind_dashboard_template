<?php
require_once 'config.php';

// DataTables Server-Side Processing
$request = $_GET;

// Columns
$columns = array(
    0 => 'id',
    1 => 'nama',
    2 => 'username',
    3 => 'alamat'
);

// Get total records
$sql = "SELECT COUNT(id) as total FROM user";
$result = mysqli_query($conn, $sql);
$totalData = mysqli_fetch_assoc($result)['total'];
$totalFiltered = $totalData;

// Search
$sql = "SELECT * FROM user WHERE 1=1";

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($conn, $request['search']['value']);
    $sql .= " AND (nama LIKE '%" . $search . "%' ";
    $sql .= " OR username LIKE '%" . $search . "%' ";
    $sql .= " OR alamat LIKE '%" . $search . "%')";

    // Get filtered count
    $resultFiltered = mysqli_query($conn, "SELECT COUNT(id) as total FROM user WHERE (nama LIKE '%" . $search . "%' OR username LIKE '%" . $search . "%' OR alamat LIKE '%" . $search . "%')");
    $totalFiltered = mysqli_fetch_assoc($resultFiltered)['total'];
}

// Order
if (isset($request['order'][0]['column']) && isset($columns[$request['order'][0]['column']])) {
    $orderColumn = $columns[$request['order'][0]['column']];
    $orderDir = $request['order'][0]['dir'];
    $sql .= " ORDER BY " . $orderColumn . " " . $orderDir;
} else {
    $sql .= " ORDER BY id DESC";
}

// Pagination
$start = isset($request['start']) ? intval($request['start']) : 0;
$length = isset($request['length']) ? intval($request['length']) : 10;

if ($length != -1) {
    $sql .= " LIMIT " . $start . ", " . $length;
}

// Execute query
$result = mysqli_query($conn, $sql);

$data = array();
$no = $start + 1;

while ($row = mysqli_fetch_assoc($result)) {
    $nestedData = array();

    // No
    $nestedData[] = '<span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-r from-purple-600 to-blue-600 text-white font-bold text-sm">' . $no++ . '</span>';

    // Nama dengan avatar
    $initial = strtoupper(substr($row['nama'], 0, 1));
    $nestedData[] = '<div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-400 to-pink-400 flex items-center justify-center text-white font-bold">
                            ' . $initial . '
                        </div>
                        <span class="font-semibold text-gray-800">' . htmlspecialchars($row['nama']) . '</span>
                    </div>';

    // Username dengan badge
    $nestedData[] = '<span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-blue-700 font-medium text-sm">
                        <i class="fas fa-at"></i>
                        ' . htmlspecialchars($row['username']) . '
                    </span>';

    // Alamat
    $nestedData[] = '<i class="fas fa-map-marker-alt text-purple-500 mr-2"></i>' . htmlspecialchars($row['alamat']);

    // Action buttons
    $nestedData[] = '<div class="flex justify-center gap-2">
                        <button onclick="editUser(' . $row['id'] . ')" class="bg-gradient-to-r from-yellow-400 to-orange-400 hover:from-yellow-500 hover:to-orange-500 text-white px-4 py-2 rounded-xl font-semibold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </button>
                        <button onclick="deleteUser(' . $row['id'] . ')" class="bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white px-4 py-2 rounded-xl font-semibold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                            <i class="fas fa-trash-alt mr-1"></i>Hapus
                        </button>
                    </div>';

    $data[] = $nestedData;
}

// Response
$json_data = array(
    "draw"            => isset($request['draw']) ? intval($request['draw']) : 0,
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
);

echo json_encode($json_data);

mysqli_close($conn);
