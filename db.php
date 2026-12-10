<<<<<<< HEAD
<?php
function connectDB()
{
$config = parse_ini_file("/local/my_web_files/jjher/db.ini");
$dbh = new PDO($config['dsn'], $config['username'], $config['password']);
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
return $dbh;
}

function authenticate($user, $passwd) {
try {
    $dbh = connectDB();
    $hashed = hash('sha256', $passwd); 
    $statement = $dbh->prepare("SELECT count(*) FROM lab8_customer ".
                                "where username = :username and password = :password");
    $statement->bindParam(":username", $user);
    $statement->bindParam(":password", $hashed);
    $result = $statement->execute();
    $row=$statement->fetch();
    $dbh=null;
    return $row[0];
    } catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
    }
}

function get_accounts($user)
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare(
            "SELECT account_no, balance
             FROM lab8_accounts
             WHERE username = :username"
        );
        $statement->bindParam(":username", $user);
        $statement->execute();
        $accounts = $statement->fetchAll();
        $dbh = null;
        return $accounts;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function transfer($from, $to, $amount, $user)
{
    $dbh = null;
    try {
        $amount = (float)$amount;
        if (!is_finite($amount) || $amount <= 0) {
            return "Invalid transfer amount";
        }
        if ($from == $to) {
            return "Cannot transfer to the same account";
        }
        $dbh = connectDB();
        $dbh->beginTransaction();
        $statement = $dbh->prepare(
            "SELECT balance FROM lab8_accounts
             WHERE account_no = :from
             AND username = :user
             FOR UPDATE"
        );
        $statement->bindParam(":from", $from);
        $statement->bindParam(":user", $user);
        $statement->execute();
        $row = $statement->fetch();
        if (!$row) {
            $dbh->rollBack();
            return "Source account does not exist";
        }
        $currentBalance = $row[0];
        if ($currentBalance < $amount) {
            $dbh->rollBack();
            return "Not enough balance in $from";
        }
        $statement = $dbh->prepare(
            "SELECT account_no FROM lab8_accounts
             WHERE account_no = :to
             AND username = :user"
        );
        $statement->bindParam(":to", $to);
        $statement->bindParam(":user", $user);
        $statement->execute();
        if (!$statement->fetch()) {
            $dbh->rollBack();
            return "Destination account does not exist";
        }
        $statement = $dbh->prepare(
            "UPDATE lab8_accounts
             SET balance = balance - :amount
             WHERE account_no = :from
             AND username = :user"
        );
        $statement->bindParam(":amount", $amount);
        $statement->bindParam(":from", $from);
        $statement->bindParam(":user", $user);
        $statement->execute();
        $rowCount = $statement->rowCount();
        if ($rowCount != 1) {
            $dbh->rollBack();
            return "Withdrawal failed";
        }
        $statement = $dbh->prepare(
            "UPDATE lab8_accounts
             SET balance = balance + :amount
             WHERE account_no = :to
             AND username = :user"
        );
        $statement->bindParam(":amount", $amount);
        $statement->bindParam(":to", $to);
        $statement->bindParam(":user", $user);
        $statement->execute();
        $rowCount = $statement->rowCount();
        if ($rowCount != 1) {
            $dbh->rollBack();
            return "Deposit failed";
        }
        $dbh->commit();
        return "Money has been transferred successfully!";
    } catch (Exception $e) {
        if ($dbh && $dbh->inTransaction()) {
            $dbh->rollBack();
        }
        return "Failed: " . $e->getMessage();
    }
}
?>
=======
<?php
function connectDB()
{
$config = parse_ini_file("/local/my_web_files/jjher/db.ini");
$dbh = new PDO($config['dsn'], $config['username'], $config['password']);
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
return $dbh;
}

function cust_authenticate($user, $passwd) {
try {
    $dbh = connectDB();
    $hashed = hash('sha256', $passwd); 
    $statement = $dbh->prepare("SELECT count(*) FROM Customer ".
                                "where username = :username and password = :password");
    $statement->bindParam(":username", $user);
    $statement->bindParam(":password", $hashed);
    $result = $statement->execute();
    $row=$statement->fetch();
    $dbh=null;
    return $row[0];
    } catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
    }
}

function emp_authenticate($user, $passwd) {
try {
    $dbh = connectDB();
    $hashed = hash('sha256', $passwd); 
    $statement = $dbh->prepare("SELECT count(*) FROM Employee ".
                                "where username = :username and password = :password");
    $statement->bindParam(":username", $user);
    $statement->bindParam(":password", $hashed);
    $result = $statement->execute();
    $row=$statement->fetch();
    $dbh=null;
    return $row[0];
    } catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
    }
}

function get_accounts($user)
{
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare(
            "SELECT account_no, balance
             FROM lab8_accounts
             WHERE username = :username"
        );
        $statement->bindParam(":username", $user);
        $statement->execute();
        $accounts = $statement->fetchAll();
        $dbh = null;
        return $accounts;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function transfer($from, $to, $amount, $user)
{
    $dbh = null;
    try {
        $amount = (float)$amount;
        if (!is_finite($amount) || $amount <= 0) {
            return "Invalid transfer amount";
        }
        if ($from == $to) {
            return "Cannot transfer to the same account";
        }
        $dbh = connectDB();
        $dbh->beginTransaction();
        $statement = $dbh->prepare(
            "SELECT balance FROM lab8_accounts
             WHERE account_no = :from
             AND username = :user
             FOR UPDATE"
        );
        $statement->bindParam(":from", $from);
        $statement->bindParam(":user", $user);
        $statement->execute();
        $row = $statement->fetch();
        if (!$row) {
            $dbh->rollBack();
            return "Source account does not exist";
        }
        $currentBalance = $row[0];
        if ($currentBalance < $amount) {
            $dbh->rollBack();
            return "Not enough balance in $from";
        }
        $statement = $dbh->prepare(
            "SELECT account_no FROM lab8_accounts
             WHERE account_no = :to
             AND username = :user"
        );
        $statement->bindParam(":to", $to);
        $statement->bindParam(":user", $user);
        $statement->execute();
        if (!$statement->fetch()) {
            $dbh->rollBack();
            return "Destination account does not exist";
        }
        $statement = $dbh->prepare(
            "UPDATE lab8_accounts
             SET balance = balance - :amount
             WHERE account_no = :from
             AND username = :user"
        );
        $statement->bindParam(":amount", $amount);
        $statement->bindParam(":from", $from);
        $statement->bindParam(":user", $user);
        $statement->execute();
        $rowCount = $statement->rowCount();
        if ($rowCount != 1) {
            $dbh->rollBack();
            return "Withdrawal failed";
        }
        $statement = $dbh->prepare(
            "UPDATE lab8_accounts
             SET balance = balance + :amount
             WHERE account_no = :to
             AND username = :user"
        );
        $statement->bindParam(":amount", $amount);
        $statement->bindParam(":to", $to);
        $statement->bindParam(":user", $user);
        $statement->execute();
        $rowCount = $statement->rowCount();
        if ($rowCount != 1) {
            $dbh->rollBack();
            return "Deposit failed";
        }
        $dbh->commit();
        return "Money has been transferred successfully!";
    } catch (Exception $e) {
        if ($dbh && $dbh->inTransaction()) {
            $dbh->rollBack();
        }
        return "Failed: " . $e->getMessage();
    }
}
?>
>>>>>>> 64cb61b886a3e0cd98ce1bbdc828b10a2657d385
