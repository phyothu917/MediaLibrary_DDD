<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Error <?= $code ?? '' ?></title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 500px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #e74c3c;
            margin: 0;
            font-size: 60px;
        }

        p {
            color: #555;
            font-size: 18px;
        }

        .details {
            margin-top: 15px;
            text-align: left;
            color: #333;
            font-size: 14px;
            background: #fafafa;
            padding: 10px;
            border-radius: 5px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        a:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<div class="box">

    <h1><?= $code ?? 'Error' ?></h1>

    <p><?= $message ?? 'Something went wrong' ?></p>

    <?php if (!empty($errors)): ?>
        <div class="details">
            <?php foreach ($errors as $field => $msgs): ?>
                <div>
                    <strong><?= htmlspecialchars($field) ?>:</strong>
                    <?= implode(', ', (array) $msgs) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <a href="index.php?page=home">Go Home</a>

</div>

</body>
</html>