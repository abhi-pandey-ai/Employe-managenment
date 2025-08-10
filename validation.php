
<?php
session_start();
include_once('conn.php');

// define a variable and set value are empty  
$nameerr = $gendererr = $emailerr = $departmenterr = $addresserr = "";
$name = $gender = $email = $department = $address = "";

if(isset($_POST['save'])){

    if(empty($_POST["name"])){
        $nameErr = "plese enter a valid name";
        $_SESSION["nameErr"] = $nameErr;
    }
    else
    {
        $name = $_POST["name"];
        if(!preg_match("/^[a-zA-Z-' ]*$/",$name)){
            $nameErr ="only letter and white spaceallowed";
            $_SESSION["nameError"] = $nameErr;

        }
    }

    if(empty($_POST["gender"])){
        $genderErr = "gender is required";
        $_SESSION["genderErr"] = $genderErr;

    } 
    else
    {
        $gender = $_POST["gender"];
    }

    if (empty($_POST["email"]))
    {
        $emailErr = "Please enter your email address";
        $_SESSION["emailErr"] = $emailErr;   
    }
    else
    {
        $email = ($_POST["email"]);
        if(!filter_var($email,FILTER_VALIDATE_EMAIL))
        {
            $emailErr = "enter valid email format";
            $_SESSION["emailErr"] = $emailErr;   
        }
    }

    if(empty($_POST["department"])){
        $departMent = "select your departenment";
        $_SESSION["departmentErr"] = $departMent; 
    } 
    else
    {
        $department = $_POST["department"];
    }

    if(empty($_POST["address"]))
    {
        $addressErr = "please field your valid address";
        $_SESSION["addressErr"] = $addressErr; 

    }
    else
    {
        $address = ($_POST["address"]);
        if(!preg_match("/^[a-zA-Z0-9-' ]*$/",$address))
        {
            $addresserr = "enter a valid address letter or number";
            $_SESSION["addressErr"] = $addressErr; 
        }
    }

    if(!empty($name) && !empty($gender) && !empty($email) && !empty($department) && !empty($address) )  {

        $query = "INSERT INTO form(Emp_name,Emp_gender,Emp_email,Department,Address) VALUES ('$name','$gender','$email','$department','$address')";
        $data = mysqli_query($conn,$query);
    
        if($data)
        {
            $_SESSION['success'] = 'Data inserted successful!';
            header("location: form.php");
        }
        else
        {
            $_SESSION['errMessage'] = 'Unable to insert data';
    
            echo "mysqli_error($conn)";
        } 
    } else {
        header("location: form.php");
    }

}
     
?>
