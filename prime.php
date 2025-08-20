<?php
$result = ""; // Default empty
$numberValue = ""; // To keep entered number after refresh

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['number']) && $_POST['number'] !== "") {
    $num = $_POST['number'];
    $numberValue = $num;
    $isPrime = true;

    if ($num <= 1) {
        $isPrime = false;
    } else {
        for ($i = 2; $i <= sqrt($num); $i++) {
            if ($num % $i == 0) {
                $isPrime = false;
                break;
            }
        }
    }

    if ($isPrime) {
        $result = "<div class='result prime'>✅ <b>$num</b> is a Prime Number.</div>";
    } else {
        $result = "<div class='result not-prime'>❌ <b>$num</b> is NOT a Prime Number.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prime Number Checker</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #74ebd5, #ACB6E5);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: linear-gradient(135deg, rgba(157, 250, 224, 1), rgba(253, 160, 213, 1));
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        text-align: center;
        width: 320px;
    }
    h1 {
        color: #333;
        margin-bottom: 15px;
    }
    input[type="number"] {
        padding: 10px;
        width: 80%;
        border: 2px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        margin-bottom: 15px;
        outline: none;
    }
    input[type="number"]:focus {
        border-color: #4facfe;
    }
    button {
        background: linear-gradient(90deg, #43cea2, #185a9d);
        border: none;
        padding: 10px 20px;
        color: white;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
    }
    button:hover {
        background: linear-gradient(90deg, #185a9d, #43cea2);
    }
    .result {
        margin-top: 15px;
        padding: 10px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
    }
    .prime {
        background: #d4edda;
        color: #155724;
        border: 2px solid #155724;
    }
    .not-prime {
        background: #f8d7da;
        color: #721c24;
        border: 2px solid #721c24;
    }
</style>
</head>
<body>
<div class="container">
    <h1>🔍 Prime Number Checker</h1>
    <form method="POST">
        <input type="number" name="number" placeholder="Enter a number" value="<?php echo $numberValue; ?>" required><br>
        <button type="submit">Check</button>
    </form>
    <?php echo $result; ?>
</div>
</body>
</html>
