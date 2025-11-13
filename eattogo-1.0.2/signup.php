<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up - Eat To Go</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      position: relative; /* Needed for pseudo-element positioning */
      overflow: hidden; /* Hide overflow from blur */
    }

    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("images/bg2.jpg") no-repeat center center fixed;
      background-size: cover;
      filter: blur(8px); /* Adjust blur intensity as needed */
      z-index: -1; /* Place behind content */
    }

    body::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.4); /* Darken effect */
      z-index: -1; /* Place behind content, above blurred image */
    }

    .signup-container {
      position: relative;
      z-index: 1; /* Ensure container is above the blurred background */
      width: clamp(320px, 92%, 560px);
      padding: 34px;
      border-radius: 16px;
      color: #fff;
      text-align: left;
      background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.03));
      border: 1px solid rgba(255,255,255,0.16);
      backdrop-filter: blur(18px) saturate(140%);
      box-shadow: 0 8px 24px rgba(0,0,0,0.4);
    }

    h2 {
      text-align: center;
      margin-bottom: 18px;
      font-size: 1.6rem;
      color: #ffd166;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .name-fields {
      display: flex;
      gap: 10px;
    }

    .name-fields input {
      width: 100%;
    }

    input, select {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid rgba(255,255,255,0.08);
      background: rgba(0,0,0,0.18);
      color: #fff;
      font-size: 1rem;
      box-sizing: border-box;
      outline: none;
      transition: border-color 0.2s ease, background 0.2s ease;
    }

    input::placeholder, select option[disabled] {
      color: rgba(255,255,255,0.6);
    }

    input:focus, select:focus {
      border-color: rgba(255,209,102,0.6);
      background: rgba(0,0,0,0.25);
    }

    .select-wrapper {
      position: relative;
      width: 100%;
    }

    .select-wrapper::after {
      content: '';
      position: absolute;
      right: 20px;
      top: 50%;
      transform: translateY(-50%) rotate(45deg);
      width: 8px;
      height: 8px;
      border-right: 1.5px solid rgba(255,209,102,0.8);
      border-bottom: 1.5px solid rgba(255,209,102,0.8);
      pointer-events: none;
      transition: transform 0.3s ease;
    }

    select {
      appearance: none;
      padding-right: 36px;
      cursor: pointer;
    }

    .select-wrapper.active::after {
      transform: translateY(-50%) rotate(-135deg);
    }

    label {
      font-size: 0.9rem;
      color: #fff;
      margin-top: 8px;
    }

    .dob {
      display: flex;
      gap: 10px;
      margin-bottom: 10px;
    }

    .password-toggle {
      position: absolute;
      right: 50px;
      top: 41%;
      transform: translateY(-50%);
      cursor: pointer;
      color: rgba(255,255,255,0.6);
      transition: color 0.2s ease;
    }

    .password-toggle:hover {
      color: #FFCE1B;
    }

    button {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      border-radius: 999px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      border: none;
      background: linear-gradient(90deg, rgba(255,209,102,0.98), rgba(255,180,55,0.95));
      color: #2a2a2a;
      transition: transform 0.2s ease;
    }

    button:hover {
      transform: translateY(-2px);
    }

    .back-button {
      position: absolute;
      top: 20px;
      left: 20px;
      background: none;
      border: none;
      color: #ffd166;
      cursor: pointer;
      padding: 8px;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: color 0.2s ease;
    }

    .back-button:hover {
      color: #fff;
    }

    a {
      display: block;
      text-align: center;
      margin-top: 12px;
      color: rgba(255,255,255,0.9);
      text-decoration: none;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <button type="button" class="back-button" onclick="window.location.href='home.php'">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
    </button>
    <h2>Sign Up</h2>
    <form action="signup_process.php" method="POST">
      <div class="name-fields">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
      </div>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" id="password" placeholder="Password" required>
      <span class="password-toggle" id="passwordToggle">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.09 18.09 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
          <line x1="1" y1="1" x2="23" y2="23"></line>
        </svg>
      </span>
      <input type="tel" name="contact_number" placeholder="Contact Number (+63)" maxlength="10" pattern="[0-9]{10}" title="Please enter exactly 10 digits" required>

      <div class="select-wrapper" id="specialStatusWrapper">
        <select name="special_status" required>
          <option value="">Special Status</option>
          <option>None</option>
          <option>PWD</option>
          <option>Senior Citizen</option>
          <option>Pregnant</option>
        </select>
      </div>

      <label>Date of Birth</label>
      <div class="dob">
        <div class="select-wrapper">
          <select name="month" id="month" required>
            <option value="">Month</option>
          </select>
        </div>
        <div class="select-wrapper">
          <select name="day" id="day" required>
            <option value="">Day</option>
          </select>
        </div>
        <div class="select-wrapper">
          <select name="year" id="year" required>
            <option value="">Year</option>
          </select>
        </div>
      </div>

      <button type="submit">Sign Up</button>
    </form>
    <a href="login.php">Already have an account? Log in</a>
  </div>

  <script>
    const selectWrapperSpecial = document.getElementById('specialStatusWrapper');
    const selectElementSpecial = selectWrapperSpecial.querySelector('select');

    selectElementSpecial.addEventListener('focus', () => {
      selectWrapperSpecial.classList.add('active');
    });

    selectElementSpecial.addEventListener('blur', () => {
      selectWrapperSpecial.classList.remove('active');
    });

    // Date of Birth dropdowns
    const monthSelect = document.getElementById('month');
    const daySelect = document.getElementById('day');
    const yearSelect = document.getElementById('year');

    // Populate months
    const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    months.forEach((month, index) => {
      const option = document.createElement('option');
      option.value = index + 1;
      option.textContent = month;
      monthSelect.appendChild(option);
    });

    // Populate days
    for (let i = 1; i <= 31; i++) {
      const option = document.createElement('option');
      option.value = i;
      option.textContent = i;
      daySelect.appendChild(option);
    }

    // Populate years (e.g., from 1900 to current year)
    const currentYear = new Date().getFullYear();
    for (let i = currentYear; i >= 1900; i--) {
      const option = document.createElement('option');
      option.value = i;
      option.textContent = i;
      yearSelect.appendChild(option);
    }

    // Password toggle functionality
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.getElementById('passwordToggle');

    passwordToggle.addEventListener('click', () => {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      // Toggle eye icon
      passwordToggle.innerHTML = type === 'password' ?
        `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.09 18.09 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
          <line x1="1" y1="1" x2="23" y2="23"></line>
        </svg>` :
        `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
          <circle cx="12" cy="12" r="3"></circle>
        </svg>`;
    });
  </script>
</body>
</html>
<?php include 'toast.php'; ?>
