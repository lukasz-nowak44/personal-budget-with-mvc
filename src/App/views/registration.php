<!DOCTYPE html>
<html lang="en">

<?php

  include $this->resolve("partials/_head-welcome-page.php"); 

?>

<body>

  <div class="container external-box p-4">

    <div class="row">

      <header>
        <div class="d-flex align-items-center">
          <img src="assets/images/logo.png" class="logo" alt="">
          <h1 class="registration">Sign up! <span class="arrow">🡇</span></h1>
        </div>
      </header>

      <main class="col-md-8 col-lg-6">

        <form class="pb-3" action="/register" method="post" novalidate>

          <?php include $this->resolve('partials/_csrf.php'); ?>

          <div class="wrapper">

            <div class="field">
              <label for="login" class="visually-hidden">Username</label>
              <img src="assets/icons/user.svg" alt="">
              <input id="login" type="text" class="user-filled" name="username" value="<?php echo e($oldFormData['username'] ?? '') ?>" placeholder="username"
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
              <label for="email" class="visually-hidden">Email</label>
              <img src="assets/icons/at.svg" alt="">
              <input id="email" type="email" class="user-filled" name="email" value="<?php echo e($oldFormData['email'] ?? '') ?>"placeholder="email"
                autocomplete="email" required aria-describedby="email-error">
            </div>

              <?php if (array_key_exists('email', $errors)) : ?>
                <p id="email-error" class="error" aria-live="polite">
                  <?php echo e($errors['email'][0]); ?>
                </p>
              <?php endif; ?>            
            
            <p id="email-error" class="error" aria-live="polite"></p>

          </div>

          <div class="wrapper">

            <div class="field">
              <label for="password" class="visually-hidden">Password</label>
              <img src="assets/icons/lock-password.svg" alt="">
              <input id="password" type="password" class="user-filled" name="password" placeholder="password" required aria-describedby="password-error">
            </div>

              <?php if (array_key_exists('password', $errors)) : ?>
                <p id="password-error" class="error" aria-live="polite">
                  <?php echo e($errors['password'][0]); ?>
                </p>
              <?php endif; ?>            
            
            <p id="password-error" class="error" aria-live="polite"></p>

          </div>

          <div class="wrapper">

            <div class="field">
              <label for="repeat-password" class="visually-hidden">Repeat Password</label>
              <img src="assets/icons/lock-plus.svg" alt="">
              <input id="repeat-password" type="password" class="user-filled" name="repeat_password" placeholder="repeat password" required aria-describedby="repeat-password-error">
            </div>
              <?php if (array_key_exists('repeat_password', $errors)) : ?>
                <p id="repeat-password-error" class="error" aria-live="polite">
                  <?php echo e($errors['repeat_password'][0]); ?>
                </p>
              <?php endif; ?>           

            <p id="repeat-password-error" class="error" aria-live="polite"></p>

          </div>

          <div class="wrapper">

            <div class="form-check">
              <label class="form-check-label pb-3" for="agreement"><input class="form-check-input user-filled me-2" type="checkbox" name="agreement" id="agreement" aria-describedby="agreement-error" <?php echo $oldFormData['agreement'] ?? false ? 'checked' : '' ?> required>
                <small>If you want to use our application you need to approve our <a href="./terms.php">terms and conditions</a></small>
              </label>
            </div>
            
              <?php if (array_key_exists('agreement', $errors)) : ?>
                <p id="agreement-error" class="error" aria-live="polite">
                  <?php echo e($errors['agreement'][0]); ?>
                </p>
              <?php endif; ?> 

            <p id="agreement-error" class="agreement-error" aria-live="polite"></p>

          </div>

          <button type="submit" class="btn btn-lg btn-primary">Sign up</button>

          <?php if (array_key_exists('database', $errors)) : ?>
            <p>
            <?php echo e($errors['database'][0]); ?>
            </p>
          <?php endif; ?>

        </form>

        <a href="/login">⤆ Return  for signing in</a>

      </main>

    </div>

  </div>

<?php

  include $this->resolve("partials/_footer.php"); 

?>

  <script src="/assets/js/errors-display.js"></script>

  <script src="/assets/js/registration.js"></script>

</body>
</html>