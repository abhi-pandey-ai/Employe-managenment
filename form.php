<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <div class="center">
            <form action="validation.php" method="POST">
                <span>
                    <?php

                     if (isset($_SESSION['success'])){
                            echo '<span class="error">'.$_SESSION['success'] .'</span>';
                        }
                    ?>
                </span>
                <h1>Employee Data Entry Automation Software</h1>
                <div class="form">
                <input type="text" class = "textfield" placeholder="Search ID" name="id" >
                <input type="text" class = "textfield" placeholder="Employee Name" name="name">
                <span class="error">
                    <?php
                        if (isset($_SESSION['nameErr'])) {
                            echo '<span class="error">'.$_SESSION['nameErr'] .'</span>';
                        }
                    ?>
                    </span>

                <select class= "textfield" name="gender" placeholder="Select Gender">
                    <option value=""></option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
                <br><span class="error">
                    <?php
                     if (isset($_SESSION['genderErr'])) {
                        echo '<span class="error">'.$_SESSION['genderErr'] .'</span>';
                    }
                     ?>
                </span>

                <input type="text" class = "textfield" placeholder="Email Address" name="email">
                <span class="error">
                <?php 
                    if (isset($_SESSION['emailErr'])) {
                            echo '<span class="error">'.$_SESSION['emailErr'] .'</span>';
                        } 
                ?>
                </span>

                <select class="textfield" name="department" value="">
                    <option value=""></option>
                    <option value="IT">IT</option>
                    <option value="HR">HR</option>
                    <option value="account">account</option>
                    <option value="sales">Sales</option>
                    <option value="Marketing">Marketing</option>  
                    <option value="Business Developenment">Business Developenment</option>
                </select>
                
                    <?php 
                    if (isset($_SESSION['departmentErr'])) {
                            echo '<span class="error">'.$_SESSION['departmentErr'].'</span>';
                        }
                    ?>
                
                <textarea placeholder="Adderss" name="address"></textarea>
                <br><span class="error">
                    <?php 
                        if (isset($_SESSION['addressErr'])) {
                            echo '<span class="error">'.$_SESSION['addressErr'].'</span>';
                        }
                    ?></span> 
                <!-- <input type="submit" class="btn" value="Search" name=""> -->
                <input type="submit" value="Save" name="save" class="btn" style="background-color:green;">
                <input type="submit" value="Modify" name="" class="btn" style="background-color:yellow;">
                <!-- <input type="submit" value="Delete" name="" class="btn" style="background-color: red;"> -->
                <!-- <input type="submit" value="clear" name="" class="btn" style="background-color:blue;"> -->

            </form>
        </div>

    </div>
</body>
</html>

<?php
    session_unset();
    session_destroy();
?>