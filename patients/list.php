<?php
require_once "../config/db.php";
include "../includes/header.php";


function sortLink($column, $label, $currentSort, $currentOrder, $params){
    $order = ($currentSort === $column && $currentOrder === 'ASC') ? 'DESC' : 'ASC';
    $arrow = ($currentSort === $column)
        ? ($currentOrder === 'ASC' ? ' ▲' : ' ▼')
        : '';

    $query = http_build_query(array_merge($params, [
        'sort' => $column,
        'order' => $order,
        'page' => 1
    ]));

    return "<a href=\"?$query\">$label$arrow</a>";
}


$name      = trim($_GET['name'] ?? '');
$diagnosis = trim($_GET['diagnosis'] ?? '');

$sort   = $_GET['sort'] ?? 'patient_name';
$order  = $_GET['order'] ?? 'ASC';
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$limit  = 5;
$offset = ($page - 1) * $limit;

/* ================= SANITIZE SORT ================= */

$allowedSort  = ['patient_name', 'age'];
$allowedOrder = ['ASC', 'DESC'];

if (!in_array($sort, $allowedSort)) {
    $sort = 'patient_name';
}
if (!in_array($order, $allowedOrder)) {
    $order = 'ASC';
}

/* ================= BUILD WHERE (SIMPLE) ================= */

$where = [];
$params = [];

if ($name !== '') {
    $where[] = "p.patient_name LIKE :name";
    $params[':name'] = "%$name%";
}

if ($diagnosis !== '') {
    $where[] = "p.diagnosis LIKE :diagnosis";
    $params[':diagnosis'] = "%$diagnosis%";
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

/* ================= COUNT ================= */

$countStmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM patients p
     LEFT JOIN doctors d ON p.doctor_id = d.id
     $whereSql"
);

foreach ($params as $k => $v) {
    $countStmt->bindValue($k, $v);
}

$countStmt->execute();
$totalRows  = $countStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

/* ================= FETCH ================= */

$stmt = $pdo->prepare(
    "SELECT
        p.id,
        p.patient_name,
        p.email,
        p.phone,
        p.age,
        p.gender,
        p.diagnosis,
        d.doctor_name
     FROM patients p
     LEFT JOIN doctors d ON p.doctor_id = d.id
     $whereSql
     ORDER BY p.$sort $order
     LIMIT :limit OFFSET :offset"
);

foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

$queryString = http_build_query([
    'name' => $name,
    'diagnosis' => $diagnosis,
    'sort' => $sort,
    'order' => $order
]);
?>
<form method="GET" class="search-panel">
    <div class="search-grid-2">
        <input
            type="text"
            name="name"
            placeholder="Search by Patient Name"
            value="<?= htmlspecialchars($_GET['name'] ?? '') ?>"
        >

        <input
            type="text"
            name="diagnosis"
            placeholder="Search by Diagnosis"
            value="<?= htmlspecialchars($_GET['diagnosis'] ?? '') ?>"
        >
    </div>

    <div class="search-actions">
        <button type="submit" class="btn btn-success">Search</button>
        <a href="list.php" class="btn btn-secondary">Reset</a>
    </div>
</form>


<table>
    <tr>
        <th>
           <?= sortLink('patient_name', 'Name', $sort, $order, $params) ?>
        </th>
        <th>Email</th>
        <th>Phone</th>
        <th>
           <?= sortLink('age', 'Age', $sort, $order, $params) ?>
        </th>
        <th>Gender</th>
        <th>Diagnosis</th>
        <th>Doctor</th>
        <th>Actions</th>
    </tr>

<?php if (count($patients) === 0): ?>
    <tr>
        <td colspan="7">No patients found</td>
    </tr>
<?php endif; ?>

<?php foreach ($patients as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p['patient_name']) ?></td>
        <td><?= htmlspecialchars($p['email']) ?></td>
        <td><?= htmlspecialchars($p['phone']) ?></td>
        <td><?= $p['age'] ?></td>
        <td><?= htmlspecialchars($p['gender']) ?></td>
        <td><?= htmlspecialchars($p['diagnosis']) ?></td>
        <td><?= htmlspecialchars($p['doctor_name'] ?? '—') ?></td>

        <td>
            <a href="edit.php?id=<?= $p['id'] ?>"> 
              <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24"><g fill="green" stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="20" stroke-dashoffset="20" d="M3 21h18"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.2s" values="20;0"/></path><path stroke-dasharray="48" stroke-dashoffset="48" d="M7 17v-4l10 -10l4 4l-10 10h-4"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.2s" dur="0.6s" values="48;0"/></path><path stroke-dasharray="8" stroke-dashoffset="8" d="M14 6l4 4"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.8s" dur="0.2s" values="8;0"/></path></g></svg>
            </a> |
            <a href="delete.php?id=<?= $p['id'] ?>"
               onclick="return confirm('Delete patient?')">
               <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="red" d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zM17 6H7v13h10zM9 17h2V8H9zm4 0h2V8h-2zM7 6v13z"/></svg></a>
        </td>
    </tr>
<?php endforeach; ?>
</table>
<div class="pagination">
<?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>&<?= $queryString ?>">Prev</a>
<?php endif; ?>

<?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page + 1 ?>&<?= $queryString ?>">Next</a>
<?php endif; ?>
</div>
<?php include "../includes/footer.php"; ?>

