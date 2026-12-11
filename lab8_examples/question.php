<?php
if (isset($_POST["action"])) {
    $action = $_POST["action"];
    $question_id = $_POST["q_id"];

    switch ($action) {
        case "remove":
            echo "You clicked REMOVE for question " . $question_id;
            break;

        case "update":
            echo "You clicked UPDATE for question " . $question_id;
            break;

        default:
            echo "The action " . $action . " has no processing code yet";
            break;
    }
}
?>

<html>
<head>
    <title>Questions</title>
</head>
<body>

<h1>Questions</h1>

<h3>Q1: The pace of this course</h3>
<form action="question.php" method="post">
    <input type="hidden" name="q_id" value="1">
    <input type="submit" name="action" value="remove">
    <input type="submit" name="action" value="update">
</form>

<h3>Q2: The feedback from homework assignment grading</h3>
<form action="question.php" method="post">
    <input type="hidden" name="q_id" value="2">
    <input type="submit" name="action" value="remove">
    <input type="submit" name="action" value="update">
</form>

<h3>Q3: Anything you like about the teaching of this course?</h3>
<form action="question.php" method="post">
    <input type="hidden" name="q_id" value="3">
    <input type="submit" name="action" value="remove">
    <input type="submit" name="action" value="update">
</form>

<br>
<a href="main.php">Back to Main Menu</a>

</body>
</html>
