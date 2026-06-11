<?php
session_start();
session_destroy();
// Reset specific session data for the quiz
// $_SESSION['question_ids'] = [];
$_SESSION['score'] = 0;
$_SESSION['questions_answered'] = 0;
$_SESSION['user_answers'] = [];

// Redirect back to the first question page

?>
