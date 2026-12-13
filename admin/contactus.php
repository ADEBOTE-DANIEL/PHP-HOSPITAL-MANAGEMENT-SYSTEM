<?php
    session_start();
    include_once 'include/validation.php';
    include_once 'include/header.php';
    include_once 'include/config.php';
?>
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
          <!-- <div class="btn-group mr-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
          </div> -->
          <!-- <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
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
                        $sql_depart="SELECT * FROM contact";
                        $run_depart=mysqli_query($conn, $sql_depart);
                        if (mysqli_num_rows($run_depart))
                        {
                            while($contact=mysqli_fetch_assoc($run_depart))
                            {
                            if (isset($_GET['update_id']) && $_GET['update_id']==$contact['id'])
                            {
                        ?>
                        <?php
                        } else {
                        ?>
                        <th>CONTACT ID</th>
                        <th>CONTACT NAME</th>
                        <th>CONTACT EMAIL</th>
                        <th>CONTACT MOBILE NUMBER</th>
                        <th>CONTACT MESSAGE</th>
                        <th>CONTACT DATETIME</th>
                        <tr>
                            <td><?=$contact['id']?></td>
                            <td><?=$contact['contact_name']?></td>
                            <td><?=$contact['contact_email']?></td>
                            <td><?=$contact['contact_mobile']?></td>
                            <td><?=$contact['contact_message']?></td>
                            <td><?=$contact['datetime']?></td>
                            <!-- <td>
                            <a href="manageservices.php?update_id=<?=$contact['id']?>"><button class="btn btn-success">Accept</button></a>
                            <a href="manageservices.php?delete_id=<?=$contact['id']?>"><button class="btn btn-danger">Reject</button></a>
                            </td> -->
                        </tr>
                        <?php
                            }
                        }
                        }
                        ?>
            </tr>
          <!-- <tr>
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
            </tr>-->
          </tbody>
        </table>
      </div>
<?php include_once 'include/footer.php'; ?>