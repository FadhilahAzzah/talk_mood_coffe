<!DOCTYPE html>
<html>
 
<head>
    <title>Insert Page page</title>
</head>
 
<body>
    <center>
        <?php
 
        // servername => localhost
        // username => root
        // password => empty
        // database name => staff
        $conn = mysqli_connect("localhost", "root", "", "ujiansts_fadhilahazzahra");
         
        // Check connection
        if($conn === false){
            die("ERROR: Could not connect. "
                . mysqli_connect_error());
        }
         
        // Taking all 5 values from the form data(input)
        $nama =  $_REQUEST['nama'];
        $kelas = $_REQUEST['kelas'];
        $sekolah =  $_REQUEST['sekolah'];
        $kopi = $_REQUEST['kopi'];
        $pesanan = $_REQUEST['pesanan'];
         
        // Performing insert query execution
        // here our table name is college
        $sql = "INSERT INTO pesanan VALUES ('$nama',
            '$kelas','$sekolah','$kopi','$pesanan')";
         
        if(mysqli_query($conn, $sql)){
            echo "<h3>data stored in a database successfully."
                . " Please browse your localhost php my admin"
                . " to view the updated data</h3>";
        } else{
            echo "ERROR: Hush! Sorry $sql. "
                . mysqli_error($conn);
        }
         
        // Close connection
        mysqli_close($conn);
        ?>
    </center>
</body>
 
</html>