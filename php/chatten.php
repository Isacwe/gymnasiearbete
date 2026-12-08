<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$currentUser = $_SESSION['displayname'] ?? $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="UTF-8">
  <title>Chat</title>
  <link rel="stylesheet" href="../css/styleChat.css">
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@800&display=swap" rel="stylesheet">
</head>
<body>

  <div class="video-background">
    <video autoplay muted loop playsinline>
      <source src="../files/Videor/wallpaper3.mp4" type="video/mp4">
    </video>
  </div>

  <div class="top-left-controls">
  <details class="menu">
    <summary></summary>
    <div class="menu-dropdown">
      <div class="settings-wrapper">
        <div class="settings-control">
          <p id="settings-text">Settings</p>
          <button type="button" id="settings-btn"></button>
        </div>
        <div id="settings-dropdown" class="hidden">
          <label for="bg-color-picker">Bakgrundsfärg:</label>
          <input type="color" id="bg-color-picker" value="#3660d4">

          <label for="bg-opacity-slider">Genomskinlighet:</label>
          <input type="range" id="bg-opacity-slider" min="0" max="1" step="0.05" value="0.5">
        </div>
      </div>

      <div class="profile">
        <p id="profile-text">Profile</p>
        <button type="button" id="profile-btn"></button>
      </div>
      </div id="profile-dropdown" class="hidden">

    </div>
  </details>
</div>

  <div class="chat-container">
    <div id="meddelanden"></div>

    <form id="chatt-form">
      <textarea id="text-input" placeholder="Skriv ett meddelande..." maxlength="4001" required></textarea>
      <button type="submit" id="submit">Skicka</button>
      <p id="charCount" class="cloud-text">0 / 4001</p>
    </form>
  </div>
</div>

<script>
    const CURRENT_USER = <?php echo json_encode($currentUser); ?>;
    const menu = document.querySelector('.menu');

    document.addEventListener('click', function (e) {
    if (!menu.contains(e.target)) {
      menu.open = false;
    }
    }, true);

    const textInput = document.getElementById('text-input');
    const charCount = document.getElementById('charCount');
    const chatForm = document.getElementById('chatt-form');

    function checkMax() {
    charCount.classList.toggle('maxed', textInput.value.length >= 4001);
    }

    function autoResize() {
    textInput.style.height = "56px";
    textInput.style.height = Math.min(textInput.scrollHeight, 200) + "px";
    }

    textInput.addEventListener('input', function () {
    checkMax();
    autoResize();
    });

    chatForm.addEventListener('submit', function () {
    setTimeout(() => {
        textInput.value = "";
        textInput.style.height = "56px";
        checkMax();
    }, 0);
    });

    textInput.addEventListener('input', function () {
    this.value = this.value.replace(/(?<!-)--(?!-)/g, '—');
    });
</script>
  <script src="../Javascript/dm.js"></script>
</body>
</html>