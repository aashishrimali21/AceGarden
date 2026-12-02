<?php
require('inc/essentials.php');
adminlogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - settings</title>
    <?php require('inc/links.php');?>
</head>
<body class="bg-light ">
  <?php require('inc/header1.php');
  ?>

  <div class="container-fluid" id="main-content">
    <div class="row">
      <div class="col-lg-10 ms-auto p-4 oveflow-hidden">
        <h3 class="mb-4">SETTINGS</h3>

       <!-- General settings section-->

        <div class="card">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="card-title m-0">General Settings</h5>
            <button type="button" class="btn btn-dark shadow-none bt-sm" data-bs-toggle="modal" data-bs-target="#genaral-s">
              Edit
            </button>
          </div>
          <div class="card-body">
            <h6 class="card-subtitle mb-1 fw-bold">Site Title</h6>
            <p class="card-text">content</p>
            <h6 class="card-subtitle mb-1 fw-bold">About us</h6>
            <p class="card-text">content</p>
          </div>
        </div>
        <div class="modal fade" id="genaral-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                ...
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Understood</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php require('inc/scripts.php');?>
    
</body>
</html>