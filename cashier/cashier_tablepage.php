<?php
/* TODO (BACKEND TEAM) - cashier/cashier_tablepage.php  (former step0.php)
   ---------------------------------------------------------------------
   This page is FRONTEND-ONLY for now: every card below is sample markup.
   The old PHP (connection/conn.php include, SQL queries, voice greeting) was
   taken out so the design could be finished first. Keep a copy of the old
   file (cashier_tablepage.php) to reuse its queries.

   1. SESSION GUARD: at the very top, session_start() and require a valid
      CASHIER session. If missing or wrong role, redirect to cashier_login.php
      and exit. (Nothing protects this page right now.)
   2. DATA: the old page only selected tables WHERE status = 'available'.
      The new design shows FREE and OCCUPIED tables, so query ALL tables with:
      display code (e.g. "UP - T1"), seats, status, area (Outside / Inside /
      VIP Room / Room 5 ...), zone (Up / Down), and a sort order.
   3. RENDER: replace the sample <li> cards with a loop that groups by area,
      then zone. Copy the card markup from the FREE / OCCUPIED templates.
      Escape every value with htmlspecialchars().
   4. LINKS: only FREE cards are links (to step1.php?tblnum=...). The
      sample passes the label text; pass the real table id/number instead.
      step1.php must re-check on the server that the table is still free.
   5. CASHIER NAME: replace "Poks Perez" with the logged-in cashier (session).
   6. DATE/TIME: currently the device clock via JavaScript. Switch to server
      time if the business needs it.
   7. REMOVED from the old page (confirm with the owner before deleting for
      good): "Order number list" card (follow-up / add-to-order), the voice
      greeting, and counter cards (old table_number > 100, img/counter.png).
   9. SIDE MENU (tap the cashier at top-left): Initial Cash is sample text.
      Print the cashier's real initial cash from the session (escaped,
      formatted like PHP number_format). "Tables" goes to this page.
      "View Orders" points to cashier_vieworders.php, a PLACEHOLDER name:
      create the page or change the link.
  10. LOGOUT: the confirm button is a plain link to cashier_login.php, so
      NOTHING is logged out yet. Replace it with a real logout handler that
      destroys the session (unset $_SESSION, session_destroy(), expire the
      session cookie) and then redirects to cashier_login.php. Prefer POST +
      CSRF token over a plain GET link.
  11. INFORMATION POPUP: Confirm currently sends tblnum, label, cust_name, pax,
      age, sex by GET to cashier_menu.php. Replace with a POST handler that
      validates, re-checks the table is still free, creates the order and saves
      the customer info, then redirects to the menu. (See cashier_menu.php, item 3.)
  12. Free cards keep href="step1.php?tblnum=...". The popup script only reads
      the tblnum from that link, so keep ?tblnum= in the generated links
      (or change the script to read a data-attribute instead).
   8. LIVE STATUS: other cashiers will seat customers too. Decide whether the
      page auto-refreshes (polling) or only updates on reload.
*/
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Select a Table | Cynthia Curry</title>

  <link rel="shortcut icon" type="image/x-icon" href="../assets/imgs/theme/favicon.ico">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/cashier-tables.css">
  <link rel="stylesheet" href="../assets/css/cashier-info.css">
</head>

