<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
?>

<html>
<head>
    <title>Mini Bank</title>
</head>
<body>

<h1>Welcome to our Mini Bank!</h1>

<p>We can help you transfer money or display your accounts.</p>

<h3>What would you like to do? Click one of the buttons.</h3>

<form action="bankoperation.php" method="post">
    <input type="submit" name="transfer" value="Transfer">
    &nbsp;&nbsp;
    <input type="submit" name="accounts" value="Accounts">
</form>

<br>

<h3>Other Links</h3>
<a href="question.php">Questions</a>
<br>
<a href="quiz.php">Quiz</a>

<br><br>

<form action="login.php" method="post">
    <input type="submit" name="logout" value="Log out">
</form>

</body>
</html>