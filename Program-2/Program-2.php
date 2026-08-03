<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill Calculator</title>
</head>
<body>

<form method="post">
    Enter Units Consumed:
    <input type="text" name="units" required>
    <input type="submit" value="Calculate">
</form>

<?php
if(isset($_POST['units']))
{
    $units = $_POST['units'];

    if($units <= 100)
    {
        $bill = $units * 5;
    }
    elseif($units <= 200)
    {
        $bill = (100 * 5) + (($units - 100) * 7);
    }
    elseif($units <= 300)
    {
        $bill = (100 * 5) + (100 * 7) + (($units - 200) * 10);
    }
    else
    {
        $bill = (100 * 5) + (100 * 7) + (100 * 10) + (($units - 300) * 12);
    }

    echo "<h1>Bill Amount: ₹".$bill."</h1>";
}
?>

</body>
</html>