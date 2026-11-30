
<?php

session_start();

$con = mysqli_connect("localhost", "root", "", "Resive");

if (!$con) {
    die("Database Connection Failed");
}

$message = "";
$messageType = "";

// ADD STUDENT

if (isset($_POST["add_student"])) {

    $Name = trim($_POST["name"]);
    $FatherName = trim($_POST["father_name"]);
    $ID = (int)$_POST["roll_number"];
    $Course = trim($_POST["course"]);
    $Gender = trim($_POST["gender"]);
    $Phone = trim($_POST["phone"]);
    $Email = trim($_POST["email"]);
    $Pincode = trim($_POST["pincode"]);
    $State = trim($_POST["state"]);
    $District = trim($_POST["district"]);
    $Village = trim($_POST["village"]);
    $City = trim($_POST["city"]);
    $Country = trim($_POST["country"]);

    // CHECK DUPLICATE ROLL NUMBER

    $check = mysqli_prepare($con, "SELECT roll_number FROM Resive_table WHERE roll_number = ?");
    mysqli_stmt_bind_param($check, "i", $ID);
    mysqli_stmt_execute($check);

    $checkResult = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($checkResult) > 0) {

        $_SESSION["message"] = "Student ID Already Exists!";
        $_SESSION["messageType"] = "error";

        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;

    } else {

        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {

            $Folder = "images/";

            if (!is_dir($Folder)) {
                mkdir($Folder, 0777, true);
            }

            $Extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

            $Allowed = ["jpg", "jpeg", "png", "gif", "webp"];

            if (in_array($Extension, $Allowed)) {

                $FileName = uniqid("student_") . "." . $Extension;
                $Image = $Folder . $FileName;

                if (move_uploaded_file($_FILES["image"]["tmp_name"], $Image)) {

                    $sql = "INSERT INTO Resive_table
                    (roll_number, name, father_name, course, gender, phone, email, pincode, state, district, village, city, country, image)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                    $stmt = mysqli_prepare($con, $sql);

                    mysqli_stmt_bind_param(
                        $stmt,
                        "isssssssssssss",
                        $ID,
                        $Name,
                        $FatherName,
                        $Course,
                        $Gender,
                        $Phone,
                        $Email,
                        $Pincode,
                        $State,
                        $District,
                        $Village,
                        $City,
                        $Country,
                        $Image
                    );

                    if (mysqli_stmt_execute($stmt)) {

                        $_SESSION["message"] = "Student Uploaded Successfully!";
                        $_SESSION["messageType"] = "success";

                        header("Location: " . $_SERVER["PHP_SELF"]);
                        exit;

                    } else {

                        if (file_exists($Image)) {
                            unlink($Image);
                        }

                        $_SESSION["message"] = "Student Upload Failed!";
                        $_SESSION["messageType"] = "error";

                        header("Location: " . $_SERVER["PHP_SELF"]);
                        exit;
                    }

                } else {

                    $_SESSION["message"] = "Image Upload Failed!";
                    $_SESSION["messageType"] = "error";

                    header("Location: " . $_SERVER["PHP_SELF"]);
                    exit;
                }

            } else {

                $_SESSION["message"] = "Please Select JPG, PNG, GIF or WEBP Image!";
                $_SESSION["messageType"] = "error";

                header("Location: " . $_SERVER["PHP_SELF"]);
                exit;
            }

        } else {

            $_SESSION["message"] = "Please Select Image From Your Computer!";
            $_SESSION["messageType"] = "error";

            header("Location: " . $_SERVER["PHP_SELF"]);
            exit;
        }
    }

    mysqli_stmt_close($check);
}


// SHOW MESSAGE ONLY ONCE

if (isset($_SESSION["message"])) {

    $message = $_SESSION["message"];
    $messageType = $_SESSION["messageType"];

    unset($_SESSION["message"]);
    unset($_SESSION["messageType"]);
}


// TOTAL STUDENTS

$countQuery = mysqli_query($con, "SELECT COUNT(*) AS total FROM Resive_table");
$countData = mysqli_fetch_assoc($countQuery);

$totalStudents = $countData["total"];


// LAST STUDENT ROLL NUMBER

$lastQuery = mysqli_query($con, "SELECT roll_number FROM Resive_table ORDER BY roll_number DESC LIMIT 1");
$lastData = mysqli_fetch_assoc($lastQuery);

$lastStudentID = $lastData ? $lastData["roll_number"] : "N/A";


// SEARCH STUDENT

$result = null;

