<?php
include("link-up.php");
include("header.php");


if(isset($_POST['btnAdd'])){
    $colName = $_POST['collectionName'];
    $insertQuery = "INSERT INTO collection (`col_name`)  value ('$colName')";
    $runQuery = mysqli_query($link,$insertQuery);

   echo'
   <script>
    window.location.href= "show-collection.php"
</script>
   
   
   ';
}
?>



<h1 class="text-center">ADD COLLECTION</h1>

 <form class="user"  method="POST">
                                <div class="form-group row">
                                    <div class="col-sm-12 mb-3 mb-sm-0">
                                        <input type="text"  name="collectionName" class="form-control form-control-user" id="exampleFirstName"
                                            placeholder="Add Collection">
                                    </div>
                                    
                                </div>
                               
                                
                              <input type="submit"  value="Add Collection"   name="btnAdd"class="btn btn-primary btn-user btn-block">
                                <hr>
                                
                            </form>


<?Php

include("footer.php")


?>
