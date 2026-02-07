<?php
    function addData($idNumber, $name, $yearOfBirth, $age, $con){
        if($age >= 13){
        $query = "INSERT INTO reviewer VALUES('$idNumber', '$name', '$yearOfBirth', '$age');";
        $execute = mysqli_query($con, $query);
            if ($execute){
                echo "Data added succesfully";
                header("refresh:0; url=view.php");
            }
            else{
                die("Query Failed".mysqli_connect_error($con));
            }
        } else{
            echo "Cannot continue application. User is only ".$age." years old";
        }
    }

    function viewAll($con){
        $sql = "SELECT * from reviewer;";
        $execute = $con->query($sql);

        while($row = $execute->fetch_assoc())
        {
            echo "<tr>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['yearOfBirth']."</td>";
            echo "<td>".$row['age']."</td>";
            echo '</tr>';
        }
    }
?>