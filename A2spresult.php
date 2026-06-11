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
                text:  `Well done!`,
                icon: "success",
                customClass: {
                    popup: 'swal2-round-border'},
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to the desired page after clicking "OK"
                    window.location.href = "animal2blankPage.php";
                }
            });
        }

        // Call the function when the page loads
        window.onload = fire;
    </script>
</body>
</html>
