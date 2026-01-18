<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Age Verification</title>
  <style>
    body {
      font-family: 'Poppins', Arial, sans-serif;
      background-color: #000;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      color: #fff;
    }

    .form-container {
      background: #111;
      border: 2px solid #ffa31a;
      border-radius: 10px;
      box-shadow: 0 0 30px rgba(255, 163, 26, 0.4);
      padding: 40px 30px;
      width: 100%;
      max-width: 420px;
      text-align: center;
      animation: fadeIn 0.6s ease;
    }

    .logo {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 20px;
      letter-spacing: 1px;
    }

    .logo span {
      color: #ffa31a;
      background-color: #000;
      padding: 0 8px;
      border-radius: 5px;
    }

    h2 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 25px;
      color: #fff;
    }

    .radio-group {
      display: flex;
      justify-content: center;
      gap: 25px;
      margin-bottom: 30px;
    }

    .radio-group label {
      font-size: 18px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      color: #ddd;
      transition: 0.3s;
    }

    .radio-group label:hover {
      color: #ffa31a;
    }

    input[type="radio"] {
      accent-color: #ffa31a;
      transform: scale(1.2);
    }

    button {
      padding: 12px 25px;
      background-color: #ffa31a;
      color: #000;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      width: 100%;
      transition: all 0.3s ease;
      letter-spacing: 0.5px;
    }

    button:hover {
      background-color: #ffb944;
      box-shadow: 0 0 15px rgba(255, 163, 26, 0.5);
    }

    .error-message {
      color: #ff4d4d;
      font-size: 14px;
      margin-top: 15px;
      display: none;
    }

    footer {
      margin-top: 25px;
      font-size: 12px;
      color: #777;
    }

    footer a {
      color: #ffa31a;
      text-decoration: none;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }
  </style>
</head>
<body>

  <div class="form-container">
    <div class="logo">AIMAZ<span>ON</span></div>
    <h2>Are You Over 18?</h2>

    <form id="age-form" action="" method="POST">
      <div class="radio-group">
        <label><input type="radio" name="age_verification" value="yes" required> Yes</label>
        <label><input type="radio" name="age_verification" value="no"> No</label>
      </div>

      <button type="submit">Continue</button>
      <p id="error-message" class="error-message">Please select an option.</p>
    </form>
  </div>

  <script>
    document.getElementById('age-form').addEventListener('submit', function(event) {
      event.preventDefault();
      const ageVerification = document.querySelector('input[name="age_verification"]:checked');
      const errorMessage = document.getElementById('error-message');

      if (!ageVerification) {
        errorMessage.style.display = 'block';
      } else {
        errorMessage.style.display = 'none';
        const ageResponse = ageVerification.value;

        if (ageResponse === 'yes') {
          window.location.href = 'Aimazon_Landing_Page.php'; // over 18
        } else {
          window.location.href = 'https://www.google.com/'; // under 18
        }
      }
    });
  </script>

</body>
</html>
