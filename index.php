<?php
include "config.php";

/* -------------------------
   Pagination Settings
-------------------------- */
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

/* -------------------------
   Search Handling
-------------------------- */
$search = "";
$where = "";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE 
        first_name LIKE '%$search%' OR
        last_name LIKE '%$search%' OR
        city LIKE '%$search%' OR
        country LIKE '%$search%'";
}

/* -------------------------
   Total Records Count
-------------------------- */
$countSql = "SELECT COUNT(*) AS total FROM tbl_customers $where";
$countResult = mysqli_query($conn, $countSql);
$totalRecords = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalRecords / $limit);

/* -------------------------
   Fetch Data with Limit
-------------------------- */
$sql = "SELECT * FROM tbl_customers 
        $where 
        ORDER BY id ASC 
        LIMIT $limit OFFSET $offset";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers List</title>
    <style>
        body { font-family: Arial; }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .search-box {
            margin-bottom: 15px;
        }
        .pagination {
            margin-top: 15px;
            text-align: center;
        }
        .pagination a {
            padding: 6px 10px;
            border: 1px solid #000;
            margin: 2px;
            text-decoration: none;
            color: #000;
        }
        .pagination a.active {
            background-color: #007bff;
            color: #fff;
        }
        .pagination a:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>

<h2>Customers List</h2>

<!-- 🔍 Search Form -->
<form method="get" class="search-box">
    <input type="text" name="search" placeholder="Search"
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>

<!-- 📋 Customers Table -->
<table>
    <tr>
        <th>Sl.No</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>City</th>
        <th>Country</th>
        <th>Mobile Number</th>
        <th>Date & Time</th>
    </tr>

<?php
$sl = $offset + 1;

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$sl++."</td>";
        echo "<td>".$row['first_name']."</td>";
        echo "<td>".$row['last_name']."</td>";
        echo "<td>".$row['city']."</td>";
        echo "<td>".$row['country']."</td>";
        echo "<td>".$row['mobile_number']."</td>";
        echo "<td>".$row['date_n_time']."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No records found</td></tr>";
}
?>

</table>

<!-- 📄 Pagination -->
<div class="pagination">
<?php
if ($totalPages > 1) {

    // First
    if ($page > 1) {
        echo '<a href="?search='.$search.'&page=1">First</a>';
    }

    // Previous
    if ($page > 1) {
        echo '<a href="?search='.$search.'&page='.($page-1).'">« Prev</a>';
    }

    // Page Numbers
    for ($i = 1; $i <= $totalPages; $i++) {
        $active = ($i == $page) ? "active" : "";
        echo '<a class="'.$active.'" href="?search='.$search.'&page='.$i.'">'.$i.'</a>';
    }

    // Next
    if ($page < $totalPages) {
        echo '<a href="?search='.$search.'&page='.($page+1).'">Next »</a>';
    }

    // Last
    if ($page < $totalPages) {
        echo '<a href="?search='.$search.'&page='.$totalPages.'">Last</a>';
    }
}
?>
</div>

</body>
</html>
