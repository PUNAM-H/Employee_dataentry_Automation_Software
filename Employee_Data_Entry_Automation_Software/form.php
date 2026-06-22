<?php
include("connection.php"); 
?>
<!-- search data -->
<?php 
// search button
   if(isset($_POST['searchdata']))
   {
    // search row name=''
    $search = $_POST['search'];
    // 
    $query = "SELECT * FROM employee_data_entry WHERE id = '$search'";
    $data = mysqli_query($conn,$query);

    $result = mysqli_fetch_assoc($data);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Managment System</title>
    <!-- CSS LINK -->
    <link rel="stylesheet" href="style.css">
    <!--  -->
</head>
<body>
    <div class="container">
        <h1>Employee Data Entry Automation Software</h1>
        <form action="" method="POST">
        <div class="form">

        <!-- ID -->
        <input type="text" class="textfield" placeholder="Search ID" name="search"
        value="<?php if(isset($_POST['searchdata'])){echo $result['id'];}?>">

        <!-- emp name -->
        <input type="text" class="textfield" placeholder="employee Name" name="name"
        value="<?php if(isset($_POST['searchdata'])){ echo $result['emp_name'];}?>"
        >

        <!-- gender -->
            <select style="width:100%" name="gender" class="textfield">
                <option value="not selected">Select gender</option>

                 <!-- male -->
                <option value="male"
                <?php 
               if (isset($result) && $result['department'] == 'male') 
                    {
                       echo "selected";
                    }
                ?>
                >male</option>

                <!-- female -->
                <option value="female" <?php 
               if (isset($result) && $result['department'] == 'female') 
                    {
                       echo "selected";
                    }
                ?>
                >female</option>

                <option value="Other"<?php 
                if (isset($result) && $result['department'] == 'Other') 
                    {
                       echo "selected";
                    }
                ?>
                >Other</option>      
            </select>
            <!-- email -->
            <input type="text" class="textfield" placeholder="Email address" name="email" 
            value="<?php if(isset($_POST['searchdata']))
            { echo $result['email']; }
            ?>">
            <!-- Department -->
            <select class="textfield" name="department">
                <option>Select Department</option>
                <!-- IT -->
                <option value="IT"<?php 
                if (isset($result) && $result['department'] == 'IT') 
                    {
                       echo "selected";
                    }
                ?>
                >IT</option>
                 <!--SALES -->
                <option value="sales"<?php 
              if (isset($result) && $result['department'] == 'sales') 
                    {
                       echo "selected";
                    }
                ?>
                >sales</option>
                <!-- MARKETING -->
                <option value="Marketing" <?php 
                if (isset($result) && $result['department'] == 'Marketing') 
                    {
                       echo "selected";
                    }
                ?>
                >Marketing</option>
                <!-- HR -->
                <option value="HR"<?php 
                if (isset($result) && $result['department'] == 'HR') 
                    {
                       echo "selected";
                    }
                ?>
                >HR</option>
                <!-- ACCOUNT -->
                <option value="Account"<?php 
                 if (isset($result) && $result['department'] == 'Account') 
                    {
                       echo "selected";
                    }
                ?>
                >Account</option>
               <!-- BUISNESS DEVELOPMENT -->
                <option value="Buisness Development"<?php 
                 if (isset($result) && $result['department'] == 'Business Development')  
                    {
                       echo "selected";
                    }
                ?>
                >Business Development</option>
            </select>
            <!--address--><textarea placeholder="Address" name="address"><?php if (isset($result) && isset($_POST['searchdata'])){ echo $result['address'];}?></textarea>
            <!-- Buttons -->
            <input class="btn" type="submit" value="Search" name="searchdata"> 
            <input class="btn" type="submit" value="Save"   name="save"   style="background-color:green;">
            <input class="btn" type="submit" value="Modify" name="modify" style="background-color:orange;" >
            <input class="btn" type="submit" value="Delete" name="delete" style="background-color:red;" onclick="return check_delete()">
            <input class="btn" type="submit" value="Clear"  name="clear"  style="background-color:blue;">


        </div>
        </form>

    </div>
    
</body>
</html>
<!-- save data -->
<?php
if(isset($_POST['save']))
{
  $emp_name   = $_POST['name'];
  $gender     = $_POST['gender'];
  $email      = $_POST['email'];
  $department = $_POST['department'];
  $address    = $_POST['address'];
$query = "INSERT INTO employee_data_entry(emp_name,gender,email,department,address) VALUES ('$emp_name', '$gender', '$email', '$department', '$address')";

$result = mysqli_query($conn, $query);
if($result)
  {
    echo "<script> alert('Data saved into Database')</script>";
  }
else
  {
    echo "<script> alert('Failed to data save')</script>";
  }
}
?>
<!-- Javascript -->
<!-- Conformation for delete data -->
<script>
    function check_delete()
    {
      return  confirm('Are you sure you want to delete this record?');
    }
</script>
<!-- delete data -->
<?php 
   if(isset($_POST['delete']))
   {
    $id = $_POST['search'];
    $query = "DELETE FROM employee_data_entry WHERE id = '$id'";
    $data = mysqli_query($conn, $query);

    if($data)
    {
        echo "<script>alert('data deleted')</script>";
    }
    else
    {
        echo "<script>alert('Failed to deleted')</script>";
    }
   }
?>
<!-- Modify -->
<?php
if(isset($_POST['modify']))
{
  $id         = $_POST['search'];
  $emp_name   = $_POST['name'];
  $gender     = $_POST['gender'];
  $email      = $_POST['email'];
  $department = $_POST['department'];
  $address    = $_POST['address'];

  $query="UPDATE employee_data_entry SET emp_name='$emp_name ',gender='$gender',email='$email',department='$department'
  ,address='$address' WHERE id='$id'";

$result = mysqli_query($conn, $query);
if($result)
  {
    echo "<script> alert('Record Updeted')</script>";
  }
else
  {
    echo "<script> alert('Failed to Updeted')</script>";
  }
} 

?>


