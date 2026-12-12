
<?php

function connectDB()
{
    $config = parse_ini_file("/local/my_web_files/jjher/db.ini");

    $dbh = new PDO(
        $config['dsn'],
        $config['username'],
        $config['password']
    );

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $dbh;
}


function cust_authenticate($user, $passwd)
{
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);

        $statement = $dbh->prepare(
            "SELECT COUNT(*) FROM Customer
             WHERE username = :username
             AND password = :password"
        );

        $statement->execute([
            ":username" => $user,
            ":password" => $hashed
        ]);

        return $statement->fetchColumn();

    } catch (PDOException $e) {
        error_log($e->getMessage());
        return 0;
    }
}


function emp_authenticate($user, $passwd)
{
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);

        $statement = $dbh->prepare(
            "SELECT COUNT(*) FROM Employee
             WHERE username = :username
             AND password = :password"
        );

        $statement->execute([
            ":username" => $user,
            ":password" => $hashed
        ]);

        return $statement->fetchColumn();

    } catch (PDOException $e) {
        error_log($e->getMessage());
        return 0;
    }
}


function registerCustomer($username, $password, $firstName, $lastName, $email, $address)
{
    try {
        $dbh = connectDB();

        $check = $dbh->prepare(
            "SELECT COUNT(*) FROM Customer
             WHERE username = :username
             OR customer_email = :email"
        );

        $check->execute([
            ":username" => $username,
            ":email" => $email
        ]);

        if ($check->fetchColumn() > 0) {
            return "Username or email already exists.";
        }

        $dbh->beginTransaction();

        $idQuery = $dbh->query(
            "SELECT COALESCE(MAX(customer_id), 0) + 1
             FROM Customer
             FOR UPDATE"
        );

        $customerId = $idQuery->fetchColumn();

        if ($customerId > 999) {
            $dbh->rollBack();
            return "Customer ID limit reached.";
        }

        $hashedPassword = hash("sha256", $password);

        $insert = $dbh->prepare(
            "INSERT INTO Customer
             (customer_id, username, password, first_name,
              last_name, customer_email, address)
             VALUES
             (:id, :username, :password, :firstName,
              :lastName, :email, :address)"
        );

        $insert->execute([
            ":id" => $customerId,
            ":username" => $username,
            ":password" => $hashedPassword,
            ":firstName" => $firstName,
            ":lastName" => $lastName,
            ":email" => $email,
            ":address" => $address
        ]);

        $dbh->commit();

        return true;

    } catch (PDOException $e) {
        if (isset($dbh) && $dbh->inTransaction()) {
            $dbh->rollBack();
        }

        error_log($e->getMessage());
        return "Registration failed. Please try again.";
    }
}

?>
