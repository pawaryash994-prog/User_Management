<?php
include "db.php";
if(isset($_GET["id"])){
    $id = $_GET["id"];
    $sql =$conn->prepare("select * from emp where id = ?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $user = $sql->get_result()->fetch_assoc();
    
}
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $designation = $_POST["designation"];
    $depart = $_POST["depart"]; 
    $salary = $_POST["salary"];
    $date = $_POST["date"];

    $sql = $conn->prepare("update emp set emp_name = ?, email = ?, mobile = ?, designation = ? , department = ? , salary = ? , joining_date = ? where id = ?");

    $sql ->bind_param("sssssdsi",$name,$email,$mobile,$designation,$depart,$salary,$date,$id);
    $sql->execute();
    if(empty($name) || empty($email) || empty($mobile) || empty($designation) || empty($salary) || empty($date) || empty($depart)){
        echo "<script> alert('feild is require')</script>";
    }
    else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
         echo "<script> alert('email is invalid')</script>";
    }
    else{
        header('Location:dashboard.php');
    }
}


?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Edit-employee</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <div
                class="container text-center my-4"
            >
                <h2>Update the Employee Data</h2>
            </div>
            <div
                class="container col-5 shadow border rounded p-5 my-4" >

                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Name :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["emp_name"]?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["email"]?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile number :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="mobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["mobile"]?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Designation</label>
                        <input
                            type="text"
                            class="form-control"
                            name="designation"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["designation"]?>"
                        />
                        
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Department</label>
                        <select
                            class="form-select form-select-lg"
                            name="depart"
                            id=""
                            
                        >
                            <option selected value="<?=$user["department"]?>"><?=$user["department"]?></option>
                            <option value="IT">IT</option>
                            <option value="HR">HR</option>
                            <option value="Account">Account</option>
                            <option value="Sales">Sales</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Salary</label>
                        <input
                            type="number"
                            class="form-control"
                            name="salary"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["salary"]?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Joining Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["joining_date"]?>"
                        />
                        
                    </div>
                    
                    <div class="text-center ">
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Insert
                    </button>
                    </div>
                    
                </form>
            </div>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>