<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cashier Log In | Cynthia Curry</title>

  <link rel="shortcut icon" type="image/x-icon" href="../assets/imgs/theme/favicon.ico">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/custom.css">
  <link rel="stylesheet" href="../assets/css/cashier-login.css">
</head>

<body class="cc-body">
  <div class="cc-login">

    <!-- Logo: top-left -->
    <header class="cc-login__brand">
      <img src="../assets/00_Branding_extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry Japanese Cuisine">
    </header>

    <main class="cc-card" aria-labelledby="cc-title">
      <h1 class="cc-card__title" id="cc-title">Log In</h1>

      <!-- BACKEND INTEGRATION POINT 1: LOGIN ERROR
           Backend: remove the "hidden" attribute and print a SAFE, generic
           message inside this div when login fails. -->
      <div class="cc-error" id="cc-error" role="alert" hidden>
        Invalid username or password.
      </div>

      <!-- BACKEND INTEGRATION POINT 2: FORM
           TODO (backend team): TEMPORARY FRONTEND-ONLY NAVIGATION.
           Right now this form just goes to cashier_tablepage.php (formerly
           step0.php) with NO real login, and "novalidate" lets the button work
           even when the fields are empty.
           When connecting the real login:
             1. Point action to the real login handler (or "" to post back here).
             2. Remove "novalidate" so the required fields are enforced.
             3. Do the real checks (account, role, password, session) on the
                server, then redirect to cashier_tablepage.php on success.
             4. Protect cashier_tablepage.php so it requires a valid session. -->
      <form class="cc-form" method="post" action="cashier_tablepage.php" novalidate>

        <!-- BACKEND INTEGRATION POINT 3: CSRF token (hidden input) goes here -->

        <div class="cc-field">
          <label class="cc-label" for="cc-username">Username</label>
          <!-- BACKEND INTEGRATION POINT 4: confirm field name -->
          <input class="cc-input" type="text" id="cc-username" name="username"
                 autocomplete="username" autocapitalize="none" spellcheck="false" required>
        </div>

        <div class="cc-field">
          <label class="cc-label" for="cc-password">Password</label>
          <!-- BACKEND INTEGRATION POINT 5: confirm field name -->
          <input class="cc-input" type="password" id="cc-password" name="password"
                 autocomplete="current-password" required>
        </div>

        <div class="cc-field">
          <label class="cc-label" for="cc-cash">Initial Cash</label>
          <!-- BACKEND INTEGRATION POINT 6: confirm field name -->
          <input class="cc-input" type="number" id="cc-cash" name="initial_cash"
                 inputmode="decimal" min="0" step="0.01" aria-describedby="cc-cash-hint" required>
          <p class="cc-hint" id="cc-cash-hint">Cash in the drawer at the start of your shift.</p>
        </div>

        <div class="cc-actions">
          <button class="cc-btn" type="submit">Login</button>
        </div>
      </form>
    </main>

    <!-- Chef: bottom-left (decorative) -->
    <img class="cc-login__chef" src="../assets/00_Branding_extra/Chef_Cynthia.png" alt="" aria-hidden="true">

  </div>
</body>

</html>