
<?php

function connectDB()
{
    $config = parse_ini_file("/local/my_web_files/jjher/db.ini");

    if ($config === false) {
        throw new Exception("Could not read database configuration.");
    }

    $dbh = new PDO(
        $config["dsn"],
        $config["username"],
        $config["password"]
    );

    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $dbh;
}


function cust_authenticate($user, $passwd)
{
    try {
        $dbh = connectDB();

        $hashed = hash("sha256", $passwd);

        $statement = $dbh->prepare(
            "SELECT customer_id, username
             FROM Customer
             WHERE username = :username
             AND password = :password"
        );

        $statement->execute([
            ":username" => $user,
            ":password" => $hashed
        ]);

        return $statement->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log($e->getMessage());
        return false;
    }
}


function emp_authenticate($user, $passwd)
{
    try {
        $dbh = connectDB();

        $hashed = hash("sha256", $passwd);

        $statement = $dbh->prepare(
            "SELECT employee_id, username, must_change_password
             FROM Employee
             WHERE username = :username
             AND password = :password"
        );

        $statement->execute([
            ":username" => $user,
            ":password" => $hashed
        ]);

        return $statement->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log($e->getMessage());
        return false;
    }
}

function registerCustomer($username, $password, $firstName, $lastName, $email, $address)
{
    try {
        $dbh = connectDB();

        // Check for an existing username or email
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

        // Generate the next customer ID
        $dbh->beginTransaction();

        $idQuery = $dbh->query(
            "SELECT COALESCE(MAX(customer_id), 0) + 1
             FROM Customer"
        );

        $customerId = $idQuery->fetchColumn();

        if ($customerId > 999) {
            $dbh->rollBack();
            return "Customer ID limit reached.";
        }

        // Hash the password
        $hashedPassword = hash("sha256", $password);

        // Insert the new customer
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
