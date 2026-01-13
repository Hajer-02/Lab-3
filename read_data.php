<?php
require "db_connection.php";

if (isset($_GET['reset'])) {
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$search_type = isset($_GET['search_type']) ? $_GET['search_type'] : '';
$search_text = isset($_GET['search_text']) ? $_GET['search_text'] : '';
$search_dept = isset($_GET['search_dept']) ? $_GET['search_dept'] : '';

$sql = "SELECT * FROM students WHERE 1=1";

if ($search_type == "number" && $search_text != '') {
    $sql .= " AND student_number LIKE '%" . mysqli_real_escape_string($connection, $search_text) . "%'";
} elseif ($search_type == "name" && $search_text != '') {
    $sql .= " AND full_name LIKE '%" . mysqli_real_escape_string($connection, $search_text) . "%'";
} elseif ($search_type == "department" && $search_dept != '' && $search_dept != 'All') {
    $sql .= " AND department = '" . mysqli_real_escape_string($connection, $search_dept) . "'";
}

$result = mysqli_query($connection, $sql);

$dept_result = mysqli_query($connection, "SELECT DISTINCT department FROM students");
$departments = [];
while ($d = mysqli_fetch_assoc($dept_result)) {
    $departments[] = $d['department'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>
    <style>
        table { border-collapse: collapse; width: 90%; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .edit-btn { background-color: #4CAF50; color: white; padding: 5px 15px; text-decoration: none; border-radius: 3px; }
        .edit-btn:hover { background-color: #45a049; }
        .search-form input, .search-form select, .search-form button { padding: 5px; margin: 5px; }
    </style>
    <script>
        function updateSearchInput() {
            var type = document.getElementById("search_type").value;
            var textInput = document.getElementById("text_input");
            var deptSelect = document.getElementById("dept_input");

            if (type === "department") {
                textInput.style.display = "none";
                deptSelect.style.display = "inline-block";
            } else {
                textInput.style.display = "inline-block";
                deptSelect.style.display = "none";
            }
        }
        window.onload = updateSearchInput;
    </script>
</head>
<body>

<h2>All Students</h2>

<form method="GET" class="search-form">
    <label>Search by:</label>
    <select name="search_type" id="search_type" onchange="updateSearchInput()">
        <option value="">--Select--</option>
        <option value="number" <?php if($search_type=="number") echo "selected"; ?>>Student Number</option>
        <option value="name" <?php if($search_type=="name") echo "selected"; ?>>Full Name</option>
        <option value="department" <?php if($search_type=="department") echo "selected"; ?>>Department</option>
    </select>

    <input type="text" name="search_text" id="text_input" placeholder="Enter search..." 
           value="<?php echo htmlspecialchars($search_text); ?>">

    <select name="search_dept" id="dept_input">
        <option value="">--Select Department--</option>
        <?php
        foreach ($departments as $dept) {
            $selected = ($dept == $search_dept) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($dept) . "' $selected>" . htmlspecialchars($dept) . "</option>";
        }
        ?>
    </select>

    <button type="submit">Search</button>
    <button type="submit" name="reset" value="1">Reset</button>
</form>

<table>
    <tr>
        <th>Student Number</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>Action</th>
    </tr>
    
    <?php
    if(mysqli_num_rows($result) > 0){
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["student_number"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["full_name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["department"]) . "</td>";
            echo "<td><a class='edit-btn' href='update_data.php?student_number=" . urlencode($row["student_number"]) . "'>Update</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No students found.</td></tr>";
    }
    ?>
    
</table>

<?php
mysqli_close($connection);
?>

</body>
</html>
