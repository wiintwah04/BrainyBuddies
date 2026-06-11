<?php
session_start();

// Calculate the score (this logic should already be handled before redirecting to this page)
if (!isset($_SESSION['score']) || !isset($_SESSION['user_answers'])) {
    header("Location: fruit1blankPage.php"); // Redirect to question page if not set
    exit();
}

$score = $_SESSION['score'];
$user_answers = $_SESSION['user_answers'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .swal2-round-border {
            border-radius: 30px !important;            
        }

        html {
            cursor: url("image/Cursor.png"), auto;
        }

        input[type="image"] {            
            cursor: url("image/Cursor.png"), auto;
        }

        .swal2-button{
            outline: none;
            border: none;
        }

        body{
           background-color: white;
           color: white;
        }

        .view-answer-link {
            color: #4CAF50;
            font-weight: bold;
            text-decoration: underline;
            font-size: 1.2rem;
            text-underline-offset: 3px; /* Adjust the underline offset here */
            outline: none; /* Remove the focus outline */
            border: none;  /* Ensure no border is applied */
        }

        .view-answer-link:focus {
            outline: none; /* Ensure no focus outline appears on focus */
            border: none;
        }

        .view-answer-link:hover {
            color: #388E3C;
            text-decoration: underline;
            text-underline-offset: 5px;
        }
    </style>
</head>
<body>
    

    <script>
        // Automatically fire the SweetAlert after the page loads
        function fire() {
            Swal.fire({
                title:"Your level is Completed!",
                html: `You scored <?php echo $score; ?> /10.<br><br><a href='s4chtest.php' class='view-answer-link' ">View Answer</a>`,
                icon: "success",                
                customClass: {
                    popup: 'swal2-round-border'},
                    showConfirmButton: false, // Hide the default confirm button
            footer: `
            <input class="swal2-button" onclick="option1()" type="image" src="image/re.png" alt="Button 1" height="100" width="100">
            <input class="swal2-button" onclick="option2()" type="image" src="image/menu.png" alt="Button 2" height="100" width="100">
            <input class="swal2-button" onclick="option3()" type="image" src="image/next1.png" alt="Button 3" height="100" width="100">
            `
        });
    }

    function option1() {
        fetch('s4chreset.php').then(() => {
        window.location.href='school4choice.php';
        });
    }

    function option2() {
        fetch('s4chreset.php').then(() => {
         window.location.href='catalogePage.html';
        });
    }

    function option3() {
        fetch('s4chreset.php').then(() => {
        Swal.fire({
                title:"Your Level 4 is Finished!",
                text:  `Well done!`,
                icon: "success"
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to the desired page after clicking "OK"
                    window.location.href = "schoolmapPage.html";
                }
            });
        });
    }

        // Call the function when the page loads
        window.onload = fire;
    </script>
</body>
</html>
