<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First 100 Even Numbers</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #a1c4fd, #c2e9fb);
            text-align: center;
            padding: 30px;
        }
        h1 {
            color: #2c3e50;
            text-shadow: 1px 1px 2px #fff;
        }
        .container {
            margin-top: 10px;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
            display: inline-block;
        }
        span {
            display: inline-block;
            margin: 5px;
            padding: 8px 12px;
            background-color: #2e0092ff;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            transition: transform 0.2s;
        }
        span:hover {
            transform: scale(1.1);
            background-color: #63e2fbff;
        }
    </style>
</head>
<body>

    <h1>✨ First 100 Even Numbers ✨</h1>
    <div class="container">
        <?php
            $count = 0;
            $num = 2; // First even number

            while ($count < 100) {
                echo "<span>$num</span>";
                $num += 2;
                $count++;
            }
        ?>
    </div>

</body>
</html>
