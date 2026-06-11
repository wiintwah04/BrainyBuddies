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
    $sql = "SELECT B_ID FROM Blank WHERE B_Level = 4 and B_ID between 131 and 140 ORDER BY RAND() LIMIT 10";
    $result = $conn->query($sql);
    
    while ($row = $result->fetch_assoc()) {
        $_SESSION['question_ids'][] = $row['B_ID'];
    }
}

// Get the next question ID
$current_question_id = $_SESSION['question_ids'][$_SESSION['questions_answered']];
$sql = "SELECT * FROM Blank WHERE B_ID = $current_question_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $question_id = $row['B_ID'];
    $question_text = $row['B_Question'];
    $correct_answer = $row['B_Answer']; // Store correct answer
    $imageData = $row['B_Image'];

} else {
    // No more questions, redirect to the result page
    header("Location: s4blresult.php");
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
        header("Location: s4blresult.php"); // Redirect to the result page after 5 questions
        exit();
    } else {
        header("Location: school4blankPage.php"); // Reload the page to show the next question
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
  <title>Full-Width Image with Original Height</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="Cursor.css" type="text/css">
  <style>
    body,
    html {

      background-image: url("image/bg4.jpg");
      display: flex;
      justify-content: center;

      cursor: url("image/Cursor.png"), auto;

      overflow: hidden;

      background-repeat: no-repeat;
      background-attachment: fixed;
      background-size: 100% 100%;
      background-size: cover;
      background-position: center;


    }

    img {
      width: 100%;
      height: auto;
    }

    .container {
      display: flex;

      background-image: url("image/boardbg.jpg");
      position: static;
      display: block;
      background-color: #ffeb91;
      width: 800px;
      height: 360px;
      border-radius: 30px;
      border-width: 80px;
      margin-top: 100px;
      margin-left: 20px;
      border: 10px solid #d88e17;

    }

    .image-container2 {
      position: absolute;
      width: 300px;


      /*left: 40px;*/



    }

    .image-container2 img {

      justify-content: center;
      height: 300px;
      margin-top: 15px;
      border-radius: 50%;
      margin-left: 30px;
      object-fit: cover;
      background-clip: content-box;
      border: 15px solid #DFA951;

    }

    .cherry-bomb-one-regular {
      font-family: "Cherry Bomb One", system-ui;
      font-weight: 400;
      font-style: normal;
      font-size: 50px;
      justify-content: right;
      color: rgb(255, 255, 255);
    


    }

    .button-container {

      display: flex;
      margin-top: 150px;
      justify-content: flex-end;
      padding-right: 110px;


    }

    .button2-div {
      position: absolute;
      margin-left: 400px;
     margin-top: -60px;
     cursor: url("image/Cursor.png");

      /*margin-left: 420px;
            margin-top: 150px;*/
    }




    .button1-div{
      position: absolute;
      width: 100%;
      cursor: url("image/Cursor.png");

    }

    .content {
  
      display: block;
      padding-left: 430px;
      margin-bottom: 40px;
      
     
      
    }

    .input2 {
      margin-top: -70px;
      outline: none;
      border: 0;
      border-bottom: 10px dotted white;
      background: transparent;
      font-family: "Cherry Bomb One", system-ui;
      font-style: normal;
      width: 250px;
      font-size: 50px;
      color: white;
      
    }
    .input-div{

      display: flex;
    }

    .custom-cursor {
      cursor: url('image/Cursor.png'), auto; 
    }

    html {
            cursor: url("image/Cursor.png"), auto;
        }

        input[type="image"] {            
            cursor: url("image/Cursor.png"), auto;
        }
   
  </style>
</head>

<body>

<form action="school4blankPage.php" method="post">
  <div class="container">
    <div class="image-container2">
    <?php if ($imageData): ?>
                <img src="<?php echo $imageData; ?>" alt="Question Image"><br>
            <?php endif; ?>
    </div>

    <form action="school4blankPage.php" method>
    <div class="content">
      <div class="cherry-bomb-one-regular">
      <p><?php echo $question_text; ?></p>
      </div>

      <div class="input-div">
        <input type="text" class="input2" name="answer" autocomplete="off"  autofocus>>
        <div class="button2-div">
          <form id="button2" >
            <input type="image" src="image/next.png" alt="Button 2" width="60px" class="custom-cursor">
          </form>
        </div>
      </div>
      
    </div>


    
     
    
  </div></form>
  <!-- <div class="button1-div">
    <form id="button1" action="test.html">
      <input type="image" src="image/back.png" alt="Button 1" height="100" width="100" class="custom-cursor">
    </form>
  </div> -->


</body>

</html>