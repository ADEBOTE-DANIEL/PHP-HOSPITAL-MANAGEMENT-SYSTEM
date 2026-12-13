<?php
    include_once 'include/header.php';
    include_once 'include/config.php';

    if(isset($_GET['delete_id']))
                {
                  $sql_delete = "DELETE FROM appointment WHERE patient_id='$_GET[delete_id]'";
                  $run_sql=mysqli_query($conn, $sql_delete);
                  if($run_sql==true)
                  {
                  header("location:appointment.php");
                  }
                }
?>

      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Appointments</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
          <!-- <div class="btn-group mr-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
            <span data-feather="calendar"></span>
            This week
          </button> -->
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-striped table-sm table-primary">
        <thead>
            <tr>
          <?php
                        $sql_depart="SELECT * FROM appointment";
                        $run_depart=mysqli_query($conn, $sql_depart);
                        if (mysqli_num_rows($run_depart))
                        {
                            while($appointment=mysqli_fetch_assoc($run_depart))
                            {
                            if(isset($_GET['update_id']) && $_GET['update_id']==$appointment['patient_id'])
                            {
                        ?>
                        <?php
                        }else{
                        ?>
                        <th>PATIENT ID</th>
                        <th>PATIENT NAME</th>
                        <th>PATIENT APOINTMENT DATE</th>
                        <th>TIME OF BOOKING APPOINTMENT</th>
                        <th>Action</th>
                        <tr>
                            <td><?=$appointment['patient_id']?></td>
                            <td><?=$appointment['patient_name']?></td>
                            <td><?=$appointment['patient_date']?></td>
                            <td><?=$appointment['datetime']?></td>
                            <td>
                            <button class="btn btn-success">
                            <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                            <label for="vehicle1"> Accept </label>
                            </button>
                            <!-- <a href="appointment.php?update_id=<?=$appointment['patient_id']?>"><button class="btn btn-success">Accept</button></a> -->
                            <a href="appointment.php?delete_id=<?=$appointment['patient_id']?>"><button class="btn btn-danger">Reject</button></a>
                            <a href="appointment.php?delete_id=<?=$appointment['patient_id']?>"><button class="btn btn-danger">Done</button></a>
                            </td>
                        </tr>
                        <?php
                        }
                        }
                        }
                        ?>
            </tr>
          </thead>
          <!-- <thead>
            <tr>
              <th>#</th>
              <th>Header</th>
              <th>Header</th>
              <th>Header</th>
              <th>Header</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1,001</td>
              <td>random</td>
              <td>data</td>
              <td>placeholder</td>
              <td>text</td>
            </tr>
            <tr>
              <td>1,002</td>
              <td>placeholder</td>
              <td>irrelevant</td>
              <td>visual</td>
              <td>layout</td>
            </tr>
            <tr>
              <td>1,003</td>
              <td>data</td>
              <td>rich</td>
              <td>dashboard</td>
              <td>tabular</td>
            </tr>
            <tr>
              <td>1,003</td>
              <td>information</td>
              <td>placeholder</td>
              <td>illustrative</td>
              <td>data</td>
            </tr>
            <tr>
              <td>1,004</td>
              <td>text</td>
              <td>random</td>
              <td>layout</td>
              <td>dashboard</td>
            </tr>
            <tr>
              <td>1,005</td>
              <td>dashboard</td>
              <td>irrelevant</td>
              <td>text</td>
              <td>placeholder</td>
            </tr>
            <tr>
              <td>1,006</td>
              <td>dashboard</td>
              <td>illustrative</td>
              <td>rich</td>
              <td>data</td>
            </tr>
            <tr>
              <td>1,007</td>
              <td>placeholder</td>
              <td>tabular</td>
              <td>information</td>
              <td>irrelevant</td>
            </tr>
            <tr>
              <td>1,008</td>
              <td>random</td>
              <td>data</td>
              <td>placeholder</td>
              <td>text</td>
            </tr>
            <tr>
              <td>1,009</td>
              <td>placeholder</td>
              <td>irrelevant</td>
              <td>visual</td>
              <td>layout</td>
            </tr>
            <tr>
              <td>1,010</td>
              <td>data</td>
              <td>rich</td>
              <td>dashboard</td>
              <td>tabular</td>
            </tr>
            <tr>
              <td>1,011</td>
              <td>information</td>
              <td>placeholder</td>
              <td>illustrative</td>
              <td>data</td>
            </tr>
            <tr>
              <td>1,012</td>
              <td>text</td>
              <td>placeholder</td>
              <td>layout</td>
              <td>dashboard</td>
            </tr>
            <tr>
              <td>1,013</td>
              <td>dashboard</td>
              <td>irrelevant</td>
              <td>text</td>
              <td>visual</td>
            </tr>
            <tr>
              <td>1,014</td>
              <td>dashboard</td>
              <td>illustrative</td>
              <td>rich</td>
              <td>data</td>
            </tr>
            <tr>
              <td>1,015</td>
              <td>random</td>
              <td>tabular</td>
              <td>information</td>
              <td>text</td>
            </tr>
          </tbody> -->
        </table>
      </div>
<?php      include_once 'include/footer.php'; ?>