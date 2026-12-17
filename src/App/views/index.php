<!DOCTYPE html>
<html lang="en">

<?php

  include $this->resolve("partials/_head-welcome-page.php"); 

?>

<body>

  <div class="external-box container">

    <div class="row">

      <header class="pt-4">
          <img src="assets/images/logo.png" class="logo" alt="">
          <h1>Personal Budget app - your simplest way to save money</h1>
      </header>

      <main class="col-12">
     
          <ul class="py-2"> 
            <li><b>Have you ever complained, that your money disappear and you don't know when and where?</b></li>
            <li><b>Do you live paycheck to paycheck?</b></li>
            <li><b>Do you want to have your finance under control and manage surpluses in smart way?</b></li>
          </ul>
        
        <div class="d-flex flex-column pb-4 flex-md-row flex-md-wrap justify-content-between">
        
          <p class="col-md-5 pe-md-3 pb-lg-2 col-lg-12">If you answered "yes" at least once, you are in good place now! We have great solution especially for You! With our application your finances will be completely under control, and you will be able to enjoy your savings that allow you to do more! Don't waste your time - try our app right now, completely <strong>free of charge!</strong></p>

          <img src="./assets/images/printablue-piggy-bank-10016128_1920.jpg" class="img-fluid  order-md-1 order-lg-0 col-lg-6 pt-md-5 pt-lg-0" alt="">

          <section class="card col-md-7 col-lg-5 d-flex justify-content-evenly p-4 mt-3 mt-md-0 position-relative">

            <h2>Do you already have an account?</h2>

            <form class="pb-3" action="/login" method="post" novalidate>
            <?php include $this->resolve('partials/_csrf.php'); ?>

            <div class="wrapper">

              <div class="field">
                <label for="login" class="visually-hidden">Username</label>
                <img src="assets/icons/user.svg" alt="">
                <input id="login" type="text" class="user-filled" name="username" value="<?php echo e($oldFormData['username'] ?? '') ?>"placeholder="username"
                        autocomplete="username" required aria-describedby="username-error">             
              </div>

              <?php if (array_key_exists('username', $errors)) : ?>
                <p id="username-error" class="error" aria-live="polite">
                  <?php echo e($errors['username'][0]); ?>
                </p>
              <?php endif; ?>

              <p id="username-error" class="error" aria-live="polite"></p>         

          </div>

          <div class="wrapper">

            <div class="field">
              <label for="password" class="visually-hidden">Password</label>
              <img src="assets/icons/lock-password.svg" alt="">
               <input id="password" type="password" class="user-filled" name="password" placeholder="password"
                      autocomplete="current-password" required aria-describedby="password-error">             
            </div>

            <?php if (array_key_exists('password', $errors)) : ?>
                <p id="password-error" class="error" aria-live="polite">
                  <?php echo e($errors['password'][0]); ?>
                </p>
            <?php endif; ?>

            <p id="password-error" class="error" aria-live="polite">

            </p>
            
          </div>            

            <button type="submit" class="btn btn-lg btn-primary mt-2">Sign in</button>

           </form>

           <h2> Do you want to start controlling your own budget?</h2>

           <a href="./register" class="btn btn-lg btn-secondary">Sign up</a>

         </section>

       </div>
              
      </main>

    </div>

  </div>

<?php

  include $this->resolve("partials/_footer.php"); 

?>

  <script src="/assets/js/errors-display.js"></script>

  <script src="/assets/js/index.js"></script>
  
</body>
</html>