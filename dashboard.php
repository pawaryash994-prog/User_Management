<?php

include 'db.php';



$result = $conn->query("SELECT * FROM emp");

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $name =$_POST["name"];
    $email =$_POST["email"];
    $mobile =$_POST["mobile"];
    $designation =$_POST["designation"];
    $depart =$_POST["depart"];
    $salary =$_POST["salary"];
    $date =$_POST["date"];

   $sql = $conn->prepare("INSERT INTO emp
    (emp_name, email, mobile, designation, department, salary, joining_date)
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);
    $sql->bind_param("sssssds",$name,$email,$mobile,$designation,$depart,$salary,$date);
    $sql->execute();
    if(empty($name) || empty($email) || empty($mobile) || empty($designation) || empty($depart)|| empty($salary)|| empty($date)){
        echo "<script> alert('field is required')</script>";
    }
    else{
        header("Location:dashboard.php");
    }
}

?>



<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Dashboard</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
</head>

<body>
    <header>

        <nav
            class="navbar navbar-expand-sm navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#">User-Management</a>


                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        
                        <li class="nav-item">
                           <h3>Hello ,<?= $_SESSION['user'] ?></h3>

                    </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php" method="post">
                        <button class="btn btn-outline-success my-2 my-sm-0" type="submit">
                            Logout
                        </button>
                    </form>
                    </form>
                </div>
            </div>
        </nav>


    </header>
    <main>

    <h3 class="text-center my-3">Employee Form</h3>

        <div
            class="container col-5 shadow rounded border my-3 p-5">
        

        <form action="" method="post">

            <div class="mb-3">
                <label for="" class="form-label">Employee Name</label>
                <input
                    type="text"
                    class="form-control"
                    name="name"
                    id=""
                    aria-describedby="helpId"
                    placeholder="" />

            </div>

            <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input
                    type="email"
                    class="form-control"
                    name="email"
                    id=""
                    aria-describedby="emailHelpId"
                    placeholder="abc@mail.com" />

            </div>

            <div class="mb-3">
                <label class="form-label">Mobile</label>

                <input
                    type="tel"
                    name="mobile"
                    class="form-control"
                    pattern="[0-9]{10}"
                    maxlength="10"
                    required>
            </div>

             <div class="mb-3">
                <label for="" class="form-label">Designation</label>
                <input
                    type="text"
                    class="form-control"
                    name="designation"
                    id=""
                    aria-describedby="helpId"
                    placeholder="" />

            </div>

              <div class="mb-3">
                    <label class="form-label">Department</label>

                    <select name="depart" class="form-select" required>

                        <option value="">Select Department</option>

                        <option value="IT">
                            IT
                        </option>

                        <option value="HR">

                            HR
                        </option>

                        <option value="Account">

                            Account
                        </option>

                        <option value="Sales">

                            Sales
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Salary</label>
                    <input
                        type="text"
                        class="form-control"
                        name="salary"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                   
                </div>
                
                <div class="mb-3">
                    <label for="" class="form-label">Joining_Date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                
                 <div class="text-center">
                    <button
                        type="Submit"
                        class="btn btn-primary">
                        Submit
                    </button>
                </div>
            </div>
        </form>

        <h3 class="text-center my-4">Dashboard</h3>

        <div
            class="table-responsive" >
            <table
                class="table table-primary " >
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Emp_name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Mobile</th>
                        <th scope="col">Department</th>
                        <th scope="col">Designation</th>
                        <th scope="col">Salary</th>
                        <th scope="col">Joining_Date</th>
                        <th scope="col">Action</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                     <?php while ($row=$result->fetch_assoc()){?>
                            <tr class="">
                                <td ><?=$row["id"] ?></td>
                                <td ><?=$row["emp_name"] ?></td>
                                <td ><?=$row["email"] ?></td>
                                <td ><?=$row["mobile"] ?></td>
                                <td ><?=$row["department"] ?></td>
                                <td ><?=$row["designation"] ?></td>
                                <td ><?=$row["salary"] ?></td>
                                <td ><?=$row["joining_date"] ?></td>
                                <td ><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="edit.php?id=<?= $row["id"]?>"
                                    role="button"
                                    >Edit</a
                                >
                                </td>
                                <td scope="row"><a
                                    name=""
                                    id=""
                                    class="btn btn-danger"
                                    href="delete.php?id=<?=$row["id"]?>"
                                    role="button"
                                    >Delete</a
                                >
                                </td>
                                
                            </tr>
                            <?php }?>
                    
                </tbody>
            </table>
        </div>
        


    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>