<body class="cc-body">

  <!-- Icons used by the cards (drawn once, reused with <use>) -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="icon-table" viewBox="0 0 64 56">
      <rect x="2" y="3" width="60" height="6" rx="3"></rect>
      <path d="M12 15H52L58 50Q58.4 52 56.4 52H46.6Q45.2 52 45 50.6L43.6 25H20.4L19 50.6Q18.8 52 17.4 52H7.6Q5.6 52 6 50Z"></path>
    </symbol>
    <symbol id="icon-ktv" viewBox="0 0 72 64">
      <path fill-rule="evenodd" d="M14 4H64A4 4 0 0 1 68 8V38A4 4 0 0 1 64 42H14A4 4 0 0 1 10 38V8A4 4 0 0 1 14 4ZM16 12V18H28V12ZM16 22V28H28V22ZM16 32V36H28V32ZM48 13A6 6 0 1 0 48 25A6 6 0 0 0 48 13ZM38 36Q38 29 48 29Q58 29 58 36Z"></path>
      <rect x="22" y="46" width="42" height="4" rx="2"></rect>
      <circle cx="13" cy="50" r="6"></circle>
      <path d="M9 55L3 61" stroke="currentColor" stroke-width="5" stroke-linecap="round" fill="none"></path>
    </symbol>
    <symbol id="icon-menu" viewBox="0 0 24 24">
      <rect x="2" y="5" width="20" height="2.2" rx="1.1"></rect>
      <rect x="2" y="10.9" width="20" height="2.2" rx="1.1"></rect>
      <rect x="2" y="16.8" width="20" height="2.2" rx="1.1"></rect>
    </symbol>
    <symbol id="icon-cart" viewBox="0 0 24 24">
      <path d="M1.5 2.5H5L5.8 5H22L19.7 13.1Q19.3 14.6 17.8 14.6H8.6Q7.2 14.6 6.8 13.2L4.3 4.2H1.5Z"></path>
      <circle cx="9" cy="19.6" r="1.9"></circle>
      <circle cx="17.5" cy="19.6" r="1.9"></circle>
    </symbol>
    <symbol id="icon-close" viewBox="0 0 24 24">
      <rect x="2" y="10.9" width="20" height="2.2" rx="1.1" transform="rotate(45 12 12)"></rect>
      <rect x="2" y="10.9" width="20" height="2.2" rx="1.1" transform="rotate(-45 12 12)"></rect>
    </symbol>
    <symbol id="icon-person" viewBox="0 0 24 24">
      <circle cx="12" cy="8" r="4.5"></circle>
      <path d="M3.5 21Q3.5 14 12 14Q20.5 14 20.5 21Z"></path>
    </symbol>
  </svg>

  <div class="cc-tables">

    <!-- Fixed top bar: cashier (left), logo (center), date/time (right) -->
    <header class="cc-bar">
      <!-- Tap the cashier to open the side menu (script at the bottom) -->
      <button type="button" class="cc-bar__user" id="cc-menu-btn"
              aria-haspopup="dialog" aria-expanded="false" aria-controls="cc-drawer">
        <span class="cc-bar__avatar" aria-hidden="true">
          <svg focusable="false"><use href="#icon-person"></use></svg>
        </span>
        <span class="cc-bar__who">
          <span class="cc-bar__role">Current Cashier</span>
          <!-- BACKEND TODO: print the logged-in cashier's name from the session (escaped) -->
          <span class="cc-bar__name">Poks Perez</span>
        </span>
        <span class="cc-visually-hidden">(open menu)</span>
      </button>

      <img class="cc-bar__logo" src="../assets/00_Branding_extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry Japanese Cuisine">

      <!-- BACKEND TODO (optional): this uses the device clock via the script at the bottom -->
      <div class="cc-bar__clock">
        <p>Date: <span id="cc-date">11/12/2029</span></p>
        <p id="cc-time">1:45:00 PM</p>
      </div>
    </header>

    <main class="cc-main">
      <h1 class="cc-visually-hidden">Choose a table</h1>

      <!-- BACKEND TODO: everything from here down to </main> is SAMPLE DATA.
           Generate each area / zone / card from the database.

           CARD TEMPLATES (copy these in your loop):

           FREE (clickable):
             <li><a class="cc-table cc-table--free" href="step1.php?tblnum=TABLE_ID">
               [icon] <span class="cc-table__name">CODE</span>
               <span class="cc-table__seats">Table for N</span>
               <span class="cc-table__status">Free</span></a></li>

           OCCUPIED (NOT clickable):
             <li><div class="cc-table cc-table--busy"> ...same inside...
               <span class="cc-table__status">Occupied</span></div></li>
      -->

      <section class="cc-area" aria-labelledby="area-outside">
        <h2 class="cc-area__title" id="area-outside">Outside</h2>

        <div class="cc-zone">
          <h3 class="cc-zone__title" id="zone-up">Up</h3>
          <ul class="cc-grid" role="list">
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=UP-T1">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">UP - T1</span>
                <span class="cc-table__seats">Table for 2</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=UP-T2">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">UP - T2</span>
                <span class="cc-table__seats">Table for 2</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">UP - T3</span>
                <span class="cc-table__seats">Table for 2</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
          </ul>
        </div>

        <div class="cc-zone">
          <h3 class="cc-zone__title" id="zone-down">Down</h3>
          <ul class="cc-grid" role="list">
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=DN-T1">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">DN - T1</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=DN-T2">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">DN - T2</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">DN - T3</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">DN - T4</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=DN-T5">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">DN - T5</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
          </ul>
        </div>
      </section>

      <section class="cc-area" aria-labelledby="area-inside">
        <h2 class="cc-area__title" id="area-inside">Inside</h2>
          <ul class="cc-grid" role="list">
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T1</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=IN-T2">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T2</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=IN-T3">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T3</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=IN-T4">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T4</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T5</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T6</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=IN-T7">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T7</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T8</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=IN-T9">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T9</span>
                <span class="cc-table__seats">Table for 4</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=IN-T10">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">IN - T10</span>
                <span class="cc-table__seats">Table for 10</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
          </ul>
      </section>

      <section class="cc-area" aria-labelledby="area-vip">
        <h2 class="cc-area__title" id="area-vip">VIP Room</h2>
          <ul class="cc-grid" role="list">
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=VIP-T1">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">VIP - T1</span>
                <span class="cc-table__seats">Table for 2</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=VIP-T2">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">VIP - T2</span>
                <span class="cc-table__seats">Table for 2</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">VIP - T3</span>
                <span class="cc-table__seats">Table for 2</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
          </ul>
      </section>

      <section class="cc-area" aria-labelledby="area-r5">
        <h2 class="cc-area__title" id="area-r5">Room 5 - KTV Room</h2>
          <ul class="cc-grid" role="list">
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R5 - T1</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=R5-T2">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R5 - T2</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=R5-T3">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R5 - T3</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=R5-T4">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R5 - T4</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R5 - T5</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R5 - T6</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
          </ul>
      </section>

      <section class="cc-area" aria-labelledby="area-r6">
        <h2 class="cc-area__title" id="area-r6">Room 6 - KTV Room</h2>
          <ul class="cc-grid" role="list">
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R6 - T1</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R6 - T2</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=R6-T3">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R6 - T3</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=R6-T4">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R6 - T4</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R6 - T5</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=R6-T6">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R6 - T6</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
            <li>
              <a class="cc-table cc-table--free" href="step1.php?tblnum=R6-T7">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-table"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">R6 - T7</span>
                <span class="cc-table__seats">Table for 6</span>
              </span>
              <span class="cc-table__status">Free</span>
              </a>
            </li>
          </ul>
      </section>

      <section class="cc-area" aria-labelledby="area-r8">
        <h2 class="cc-area__title" id="area-r8">Room 8</h2>
          <ul class="cc-grid" role="list">
            <li>
              <div class="cc-table cc-table--busy">
              <svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#icon-ktv"></use></svg>
              <span class="cc-table__text">
                <span class="cc-table__name">KTV ROOM</span>
                <span class="cc-table__seats">15 - 20 Pax</span>
              </span>
              <span class="cc-table__status">Occupied</span>
              </div>
            </li>
          </ul>
      </section>
    </main>

    <!-- ================= SIDE MENU (slides in from the left) =================
         Tap outside it, press Esc, or use the X to close. -->
    <dialog class="cc-drawer" id="cc-drawer" aria-label="Cashier menu">
      <div class="cc-drawer__inner">
        <button type="button" class="cc-drawer__close" id="cc-drawer-close" aria-label="Close menu">
          <svg class="cc-icon" aria-hidden="true" focusable="false"><use href="#icon-close"></use></svg>
        </button>

        <div class="cc-drawer__user">
          <span class="cc-bar__avatar cc-bar__avatar--lg" aria-hidden="true">
            <svg focusable="false"><use href="#icon-person"></use></svg>
          </span>
          <div class="cc-bar__who">
            <span class="cc-bar__role">Current Cashier</span>
            <!-- BACKEND TODO: same cashier name from the session -->
            <span class="cc-drawer__name">Poks Perez</span>
          </div>
        </div>

        <!-- BACKEND TODO: real initial cash from the session (escaped, number_format) -->
        <p class="cc-drawer__cash">Initial Cash: &#8369;123,456.00</p>

        <nav class="cc-drawer__nav" aria-label="Cashier pages">
          <a href="cashier_tablepage.php" aria-current="page">
            <svg class="cc-icon" aria-hidden="true" focusable="false"><use href="#icon-menu"></use></svg>
            Tables
          </a>
          <!-- BACKEND TODO: cashier_vieworders.php is a PLACEHOLDER page name -->
          <a href="cashier_vieworders.php">
            <svg class="cc-icon" aria-hidden="true" focusable="false"><use href="#icon-cart"></use></svg>
            View Orders
          </a>
        </nav>

        <button type="button" class="cc-btn-danger cc-drawer__logout" id="cc-logout-btn"
                aria-haspopup="dialog">Logout</button>
      </div>
    </dialog>

    <!-- ================= LOGOUT CONFIRMATION ================= -->
    <dialog class="cc-confirm" id="cc-confirm" role="alertdialog"
            aria-labelledby="cc-confirm-title" aria-describedby="cc-confirm-text">
      <div class="cc-confirm__inner">
        <h2 class="cc-confirm__title" id="cc-confirm-title">Log out?</h2>
        <p class="cc-confirm__text" id="cc-confirm-text">You will be returned to the login screen.</p>
        <div class="cc-confirm__actions">
          <button type="button" class="cc-btn-ghost" id="cc-confirm-cancel" autofocus>Cancel</button>
          <!-- BACKEND TODO: change this href to the real logout handler that
               destroys the session, then redirects to cashier_login.php.
               For now it only navigates (nobody is really logged out). -->
          <a class="cc-btn-danger" href="cashier_login.php">Yes, log out</a>
        </div>
      </div>
    </dialog>

    <!-- ================= CUSTOMER INFORMATION (opens when a FREE table card is tapped) ================= -->
