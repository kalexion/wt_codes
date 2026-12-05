<!DOCTYPE html>
<html>

<head>
    <title>Simple Calculator</title>
    <style>
        table {
            margin: auto;
            width: 40%;
            background: lightgray;
            text-align: center;
        }

        table,
        td {
            border: 1px solid black;
        }

        input {
            text-align: right;
        }
    </style>
</head>

<body>
    <form method="post">
        <table>
            <caption>
                <h2>SIMPLE CALCULATOR</h2>
            </caption>

            <tr>
                <td>Value 1:</td>
                <td><input type="text" name="num1"
                        value="<?php echo $_POST["num1"] ?? ""; ?>"></td>
                <td rowspan="2">
                    <input type="submit" name="submit" value="Calculate">
                </td>
            </tr>

            <tr>
                <td>Value 2:</td>
                <td><input type="text" name="num2"
                        value="<?php echo $_POST["num2"] ?? ""; ?>"></td>
            </tr>

            <?php if (isset($_POST["submit"])) {
                $a = $_POST["num1"];
                $b = $_POST["num2"];

                if (is_numeric($a) && is_numeric($b)) {
                    echo "<tr><td>Addition</td><td colspan='2'>" .
                        ($a + $b) .
                        "</td></tr>";
                    echo "<tr><td>Subtraction</td><td colspan='2'>" .
                        ($a - $b) .
                        "</td></tr>";
                    echo "<tr><td>Multiplication</td><td colspan='2'>" .
                        $a * $b .
                        "</td></tr>";

                    echo "<tr><td>Division</td><td colspan='2'>";
                    echo $b == 0 ? "Cannot divide by zero" : $a / $b;
                    echo "</td></tr>";
                } else {
                    echo "<tr><td colspan='3'>Enter valid numbers</td></tr>";
                }
            } ?>
        </table>
    </form>
</body>

</html>
