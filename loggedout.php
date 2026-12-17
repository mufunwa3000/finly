<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Logged Out</title>

  <link href="https://fonts.googleapis.com/css2?family=Arimo:wght@400;700&display=swap" rel="stylesheet">

  <style>
    /* RESET */
    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      min-height: 100%;
      background-color: #000;
      font-family: 'Arimo', sans-serif;
      color: rgb(197, 190, 190);
    }

    /* VIDEO BACKGROUND */
    .video-bg-container {
      position: fixed;
      inset: 0;
      z-index: 0;
      overflow: hidden;
    }

    .bg-video {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .video-overlay {
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
      z-index: -9;
    }

    /* CENTER CONTENT */
    .content-wrapper {
      position: relative;
      z-index: 1;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
      box-sizing: border-box;
    }

    /* LOGOUT CARD */
    .logout-card {
      width: 380px;
      padding: 35px;

      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);

      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 25px;

      box-shadow:
        0 8px 32px rgba(0, 0, 0, 0.3),
        inset 0 1px 1px rgba(255, 255, 255, 0.2);

      text-align: center;
      color: white;
    }

    h1 {
      margin-bottom: 10px;
      font-size: 1.9rem;
      text-shadow: 0 2px 15px rgba(0, 0, 0, 0.5);
    }

    p {
      margin-bottom: 25px;
      color: rgba(255, 255, 255, 0.8);
    }

    /* BUTTONS */
    .btn {
      padding: 12px 25px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      background-color: #fa8212a6;
      color: white;
      text-decoration: none;
      display: inline-block;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
    }

    .btn:hover {
      transform: translateY(-2px);
      background: rgba(255, 255, 255, 0.25);
    }

    .btn-secondary {
      margin-left: 10px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-section {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 20px;
      flex-wrap: wrap;
    }
  </style>
</head>

<body>

  <!-- VIDEO BACKGROUND -->
  <div class="video-bg-container">
    <video class="bg-video" autoplay muted loop>
      <source src="graphics/video2.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>
  </div>

  <!-- CONTENT -->
  <div class="content-wrapper">
    <div class="logout-card">
      <h1>Logged Out</h1>
      <p>You have successfully signed out of your account.</p>

      <div class="btn-section">
        <a href="signin.php" class="btn">Log in again</a>
        <a href="landingpage.html" class="btn btn-secondary">Home</a>
      </div>
    </div>
  </div>

</body>
</html>