<dialog class="cc-info" id="cc-info" aria-labelledby="cc-info-title">
  <!-- BACKEND TODO: now a plain GET to cashier_menu.php. Change to method="post"
       to a handler that validates, checks the table is still free, creates the
       order, saves the customer info, then redirects to cashier_menu.php.
       Add a CSRF token. See the TODO list in cashier_menu.php (item 3). -->
  <form class="cc-info__form" id="cc-info-form" method="get" action="cashier_menu.php" autocomplete="off">
    <div class="cc-info__head">
      <h2 class="cc-info__title" id="cc-info-title">INFORMATION</h2>
      <button type="button" class="cc-info__close" id="cc-info-close" aria-label="Close">
        <svg aria-hidden="true" focusable="false"><use href="#icon-close"></use></svg>
      </button>
    </div>

    <p class="cc-info__table">Table: <span id="cc-info-table"></span></p>
    <input type="hidden" name="tblnum" id="cc-info-tblnum">
    <input type="hidden" name="label" id="cc-info-label">

    <div class="cc-info__field">
      <label for="cc-info-name">Customer Name:</label>
      <input class="cc-info__input" id="cc-info-name" name="cust_name" type="text" maxlength="60" required autofocus>
    </div>

    <div class="cc-info__field">
      <label for="cc-info-pax">No. Of Customer:</label>
      <input class="cc-info__input" id="cc-info-pax" name="pax" type="number" inputmode="numeric" min="1" max="50" required>
    </div>

    <div class="cc-info__row">
      <div class="cc-info__field">
        <label for="cc-info-age">Age:</label>
        <!-- BACKEND TODO: age brackets are a guess. Switch to exact age if the database stores it. -->
        <select class="cc-info__select" id="cc-info-age" name="age" required>
          <option value="" selected disabled></option>
          <option>Under 13</option>
          <option>13-17</option>
          <option>18-24</option>
          <option>25-34</option>
          <option>35-44</option>
          <option>45-54</option>
          <option>55-64</option>
          <option>65+</option>
        </select>
      </div>
      <div class="cc-info__field">
        <label for="cc-info-sex">Sex:</label>
        <select class="cc-info__select" id="cc-info-sex" name="sex" required>
          <option value="" selected disabled></option>
          <option>Male</option>
          <option>Female</option>
        </select>
      </div>
    </div>

    <button type="submit" class="cc-info__confirm" id="cc-info-confirm">Confirm</button>
  </form>
