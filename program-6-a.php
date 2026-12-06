<!DOCTYPE html>
<html>

<head>
    <title>Simple Calculator</title>
</head>

<body>
    <h2>SIMPLE CALCULATOR</h2>

    <form method="post">
        Value 1: <input type="text" name="num1" value="<?php echo $_POST[
            "num1"
        ] ?? ""; ?>"><br><br>
        Value 2: <input type="text" name="num2" value="<?php echo $_POST[
            "num2"
        ] ?? ""; ?>"><br><br>
        <input type="submit" name="submit" value="Calculate">
    </form>

    <?php if (isset($_POST["submit"])) {
        $a = $_POST["num1"];
        $b = $_POST["num2"];

        if (is_numeric($a) && is_numeric($b)) {
            echo "Addition: " . ($a + $b) . "<br>";
            echo "Subtraction: " . ($a - $b) . "<br>";
            echo "Multiplication: " . $a * $b . "<br>";
            echo "Division: " . ($b == 0 ? "Cannot divide by zero" : $a / $b);
        } else {
            echo "Enter valid numbers";
        }
    } ?>
</body>

</html>
