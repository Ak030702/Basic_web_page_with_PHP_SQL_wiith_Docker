<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP & MySQL Example</title>
</head>
<body>
    <h1>Insert Data</h1>
    <form method="post">
        Name: <input type="text" name="name">
        <input type="submit" name="submit" value="Add">
    </form>

    <?php
    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $sql = "INSERT INTO users (name) VALUES ('$name')";
        if($conn->query($sql) === TRUE){
            echo "Record added!";
        } else {
            echo "Error: " . $conn->error;
        }
    }

    $result = $conn->query("SELECT * FROM users");
    echo "<h2>Users List</h2><ul>";
    while($row = $result->fetch_assoc()){
        echo "<li>".$row['id']." - ".$row['name']."</li>";
    }
    echo "</ul>";
    ?>
</body>
</html>
