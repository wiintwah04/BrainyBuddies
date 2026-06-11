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
    $sql = "SELECT SP_ID FROM Spelling WHERE SP_Level = 2 and SP_ID between 161 and 170 ORDER BY RAND() LIMIT 10";
    $result = $conn->query($sql);
    
    while ($row = $result->fetch_assoc()) {
        $_SESSION['question_ids'][] = $row['SP_ID'];
    }
}

// Get the next question ID
$current_question_id = $_SESSION['question_ids'][$_SESSION['questions_answered']];
$sql = "SELECT * FROM Spelling WHERE SP_ID = $current_question_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $question_id = $row['SP_ID'];
    $correct_answer = $row['SP_Name']; // Store correct answer
    $imageData = $row['SP_Image'];
    $audio=$row['SP_Audio'];
} else {
    // No more questions, redirect to the result page
    header("Location: J2spresult.php");
    exit();
}

// If an answer is submitted, check correctness and update the score
// If an answer is submitted, check correctness and update the score
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['next_question'])) {
    $_SESSION['questions_answered']++;

    // Check if 10 questions have been answered
    if ($_SESSION['questions_answered'] >= 10) {
        header("Location: J2spresult.php"); // Redirect to the result page after 10 questions
        exit();
    } else {
        header("Location: job2quPage.php"); // Reload the page to show the next question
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
  <style>
    body, html {
      
      background-image: url("image/qu1.jpg");
      display: flex;
      justify-content: center;
      
      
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
        background-image: url("image/boardbg.jpg");
        position: static;
        display: block;
  background-color: #ffeb91;
  width: 800px;
  height: 360px;
  border-radius: 30px; 
  border-width: 80px;
 margin-top: 152px;
 margin-left: 35px;
 border: 10px solid #d88e17 ;
 

 
 
  
 
  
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
  border: 15px solid #DFA951 ;
  
}
.cherry-bomb-one-regular {
            font-family: "Cherry Bomb One", system-ui;
            font-weight: 400;
            font-style: normal;
            font-size: 50px;
            position: absolute;
            color: rgb(255, 255, 255); 
            text-align: center;
            left: 55%;
            width: 30px;
           
        }
        
        .button-container{
    
         display: flex;
         margin-top: 190px;
         justify-content: flex-end;
         padding-right: 130px;


        }

        .button2-div{
            position: relative;
            margin: 20px;

            /*margin-left: 420px;
            margin-top: 150px;*/
           }
           .button3-div{
            position: relative;
            margin: 20px;
            /*margin-left: 420px;
            margin-top: 150px;*/
           }

          

        .button1-div{
            position: absolute;
            width: 100%;
          
        }

        html {
            cursor: url("image/Cursor.png"), auto;
        }

        input[type="image"] {            
            cursor: url("image/Cursor.png"), auto;
        }

        .button-container img {
    width: 80px; /* Set your desired width */
    height: 80px; /* Set your desired height */
    object-fit: contain; /* Ensure the images fit within the button while maintaining aspect ratio */
}
  </style>
</head>
<body>
 
    
    <div class="container">
        <div class="image-container2">
            <!-- <img src="image/apricot.jpg" alt="apricot"> -->
            <?php if ($imageData): ?>
                <img src="<?php echo $imageData; ?>" alt="Question Image"><br>
            <?php endif; ?>
        </div>
        <div class="cherry-bomb-one-regular">
        <p><?php echo $correct_answer; ?></p>
        </div>
        
    <div class="button-container">
       
        <div class="button3-div">
            
                <input type="image" src="image/au.png" alt="Button 2" height="80" width="80" onclick=playAudio()>
            
        </div>
        <form action="job2quPage.php" method="post">
        <div class="button2-div">
            <button type="submit" name="next_question" style="background:none; border:none; padding:0;">
                <img src="image/next.png" alt="Next Button"  style="width: 80; height: 80;">
            </button>
        </div>
            </form>
    </div>
       
       
    </div>
    <!-- <div class="button1-div">
        <form id="button1" action="test.html">
            <input type="image" src="image/back.png" alt="Button 1" height="100" width="100" >
        </form>
    </div> -->
   
    <audio id="audioPlayer">
    <?php if ($audio): ?>
              
        <source src="<?php echo $audio; ?>" type="audio/mpeg">
        <?php endif; ?>
        Your browser does not support the audio element.
    </audio>
<script>
    function playAudio() {
        var audio = document.getElementById('audioPlayer');
        if (audio.paused) {
            audio.play();
        } else {
            audio.pause();
        }
    }
</script>
</html>
