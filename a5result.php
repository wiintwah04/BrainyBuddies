<?php
session_start();

// Calculate the score (this logic should already be handled before redirecting to this page)
$score = $_SESSION['score'];

// Clear the session data after displaying the results
session_destroy();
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
    </style>
</head>
<body>
    

    <script>
        // Automatically fire the SweetAlert after the page loads
        function fire() {
            Swal.fire({
                title:"Your level is Completed!",
                text:  `You scored <?php echo $score; ?> /10.`,
                icon: `<div style="font-size: 3rem; color: #4CAF50;">&#x2714;</div>`,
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
        window.location.href='fruit1choice.php';
    }

    function option2() {
         window.location.href='catalogePage.html';
    }

    function option3() {
         window.location.href='fruit1select.html';
    }

        // Call the function when the page loads
        window.onload = fire;
    </script>
</body>
</html>
