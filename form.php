<?php
include "db.php";

/* DELETE */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM customers WHERE id=$id");
    header("Location: form.php");
    exit;
}

/* EDIT */
$edit = false;
$data = ['id'=>'','name'=>'','phone'=>'','email'=>'','address'=>''];

if (isset($_GET['edit'])) {
    $edit = true;
    $id = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM customers WHERE id=$id");
    if ($res->num_rows == 1) {
        $data = $res->fetch_assoc();
    }
}

/* INSERT / UPDATE */
if (isset($_POST['save'])) {

    $name    = $_POST['name'];
    $phone   = $_POST['phone'];
    $email   = $_POST['email'];
    $address = $_POST['address'];

    if ($_POST['id'] == "") {
        $conn->query("INSERT INTO customers (name, phone, email, address)
                      VALUES ('$name','$phone','$email','$address')");
    } else {
        $id = (int)$_POST['id'];
        $conn->query("UPDATE customers SET
            name='$name',
            phone='$phone',
            email='$email',
            address='$address'
            WHERE id=$id");
    }

    header("Location: form.php");
    exit;
}

/* SEARCH */
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM customers 
        WHERE name LIKE '%$search%' 
        OR phone LIKE '%$search%'
        ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <h2 class="text-center text-primary mb-4">Customer Management System</h2>

    <!-- FORM -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <?= $edit ? "Edit Customer" : "Add Customer" ?>
        </div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required value="<?= $data['name'] ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= $data['phone'] ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>">
                </div>

                <div class="mb-3">
                    <label>Address</label>
                    <textarea name="address" class="form-control"><?= $data['address'] ?></textarea>
                </div>

                <button name="save" class="btn btn-success">
                    <?= $edit ? "Update Customer" : "Save Customer" ?>
                </button>
                <a href="form.php" class="btn btn-secondary">Clear</a>
            </form>
        </div>
    </div>

    <!-- SEARCH -->
    <form class="mb-3">
        <input type="text" name="search" value="<?= $search ?>" 
               class="form-control" placeholder="Search by name or phone">
    </form>

    <!-- TABLE -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">Customer List</div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['phone'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['address'] ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?delete=<?= $row['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this customer?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
