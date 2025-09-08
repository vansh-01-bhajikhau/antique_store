<?php
include('admin_header.php');
?>

<div class="main-content">
    <div class='container-fluid'>
        <div class="text-start">
            <a href="#" class="btn btn-primary">Add User</a>
            <a href="#" class="btn btn-danger">Back</a>
            <hr>
        </div>
        <div class="table_responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>User name</th>
                        <th>Email</th>
                        <th>Mobile number</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <?php
                        include('connect.php');
                        $query = 'SELECT * FROM tbl_user';
                        $result = mysqli_query($con, $query);
                        $i = 0;
                        while ($row = mysqli_fetch_assoc($result)) { ?>
                            <td><?= ++$i; ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['email'] ?> </td>
                            <td><?= $row['mobileno'] ?></td>
                            <td>
                                <a href="#" class="btn btn-dark">Edit</a>
                                <a href="#" class="btn btn-danger">Delete</a>
                            </td>
                    </tr>
                <?php
                        }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include('admin_footer.php');
?>