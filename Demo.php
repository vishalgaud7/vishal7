
<?php

session_start();

$con = mysqli_connect("localhost", "root", "", "DEMO");

if (!$con) {
    die("Connection Failed");
}


// REGISTER

if (isset($_POST["register"])) {

    $Name = $_POST["name"];
    $Email = $_POST["email"];
    $Password = $_POST["password"];

    $check = "SELECT email FROM DEMO_DATA WHERE email = ?";

    $check_stmt = mysqli_prepare($con, $check);

    mysqli_stmt_bind_param($check_stmt, "s", $Email);

    mysqli_stmt_execute($check_stmt);

    $result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($result) > 0) {

        echo "<script>
            alert('Email Already Registered');
            window.history.back();
        </script>";
        exit();

    } else {

        $Hash = password_hash($Password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO DEMO_DATA (name, email, password) VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($con, $sql);

        mysqli_stmt_bind_param($stmt, "sss", $Name, $Email, $Hash);

        if (mysqli_stmt_execute($stmt)) {

            header("Location: DataSQL.php");
            exit();

        } else {

            echo "Register Failed";
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_stmt_close($check_stmt);
}


// LOGIN

if (isset($_POST["login"])) {

    $Email = $_POST["email"];
    $Password = $_POST["password"];

    $sql = "SELECT * FROM DEMO_DATA WHERE email = ?";

    $stmt = mysqli_prepare($con, $sql);

    mysqli_stmt_bind_param($stmt, "s", $Email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($Password, $row["password"])) {

            $_SESSION["email"] = $row["email"];
            $_SESSION["name"] = $row["name"];

            header("Location: DataSQL.php");
            exit();

        } else {

            echo "Wrong Password";
        }

    } else {

        echo "Email Not Found";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($con);

?>
