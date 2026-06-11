Phyo Min Htet, [9/5/2024 7:11 PM]
<?php
session_start();

// Handle session destruction if the cross icon is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_session'])) {
    session_destroy(); // Destroy the session
    header("Location: " . $_SERVER['PHP_SELF']); // Redirect to refresh the page
    exit();
}

// Handle resetting the data in the table
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_data'])) {
    // Clear the session variables responsible for storing the answers
    $_SESSION['user_answers'] = [];
    header("Location: " . $_SERVER['PHP_SELF']); // Reload the page to reflect the changes
    exit();
}

// Retrieve session data if it exists
$score = $_SESSION['score'] ?? 0;
$user_answers = $_SESSION['user_answers'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Answers</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Cherry Bomb One", system-ui;
            font-weight: 400;
            font-style: normal;
            font-size: 50px;
            margin: 0;
            padding: 0;
            background: white;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            position: relative;
            margin-left: 110px;
            box-shadow: 0 0 30px #527359;
        }

        th, td {
            padding: 25px;
            border: 1px solid #ddd;
            text-align: center;
            font-family: "Cherry Bomb One", system-ui;
        }

        th {
            font-weight: 400;
            font-size: 50px;
            background-color: #94CFA0;
            color: white;
        }

        td {
            font-weight: 200;
            font-size: 35px;
        }

        tbody tr:nth-child(even) {
            background-color: #94CFA0;
            color: #D7EFDB;
        }

        tbody tr:nth-child(odd) {
            background-color: #D7EFDB;
            color: #94CFA0;
        }

        
        .wrong-answer .user{            
            color: red !important;             
        }
        
        .correct-answer {
            background-color: inherit;
            color: inherit;
        }

        .cross {
            position: absolute;
            top: 8%;
            right: 40px;
            transform: translateY(-50%);
            width: 70px;
            height: 70px;
        }

        .reset-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            font-size: 30px;
            cursor: pointer;
            background-color: #94CFA0;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<form action="a4chresult.php" method="post">
    <input type="hidden" name="reset_session" value="1">
    <input type="image" src="image/Cross.png" class="cross" alt="Reset Session">
</form>

Phyo Min Htet, [9/5/2024 7:11 PM]
<div class="div">
    <table>
        <thead>
            <tr>
                <th>Your Answers</th>
                <th>Correct Answers</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($user_answers)): ?>
            <tr>
                <td colspan="2">No answers available.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($user_answers as $answer): ?>                
                <tr class="<?php echo ($answer['user_answer'] !== $answer['correct_answer']) ? 'wrong-answer' : 'correct-answer'; ?>">
                    <td class="user"><?php echo htmlspecialchars($answer['user_answer']); ?></td>
                    <td><?php echo htmlspecialchars($answer['correct_answer']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>