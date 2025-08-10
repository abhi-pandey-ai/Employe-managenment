
include_once('conn.php');

// Error & input variables
$nameerr = $gendererr = $emailerr = $departmenterr = $addresserr = "";
$name = $gender = $email = $department = $address = "";

// Form submission check
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save'])) {

    // Name validation
    if (empty($_POST["name"])) {
        $nameerr = "Please enter a valid name";
    } else {
        $name = trim($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameerr = "Only letters and white space allowed";
        }
    }

    // Gender validation
    if (empty($_POST["gender"])) {
        $gendererr = "Gender is required";
    } else {
        $gender = $_POST["gender"];
    }

    // Email validation
    if (empty($_POST["email"])) {
        $emailerr = "Enter your email";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailerr = "Enter valid email format";
        }
    }

    // Department validation
    if (empty($_POST["department"])) {
        $departmenterr = "Select your department";
    } else {
        $department = $_POST["department"];
    }

    // Address validation
    if (empty($_POST["address"])) {
        $addresserr = "Please enter your address";
    } else {
        $address = trim($_POST["address"]);
        if (!preg_match("/^[a-zA-Z0-9-' ]*$/", $address)) {
            $addresserr = "Enter a valid address (letters or numbers)";
        }
    }

    if ($nameerr == "" && $gendererr == "" && $emailerr == "" && $departmenterr == "" && $addresserr == "") {
        $query = "INSERT INTO form (Emp_name, Emp_gender, Emp_email, Department, Address) 
                  VALUES ('$name', '$gender', '$email', '$department', '$address')";

        if (mysqli_query($conn, $query)) {
            echo "<p style='color:green;'>Data inserted successfully</p>";
            $name = $gender = $email = $department = $address = "";
        } else {
            echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>