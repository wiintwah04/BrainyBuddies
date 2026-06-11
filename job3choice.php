<?php
session_start();

// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Determine the current level
if (!isset($_SESSION['current_level'])) {
    $_SESSION['current_level'] = 1; // Default to level 1
}

// Initialize session variables if it's the first question
if (!isset($_SESSION['question_ids'])) {
    $_SESSION['question_ids'] = [];
    $_SESSION['score'] = 0;
    $_SESSION['questions_answered'] = 0; // Track the number of answered questions
    $_SESSION['user_answers'] = []; // Store user answers and correct answers
}

// If a level button is clicked, reset everything for the new level
if (isset($_POST['level'])) {
    $_SESSION['current_level'] = (int)$_POST['level'];
    $_SESSION['question_ids'] = [];
    $_SESSION['score'] = 0;
    $_SESSION['questions_answered'] = 0;
    $_SESSION['user_answers'] = [];
}

// Fetch 5 random questions for the current level if not already selected
if (count($_SESSION['question_ids']) <11) {
    $level = $_SESSION['current_level'];
    $sql = "SELECT M_ID FROM Multiple WHERE M_Level = 3 and M_ID between 171 and 180 ORDER BY RAND() LIMIT 10";
    $result = $conn->query($sql);
    
    while ($row = $result->fetch_assoc()) {
        $_SESSION['question_ids'][] = $row['M_ID'];
    }
}

// Get the next question ID
$current_question_id = $_SESSION['question_ids'][$_SESSION['questions_answered']];
$sql = "SELECT * FROM Multiple WHERE M_ID = $current_question_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $question_id = $row['M_ID'];
    $option_a = $row['Moption_a'];
    $option_b = $row['Moption_b'];
    $option_c = $row['Moption_c'];
    $option_d = $row['Moption_d'];
    $correct_answer = $row['M_Answer']; // Store correct answer
    $imageData = $row['M_Image'];

} else {
    // No more questions, redirect to the result page
    header("Location: j3chresult.php");
    exit();
}

// If an answer is submitted, check correctness and update the score
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['answer'])) {
    $user_answer = ucfirst($_POST['answer']);
    
    // Store user answer and correct answer
    $_SESSION['user_answers'][] = [
        'question_id' => $question_id,
        'user_answer' => $user_answer,
        'correct_answer' => $correct_answer
    ];
   
    if ($user_answer == $correct_answer) {
        $_SESSION['score']++;
    }

    $_SESSION['questions_answered']++;

    // Check if 5 questions have been answered
    if ($_SESSION['questions_answered'] >= 10) {
        header("Location: j3chresult.php"); // Redirect to the result page after 5 questions
        exit();
    } else {
        header("Location: job3choice.php"); // Reload the page to show the next question
        exit();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Improved Layout</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&display=swap" rel="stylesheet">
    <style>
        body,
        html {
            background-image: url("image/bg6.jpg");
            display: flex;
            justify-content: center;
            overflow: hidden;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
        }
    .container {
            background-image: url("image/boardbg.jpg");
            background-color: #ffeb91;
            width: 800px;
            height: 360px;
            border-radius: 30px;
            border: 10px solid #d88e17;
            margin-top: 100px;
            position: relative;
            display: flex;
            justify-content: space-between;
        }

        .image-container2 img {
            height: 300px;
            width: 300px;
            border-radius: 50%;
            margin: 15px;
            object-fit: cover;
            background-clip: content-box;
            border: 15px solid #DFA951;
        }

        .content {
            padding: 15px 15px 15px 0;
            flex-grow: 1;
        }

        .cherry-bomb-one-regular {
            font-family: "Cherry Bomb One", sans-serif;
            font-size: 45px;
            color: rgb(255, 255, 255);
        }

        table {
            width: 100%;
        }

        td {
            padding-top: 10px;
            font-size: 55px;
        }

        .button2-div {
            position: absolute;
            bottom: 20px;
            right: 20px;
        }

        /* Custom Radio Button with Letters Inside */
        .custom-radio {
            display: flex;
            align-items: center;
            cursor: pointer;
            font-size: 40px;
            color: white;
        }

        .custom-radio input[type="radio"] {
            display: none;
        }

        .custom-radio label {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            margin-right: 15px;
            font-family: "Cherry Bomb One", sans-serif;
            font-size: 22px;
            color: #FFC340;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .custom-radio input[type="radio"]:checked + label {
            background-color: yellow;
            color: #FFC340;
        }

        .button1-div {
            position: absolute;
            top: 20px;
            left: 20px;
        }

        html {
            cursor: url("cursorr.png"), auto;
        }

        input[type="image"] {            
            cursor: url("cursorr.png"), auto;
        }

        input[type="radio"]:hover, input[type="radio"]:active {
            cursor: url("image/cursorr.png"), auto;
        }

    </style>
</head>
<body>
  <!-- <div class="button1-div">
    <form id="button1" action="test.html">
        <input type="image" src="image/back.png" alt="Button 1" height="100" width="100">
    </form>
</div> -->

<form  action="job3choice.php" method="post">
    <div class="container">
        <div class="image-container2">
            <?php if ($imageData): ?>
                <img src="<?php echo $imageData; ?>" alt="Question Image"><br>
                <?php endif; ?>
        </div>
        <div class="content">
            <div class="cherry-bomb-one-regular">
                <table>
                    <tr>
                        <td>
                            <div class="custom-radio">
                                <input type="radio" id="option_a" name="answer" value="A">
                                <label for="option_a">A</label>
                                <span><?php echo $option_a; ?></span>
                            </div>
                        </td></tr>
                        <tr>
                        <td>
                            <div class="custom-radio">
                                <input type="radio" id="option_b" name="answer" value="B">
                                <label for="option_b">B</label>
                                <span><?php echo $option_b; ?></span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="custom-radio">
                                <input type="radio" id="option_c" name="answer" value="C">
                                <label for="option_c">C</label>
                                <span><?php echo $option_c; ?></span>
                            </div>
                        </td></tr>
                        <tr>
                        <td>
                            <div class="custom-radio">
                                <input type="radio" id="option_d" name="answer" value="D">
                                <label for="option_d">D</label>
                                <span><?php echo $option_d; ?></span>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="button2-div">
            <form id="button2">
                <input type="image" src="image/next.png" alt="Button 2" width="60px">
            </form>
        </div>
    </div>
            </form>
</body>
</html>
