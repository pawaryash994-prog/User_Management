<?php


include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass = password_hash($_POST["pass"], PASSWORD_DEFAULT);
    $mobile = $_POST["mobile"];
    $gender = $_POST["gender"];
    $city = $_POST["city"];
    $depart = $_POST["depart"];

    $sql = $conn->prepare("INSERT INTO user(name,email,password,mobile,gender,city,department)VALUES(?,?,?,?,?,?,?)");

    $sql->bind_param("sssssss", $name, $email, $pass,$mobile,$gender,$city,$depart);

    if ($sql->execute()) {

        header("Location:login.php");
        exit;
    }
}
?>




<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Register</title>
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

    </header>
    <main>

        <h2 class="text-center">Register Form</h2>

        <div class="container col-5 my-5 p-5 border rounded shadow">

            <form action="" method="post">

                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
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
                        aria-describedby="helpId"
                        placeholder="" />
                </div>


                <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name="pass"
                        id=""
                        aria-describedby="helpId"
                        placeholder="" />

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
                    <label class="form-label">Gender</label>

                    <select name="gender" class="form-select" required>

                        <option value="">Select Gender</option>

                        <option value="male">
                            Male
                        </option>

                        <option value="female">
                            Female
                        </option>

                        <option value="other">
                            Other
                        </option>

                    </select>
                </div>

                bs5-

                <div class="mb-3">
                    <label class="form-label">City</label>

                    <input
                        type="text"
                        name="city"
                        class="form-control"
                        required>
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

                        <option value="Accounts">

                            Accounts
                        </option>

                        <option value="Sales">

                            Sales
                        </option>

                    </select>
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

    </main>
    <footer>

    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>