if (isset($_POST["search"])) {

    $Search = trim($_POST["search_data"]);

    if ($Search != "") {

        $sql = "SELECT * FROM Resive_table
                WHERE name LIKE ? OR roll_number = ?";

        $stmt = mysqli_prepare($con, $sql);

        $Like = "%" . $Search . "%";
        $SearchID = is_numeric($Search) ? (int)$Search : 0;

        mysqli_stmt_bind_param($stmt, "si", $Like, $SearchID);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Search Pro</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f4f8;
    color: #26364a;
    min-height: 100vh;
}

/* HEADER */

header {
    background: linear-gradient(120deg, #142b4a, #203e60);
    color: white;
    padding: 20px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.12);
}

.logo {
    font-size: 23px;
    font-weight: bold;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.stat-box {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 15px;
    background: rgba(255,255,255,0.10);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 9px;
}

.stat-icon {
    width: 38px;
    height: 38px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: rgba(255,255,255,0.14);
    border-radius: 8px;
    font-size: 19px;
}

.stat-info span {
    display: block;
    font-size: 11px;
    color: #d2deeb;
    margin-bottom: 4px;
}

.stat-info strong {
    font-size: 19px;
    color: white;
}

.add-button {
    background: white;
    color: #142b4a;
    border: none;
    padding: 13px 17px;
    border-radius: 7px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.add-button:hover {
    background: #e5edf6;
}

/* MAIN */

.container {
    max-width: 1050px;
    margin: 40px auto;
    padding: 20px;
}

.heading {
    text-align: center;
    margin-bottom: 30px;
}

.heading h1 {
    color: #142b4a;
    font-size: 30px;
    margin-bottom: 10px;
}

.heading p {
    color: #78879a;
    font-size: 14px;
}

/* MESSAGE */

.message {
    padding: 14px 18px;
    margin-bottom: 20px;
    border-radius: 7px;
    font-weight: bold;
    transition: 0.4s;
}

.message.success {
    background: #e6f7ed;
    color: #167344;
    border-left: 4px solid #25a567;
}

.message.error {
    background: #fff0f0;
    color: #b42318;
    border-left: 4px solid #dc4545;
}

.message.hide {
    opacity: 0;
    transform: translateY(-10px);
}

/* ADD STUDENT FORM */

.add-box {
    display: none;
    background: white;
    padding: 27px;
    border-radius: 11px;
    margin-bottom: 25px;
    border: 1px solid #e5eaf0;
    box-shadow: 0 7px 25px rgba(20,43,74,0.07);
}

.add-box h2 {
    color: #142b4a;
    margin-bottom: 22px;
}

.section-title {
    color: #142b4a;
    font-size: 16px;
    margin: 25px 0 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5eaf0;
}

/* FORM FIELDS */

.add-box input[type="text"],
.add-box input[type="number"],
.add-box input[type="tel"],
.add-box input[type="email"],
.add-box select {
    width: 100%;
    padding: 14px 16px;
    margin-bottom: 15px;
    border: 1px solid #dce3ec;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
    background: #f9fbfd;
    color: #26364a;
    font-family: Arial, sans-serif;
    transition: 0.3s;
}

.add-box input:focus,
.add-box select:focus {
    background: white;
    border-color: #315e8a;
    box-shadow: 0 0 0 3px rgba(49,94,138,0.10);
}

.add-box input::placeholder {
    color: #8996a5;
}

/* IMAGE UPLOAD */

.file-box {
    margin-bottom: 20px;
}

.file-box label {
    display: block;
    margin-bottom: 10px;
    font-weight: bold;
    color: #26364a;
}

.file-box input {
    width: 100%;
    padding: 13px;
    border: 1px dashed #9aadc1;
    background: #f8fafc;
    border-radius: 7px;
    cursor: pointer;
}

.preview {
    display: none;
    width: 130px;
    height: 130px;
    object-fit: cover;
    margin-top: 15px;
    border-radius: 8px;
    border: 1px solid #dce3ec;
}

.upload-button {
    background: #142b4a;
    color: white;
    padding: 14px 23px;
    border: none;
    border-radius: 7px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.upload-button:hover {
    background: #254e76;
}

/* SEARCH */

.search-box {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    background: white;
    border-radius: 12px;
    margin-bottom: 25px;
    border: 1px solid #e0e7ef;
    box-shadow: 0 5px 20px rgba(20,43,74,0.06);
    transition: 0.3s ease;
}

.search-box:focus-within {
    border-color: #315e8a;
    box-shadow: 0 0 0 4px rgba(49,94,138,0.10);
}

.search-box input {
    flex: 1;
    min-width: 0;
    padding: 16px 20px;
    border: 2px solid transparent;
    outline: none;
    border-radius: 9px;
    font-size: 16px;
    font-family: Arial, sans-serif;
    background: #f1f4f8;
    color: #26364a;
}

.search-box button {
    padding: 14px 27px;
    background: #142b4a;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.search-box button:hover {
    background: #315e8a;
}

/* STUDENT CARD */

.student-card {
    display: flex;
    gap: 25px;
    align-items: flex-start;
    background: white;
    padding: 25px;
    margin-bottom: 22px;
    border-radius: 13px;
    border: 1px solid #e1e7ef;
    box-shadow: 0 5px 20px rgba(20,43,74,0.06);
    transition: 0.3s ease;
}

.student-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(20,43,74,0.12);
}

/* STUDENT PHOTO */

.photo-box {
    width: 190px;
    height: 210px;
    flex-shrink: 0;
    overflow: hidden;
    border-radius: 12px;
    background: #e9eef5;
    border: 3px solid #ffffff;
    box-shadow: 0 4px 15px rgba(20,43,74,0.18);
}

.student-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: 0.4s ease;
}

.photo-box:hover .student-photo {
    transform: scale(1.07);
}

/* STUDENT INFORMATION */

.student-info {
    flex: 1;
    min-width: 0;
}

.student-info h2 {
    color: #142b4a;
    font-size: 25px;
    margin: 3px 0 20px;
    padding-bottom: 13px;
    border-bottom: 2px solid #edf1f6;
}

.student-info p {
    color: #5c6b7d;
    margin-bottom: 13px;
    font-size: 14px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.student-info p strong {
    color: #26364a;
}

/* MORE DETAILS */

.more {
    display: none;
    margin-top: 17px;
    padding: 18px;
    background: #f7f9fc;
    border: 1px solid #e5eaf0;
    border-radius: 9px;
}

.show-btn {
    background: #edf3f9;
    color: #142b4a;
    padding: 11px 20px;
    border: 1px solid #dce6f0;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 8px;
    transition: 0.3s;
}

.show-btn:hover {
    background: #dce8f4;
}

.no-result {
    text-align: center;
    background: white;
    padding: 30px;
    border-radius: 9px;
    color: #78879a;
}

/* RESPONSIVE */

@media(max-width: 700px) {

    header {
        padding: 17px;
        flex-direction: column;
        align-items: flex-start;
    }

    .logo {
        font-size: 20px;
    }

    .header-right {
        width: 100%;
        justify-content: space-between;
    }

    .stat-box {
        padding: 8px;
        gap: 7px;
    }

    .stat-info strong {
        font-size: 16px;
    }

    .container {
        margin: 20px auto;
        padding: 15px;
    }

    .heading h1 {
        font-size: 24px;
    }

    .add-box {
        padding: 18px;
    }

    .search-box {
        flex-direction: column;
        align-items: stretch;
        padding: 9px;
        gap: 10px;
    }

    .search-box input {
        width: 100%;
        padding: 15px;
        font-size: 15px;
    }

    .search-box button {
        width: 100%;
        padding: 14px;
    }

    .student-card {
        flex-direction: column;
        align-items: center;
        padding: 20px;
    }

    .photo-box {
        width: 190px;
        height: 210px;
    }

    .student-info {
        width: 100%;
    }

    .student-info h2 {
        text-align: center;
        font-size: 22px;
    }

}

</style>

</head>

<body>

<header>

    <div class="logo">
        STUDENT SEARCH PRO
    </div>

    <div class="header-right">

        <div class="stat-box">
            <div class="stat-icon">👨‍🎓</div>

            <div class="stat-info">
                <span>Total Students</span>
                <strong><?php echo $totalStudents; ?></strong>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-icon">🆔</div>

            <div class="stat-info">
                <span>Last Student ID</span>
                <strong><?php echo htmlspecialchars((string)$lastStudentID); ?></strong>
            </div>
        </div>

        <button class="add-button" onclick="toggleAdd()">
            + ADD STUDENT
        </button>

    </div>

</header>

<div class="container">

    <div class="heading">
        <h1>Student Information Portal</h1>
        <p>Search Student By Name or ID</p>
    </div>

    <!-- MESSAGE -->

    <?php if ($message != "") { ?>

        <div class="message <?php echo htmlspecialchars($messageType); ?>" id="message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <!-- ADD STUDENT FORM -->

    <div class="add-box" id="addBox">

        <h2>Add New Student</h2>

        <form method="POST" enctype="multipart/form-data">

            <h3 class="section-title">Student Details</h3>

            <input type="text"
                   name="name"
                   placeholder="Student Name"
                   required>

            <input type="number"
                   name="roll_number"
                   placeholder="Student ID / Roll Number"
                   required>

            <input type="text"
                   name="course"
                   placeholder="Course Name "
                   required>

            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>

            <input type="tel"
                   name="phone"
                   placeholder="Mobile Number"
                   maxlength="20"
                   required>

            <input type="email"
                   name="email"
                   placeholder="Email Address"
                   maxlength="150"
                   required>

            <input type="text"
                   name="father_name"
                   placeholder="Father Name"
                   required>

            <h3 class="section-title">Address Details</h3>

            <input type="text" name="pincode" placeholder="Pin Code" required>

            <input type="text" name="state" placeholder="State" required>

            <input type="text" name="district" placeholder="District" required>

            <input type="text" name="village" placeholder="Village" required>

            <input type="text" name="city" placeholder="City" required>

            <input type="text" name="country" placeholder="Country" required>

            <h3 class="section-title">Student Photo</h3>

            <div class="file-box">

                <label>Select Student Image</label>

                <input type="file"
                       name="image"
                       id="image"
                       accept="image/*"
                       onchange="previewImage(event)"
                       required>

                <img id="preview" class="preview" alt="Image Preview">

            </div>

            <button type="submit" name="add_student" class="upload-button">
                UPLOAD STUDENT
            </button>

        </form>

    </div>

    <!-- SEARCH -->

    <form method="POST" class="search-box">

        <input type="text"
               name="search_data"
               placeholder="Search by Student Name or ID..."
               required>

        <button type="submit" name="search">
            SEARCH
        </button>

    </form>

    <!-- STUDENT RESULT -->

    <?php

    if (isset($_POST["search"])) {

        if ($result && mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

    ?>

        <div class="student-card">

            <!-- STUDENT PHOTO -->

            <div class="photo-box">

                <img
                    src="<?php echo htmlspecialchars($row['image']); ?>"
                    alt="Student Photo"
                    class="student-photo"
                >

            </div>

            <div class="student-info">

                <h2>
                    <?php echo htmlspecialchars($row['name']); ?>
                </h2>

                <p>
                    <strong>Roll Number:</strong>
                    <?php echo htmlspecialchars((string)$row['roll_number']); ?>
                </p>

                <p>
                    <strong>Course:</strong>
                    <?php echo htmlspecialchars($row['course'] ?? ''); ?>
                </p>

                <p>
                    <strong>Gender:</strong>
                    <?php echo htmlspecialchars($row['gender'] ?? ''); ?>
                </p>

                <p>
                    <strong>Mobile Number:</strong>
                    <?php echo htmlspecialchars($row['phone'] ?? ''); ?>
                </p>

                <p>
                    <strong>Email Address:</strong>
                    <?php echo htmlspecialchars($row['email'] ?? ''); ?>
                </p>

                <!-- FATHER NAME AFTER EMAIL -->

                <p>
                    <strong>Father Name:</strong>
                    <?php echo htmlspecialchars($row['father_name'] ?? ''); ?>
                </p>

                <!-- MORE DETAILS -->

                <div class="more">

                    <p>
                        <strong>Pin Code:</strong>
                        <?php echo htmlspecialchars($row['pincode'] ?? ''); ?>
                    </p>

                    <p>
                        <strong>State:</strong>
                        <?php echo htmlspecialchars($row['state'] ?? ''); ?>
                    </p>

                    <p>
                        <strong>District:</strong>
                        <?php echo htmlspecialchars($row['district'] ?? ''); ?>
                    </p>

                    <p>
                        <strong>Village:</strong>
                        <?php echo htmlspecialchars($row['village'] ?? ''); ?>
                    </p>

                    <p>
                        <strong>City:</strong>
                        <?php echo htmlspecialchars($row['city'] ?? ''); ?>
                    </p>

                    <p>
                        <strong>Country:</strong>
                        <?php echo htmlspecialchars($row['country'] ?? ''); ?>
                    </p>

                </div>

                <button type="button" class="show-btn" onclick="showMore(this)">
                    Show More
                </button>

            </div>

        </div>

    <?php

            }

        } else {

            echo '<div class="no-result">No Student Found!</div>';

        }

    }

    ?>

</div>

<script>

// ADD FORM

function toggleAdd() {

    let box = document.getElementById("addBox");

    if (box.style.display === "block") {
        box.style.display = "none";
    } else {
        box.style.display = "block";
    }

}


// SHOW MORE

function showMore(button) {

    let more = button.previousElementSibling;

    if (more.style.display === "block") {

        more.style.display = "none";
        button.innerText = "Show More";

    } else {

        more.style.display = "block";
        button.innerText = "Show Less";

    }

}


// IMAGE PREVIEW

function previewImage(event) {

    let preview = document.getElementById("preview");

    let file = event.target.files[0];

    if (file) {

        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";

    } else {

        preview.style.display = "none";

    }

}


// MESSAGE AUTO HIDE

window.addEventListener("load", function() {

    let message = document.getElementById("message");

    if (message) {

        setTimeout(function() {

            message.classList.add("hide");

            setTimeout(function() {
                message.remove();
            }, 400);

        }, 2000);

    }

});

</script>

</body>
</html>
