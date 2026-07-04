<?php
include("link-up.php");
include("header.php");


$idFromURL=$_GET['ID'];

$selectCollection = "SELECT * FROM collection where col_id ='$idFromURL'";
$runQuery = mysqli_query($link,$selectCollection);
$actualRecord = mysqli_fetch_assoc($runQuery);


if(isset($_POST['btnUpdate'])){
    $newName = $_POST['collectionName'];

    $updateQuery = "UPDATE collection  SET col_name=' $newName ' Where col_id =
    '$idFromURL'";

    $runUpdateQuery = mysqli_query($link, $updateQuery );


      echo'
   <script>
    window.location.href= "show-collection.php"
</script>
   
   
   ';
}

?>


<h1 class="text-center">UPDATE COLLECTION</h1>

 <form class="user"  method="POST">
                                <div class="form-group row">
                                    <div class="col-sm-12 mb-3 mb-sm-0">
                                        <input type="text"  name="collectionName" class="form-control form-control-user" id="exampleFirstName"
                                            placeholder="Update Collection"  value="<?php  echo $actualRecord['col_name']?>">
                                    </div>
                                    
                                </div>
                               
                                
                              <input type="submit"  value="Add Collection"   name="btnUpdate"class="btn btn-primary btn-user btn-block">
                                <hr>
                                



<?Php

include("footer.php")


?>
