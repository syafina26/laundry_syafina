  <?php
  $query = mysqli_query($config, "SELECT c.name, `to`.* FROM trans_orders `to` 
  LEFT JOIN customers c ON c.id = to.customer_id 
  ORDER BY to.id DESC");
  $rows = mysqli_fetch_all($query, MYSQLI_ASSOC);

  if (isset($_GET['delete'])) {
    $id   = $_GET['delete'];

    $delete = mysqli_query($config, "DELETE FROM trans_orders WHERE id = $id");
    if ($delete) {
      header("location:?page=order");
    }
  }
  ?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order</title>
  </head>

  <body>
    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          <div class="card-body">
            <h1 class="card-title">Data Order</h1>
            <div class="d-flex justify-content-end p-2">
              <a href="pos/add-order.php" class="btn btn-primary"> <i class="bi bi-plus-circle"></i> Add Order</a>
            </div>
            <table class="table table-bordered table-striped">
              <tr>
                <th>No</th>
                <th>Name</th>
                <th>Order Code</th>
                <th>Order End Date</th>
                <th>Order Ammount</th>
                <th>Order Tax</th>
                <th>Order Pay</th>
                <th>Order Change</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
              <?php
              foreach ($rows as $key => $value) {
              ?>
                <tr>
                  <td><?php echo $key + 1 ?></td>
                  <td><?php echo $value['name'] ?></td>
                  <td><?php echo $value ['order_code'] ?></td>
                  <td><?php echo $value['order_end_date'] ?></td>
                  <td>Rp <?php echo number_format($value['order_total']) ?></td>
                  <td>Rp <?php echo number_format($value['order_tax']) ?></td>
                  <td>Rp <?php echo number_format($value['order_pay']) ?></td>
                  <td>Rp <?php echo number_format($value['order_change']) ?></td>
                  <td class="text-center"><?php echo $value['order_status'] == 0 ? '<span class="badge text-bg-warning fs-6"><i class="bi bi-hourglass-split"></i></span>' : '<span class="badge text-bg-primary fs-6"><i class="bi bi-check"></i></span>' ?></td>
                  <td>
                    <a href="pos/print.php?id=<?php echo $value['id'] ?>" class="btn btn-success btn-sm"> 
                      <i class="bi bi-printer"></i></a>
                    <a href="?page=order&delete=<?php echo $value['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this data?')">
                      <i class="bi bi-trash"></i></a>
                  </td>


                </tr>
              <?php
              }
              ?>
            </table>
          </div>
        </div>
      </div>
    </div>

  </body>

  </html>