</dialog>

  </div>

  <script>
    // Live clock (device time). BACKEND TODO: swap for server time if needed.
    (function () {
      var d = document.getElementById('cc-date');
      var t = document.getElementById('cc-time');
      function tick() {
        var now = new Date();
        d.textContent = now.toLocaleDateString('en-US');
        t.textContent = now.toLocaleTimeString('en-US');
      }
      tick();
      setInterval(tick, 1000);
    })();

    // Side menu + logout confirmation (native <dialog>: focus trap and Esc built in)
    (function () {
      var drawer = document.getElementById('cc-drawer');
      var openBtn = document.getElementById('cc-menu-btn');
      var confirmBox = document.getElementById('cc-confirm');

      openBtn.addEventListener('click', function () {
        drawer.showModal();
        openBtn.setAttribute('aria-expanded', 'true');
      });
      drawer.addEventListener('close', function () {
        openBtn.setAttribute('aria-expanded', 'false');
      });
      document.getElementById('cc-drawer-close').addEventListener('click', function () {
        drawer.close();
      });
      // A click on the dim/blurred area lands on the dialog itself
      drawer.addEventListener('click', function (e) { if (e.target === drawer) drawer.close(); });

      document.getElementById('cc-logout-btn').addEventListener('click', function () {
        confirmBox.showModal();
      });
      document.getElementById('cc-confirm-cancel').addEventListener('click', function () {
        confirmBox.close();
      });
      confirmBox.addEventListener('click', function (e) { if (e.target === confirmBox) confirmBox.close(); });
    })();
  </script>

  <script>
  // Customer information popup. Free cards open it instead of navigating.
    (function () {
      var dlg = document.getElementById('cc-info');
      var form = document.getElementById('cc-info-form');
      var confirmBtn = document.getElementById('cc-info-confirm');

      document.addEventListener('click', function (e) {
        var card = e.target.closest('a.cc-table--free');
        if (!card) return;
        e.preventDefault();

        var tblnum = new URL(card.href, window.location.href).searchParams.get('tblnum') || '';
        var nameEl = card.querySelector('.cc-table__name');
        var label = nameEl ? nameEl.textContent.trim() : tblnum;

        form.reset();
        confirmBtn.disabled = false;
        document.getElementById('cc-info-tblnum').value = tblnum;
        document.getElementById('cc-info-label').value = label;
        document.getElementById('cc-info-table').textContent = label;
        dlg.showModal();
      });

      document.getElementById('cc-info-close').addEventListener('click', function () { dlg.close(); });
      // A click on the dim area lands on the dialog itself
      dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
      dlg.addEventListener('close', function () { form.reset(); });
      // Stop double taps from creating two orders
      form.addEventListener('submit', function () { confirmBtn.disabled = true; });
    })();
  </script>
</body>

</html>