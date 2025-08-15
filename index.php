
<?php

include('./include/conn.php');
include('./include/form.php');
include('./include/select_query.php');
include('./include/close_db.php');




?>


<?php include_once('./parts/header.php') ?>


  <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
        <div class="col-md-5 p-lg-5 mx-auto ">
        <img src="./Images/photo.jpg" alt="">
        <h1 class="display-4 fw-normal">Lottery</h1>
        
        <h3 id="countdown"></h3>
        <p class="lead fw-normal"> A simple Lottery Project for Testing my Understanding on [PHP,HTML,CSS,JS,MYSQL]</p>
        </div>

        <div class="container">
            <h3>For Entering the Lottery , Follow these Instructions: </h3>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ad omnis blanditiis dignissimos, praesentium soluta quo id quasi velit at temporibus.</li>
                <li class="list-group-item">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ullam debitis soluta architecto necessitatibus eum amet quos, cumque deserunt non! Repellendus?</li>
                <li class="list-group-item">Lorem ipsum dolor sit amet consectetur adipisicing elit. Possimus debitis optio nemo, modi fuga tempore!</li>
                <li class="list-group-item">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facilis, perferendis.</li>
                <li class="list-group-item">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium et minus sed ex.</li>
            </ul>
        </div>
    </div>

    
<div class="container"> <!-- closed div in the footer.php file -->
<div class="position-relative text-left">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
        <form action="<?php $_SERVER["PHP_SELF"] ?>" method="post">

                <h3>Please Enter Your Information</h3>
            <div class="mb-3">
                <label for="firstName" class="form-label">First Name</label>
                <input type="text" name="firstName" id="firstName" class="form-control" value="<?php echo $firstName ?>" >
                <div class="form-text error"><?php echo $errors['firstNameError'] ?></div>
            </div>

            <div class="mb-3">
                <label for="lastName" class="form-label">Last Name</label>
                <input type="text" name="lastName"id="lastName" class="form-control" value="<?php echo $lastName ?>">
                <div class="form-text error"><?php echo $errors['lastNameError'] ?></div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="text" name="email" id="email" class="form-control" value="<?php echo $email ?>">
                <div class="form-text error"><?php echo $errors['emailError'] ?></div>
            </div>
            
            <button type="submit" name="submit" class="btn btn-primary">Submit</button>

        </form>
    </div>
</div>

<!-- Loader HTML Code -->
<div class="con_loader">
    <div id="loader" class="modal-dialog modal-dialog-centered">
        <canvas id="circularLoader" width="200" height="200"></canvas>
    </div>
</div>

<!-- Button trigger modal -->
<div class="d-grid gap-2 col-6 mx-auto my-5">  
<button id='winner' type="button" class="btn btn-primary">
  Click For the Winner
</button>
</div> 

<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel" style="font-weight: bold;">The Winner is</h5>
        <button type="button" id="close" class="btn-close text-left" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <?php foreach($users as $user) : ?>
             <h1 class='display-3 text-center modal-title'style="color:green;"><?php echo htmlspecialchars($user['firstName']) .' '. htmlspecialchars($user['lastName'])?></h1>
        <?php endforeach; ?>  
      </div>
    </div>
  </div>
</div>



<?php include_once('./parts/footer.php') ?>








