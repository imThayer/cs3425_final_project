<?php
if (isset($_POST["submit"])) {
    echo "<h1>Your Feedback</h1>";
    echo "<p>Q1: " . htmlspecialchars($_POST["Q1"]) . "</p>";
    echo "<p>Q2: " . htmlspecialchars($_POST["Q2"]) . "</p>";
    echo "<p>Q3: " . htmlspecialchars($_POST["Q3"]) . "</p>";
    echo "<br><a href='quiz.php'>Go Back</a>";
    exit;
}
?>

<html>
<head>
    <title>Quiz</title>
</head>
<body>

<h1>Quiz</h1>

<form action="quiz.php" method="post">

<h3>Q1: The pace of this course</h3>
<input type="radio" name="Q1" value="A" required> A. Too slow<br>
<input type="radio" name="Q1" value="B"> B. A little slow<br>
<input type="radio" name="Q1" value="C"> C. Just right<br>
<input type="radio" name="Q1" value="D"> D. Too fast<br>

<h3>Q2: The feedback from homework assignment grading</h3>
<input type="radio" name="Q2" value="A" required> A. Too few<br>
<input type="radio" name="Q2" value="B"> B. Sufficient<br>
<input type="radio" name="Q2" value="C"> C. I don't know<br>

<h3>Q3: Anything you like about the teaching of this course?</h3>
<textarea name="Q3" rows="5" cols="40" placeholder="Write your feedback here..." required></textarea>

<br><br>
<input type="submit" name="submit" value="Submit Feedback">

</form>

</body>
</html>