<html> 
    <head>
        <style>
            table, th, td {
        border: 1px solid;
        }
        </style>
    </head>
    <body>
    <table>
            <th>Name</th>
            <th>Year of Birth</th>
            <th>Age</th>

            <?php
            include 'db.php';
            include 'query.php';
            
            viewAll($con);
            ?>
        </table>
        <form action="index.html">
            <button type="submit">Back</button>
        </form>
    </body>
</html>