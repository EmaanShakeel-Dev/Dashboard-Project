<?php
include("link-up.php");
$idFromURL =$_GET['ID'];

$deleteQuery = "DELETE FROM collection where col_id='$idFromURL '";
$runQuery = mysqli_query($link,$deleteQuery);

echo'
<script>
    alert("DATA DELETED");
    window.location.href= "show-collection.php"
</script>


'

?>
