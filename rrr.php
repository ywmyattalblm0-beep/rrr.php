<?php
$conn = mysqli_connect("localhost", "root", "", "school");
$id = "";
$old_name = "";
$msg = "";
if (isset($_POST['btn_search'])) {
    $id = $_POST['stu_no'];
    $sql_select = "SELECT * FROM student WHERE stu_no='$id'";
    $result = mysqli_query($conn, $sql_select);
    if ($row = mysqli_fetch_assoc($result)) {
        $old_name = $row['stu_name'];
    } else {
        $msg = "الطالب غير موجود!";
    }
}

if (isset($_POST['btn_update'])) {
    $id = $_POST['stu_no'];
    $new_name = $_POST['stu_name'];

    $sql_update = "UPDATE student SET stu_name='$new_name' WHERE stu_no='$id'";
    if (mysqli_query($conn, $sql_update)) {
        $msg = "تم التحديث بنجاح";
        $old_name = $new_name;
    }
}

mysqli_close($conn);
?>

<html>

<body>

    <table border="1" align="center" width="50%">
        <tr>
            <td align="center" colspan="2">Search & Update Student</td>
        </tr>
        <form action="" method="post">
            <tr>
                <td>رقم الطالب :</td>
                <td>
                    <input type="text" name="stu_no" value="<?php echo $id; ?>" required>
                    <input type="submit" name="btn_search" value="بحث">
                </td>
            </tr>
            <tr>
                <td>اسم الطالب :</td>
                <td><input type="text" name="stu_name" value="<?php echo $old_name; ?>"></td>
            </tr>
            <tr>
                <td align="center" colspan="2">
                    <input type="submit" name="btn_update" value="update">
                </td>
            </tr>
        </form>
    </table>

    <center>
        <p><?php echo $msg; ?></p>
    </center>

</body>

</html>