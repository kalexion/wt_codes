<!DOCTYPE html>
<html>

<body>
    <form method="POST">
        <h3>Insert a student</h3>
        USN: <input name="usn" required><br>
        Name: <input name="name" required><br>
        Branch: <input name="branch" required><br>
        Semester: <input name="semester" required><br>
        College: <input name="college" required><br>
        <button name="action" value="insert">Insert</button>
    </form>

    <form method="POST">
        <h3>Display all students</h3>
        <button name="action" value="display">Display</button>
    </form>

    <form method="POST">
        <h3>Delete a student</h3>
        USN: <input name="usn_delete" required><br>
        <button name="action" value="delete">Delete</button>
    </form>

    <?php
    $conn = new mysqli("localhost", "root", "", "studs");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $action = $_POST["action"];

        if ($action == "insert") {
            $usn = $conn->real_escape_string($_POST["usn"]);
            $name = $conn->real_escape_string($_POST["name"]);
            $branch = $conn->real_escape_string($_POST["branch"]);
            $semester = (int) $_POST["semester"];
            $college = $conn->real_escape_string($_POST["college"]);

            $sql = "INSERT INTO students VALUES ('$usn', '$name', '$branch', '$semester', '$college')";
            echo $conn->query($sql)
                ? "Student inserted successfully."
                : "Error: " . $conn->error;
        } elseif ($action == "delete") {
            $usn = $conn->real_escape_string($_POST["usn_delete"]);
            $conn->query("DELETE FROM students WHERE usn = '$usn'");

            echo $conn->error ?:
                ($conn->affected_rows
                    ? "Student deleted."
                    : "No student found.");
        } elseif ($action == "display") {
            $result = $conn->query("SELECT * FROM students");

            if ($result->num_rows) {
                echo "<h3>Student records</h3><table border='1'><tr>
                  <th>USN</th><th>NAME</th><th>BRANCH</th>
                  <th>SEMESTER</th><th>COLLEGE</th></tr>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    foreach ($row as $value) {
                        echo "<td>$value</td>";
                    }
                    echo "</tr>";
                }

                echo "</table>";
            } else {
                echo "No student records found.";
            }
        }
    }
    ?>
</body>

</html>
