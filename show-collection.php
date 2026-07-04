<?php
include("link-up.php");
include("header.php");

$select = "SELECT * FROM  collection";
$runQuery = mysqli_query($link,$select);
$actualRecord = mysqli_fetch_all($runQuery,MYSQLI_ASSOC);


?>


<div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Collection ID</th>
                                            <th>Collection Name</th>
                                            <th>Collection Action</th>
                                            
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                         <?php
                                             foreach($actualRecord as $record){
                                             ?>

                                        <tr>
                                           <td>
                                          <?php
                                          echo $record['col_id']
                                          ?>
                                        </td>

                                         <td>
                                             <?php
                                          echo $record['col_name']
                                          ?>
                                        </td>

                                        <td>
                                        <a href="update-collection.php?ID=<?php echo $record['col_id'] ?>">
                                         <button class="btn btn-warning">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                         </button>

                                        </a>

                                         <a href="delete-collection.php?ID=<?php echo $record['col_id'] ?>">
                                         <button class="btn btn-danger">
                                            <i class="fa-regular fa-trash-can"></i>
                                         </button>

                                        </a>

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

<?Php

include("footer.php")


?>
