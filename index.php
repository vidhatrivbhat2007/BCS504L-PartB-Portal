<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PESITM • Student Portal — Registration</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <a class="brand" href="index.php">PESITM • Student Portal</a>
    </div>
  </header>

  <main class="container">
    <section class="hero">
      <span class="eyebrow">Online Registration</span>
      <h1>Student Registration</h1>
      <p class="subtitle">Submit your details below to register for your session track and receive a styled confirmation summary.</p>
    </section>

    <div class="card">
      <form id="regForm" action="submit.php" method="POST" novalidate>
        <div class="form-grid">
          <div class="field">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" placeholder="e.g., Vidhathri V Bhat" required>
            <small class="error-msg" data-for="full_name"></small>
          </div>

          <div class="field">
            <label for="usn">USN</label>
            <input type="text" id="usn" name="usn" placeholder="e.g., 4PM24CS178" required>
            <small class="error-msg" data-for="usn"></small>
          </div>

          <div class="field">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="e.g., name@gmail.com" required>
            <small class="error-msg" data-for="email"></small>
          </div>

          <div class="field">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" required>
            <small class="error-msg" data-for="phone"></small>
          </div>

          <div class="field">
            <label for="semester">Semester</label>
            <select id="semester" name="semester" required>
              <option value="">Select semester</option>
              <option value="1st Semester">1st Semester</option>
              <option value="2nd Semester">2nd Semester</option>
              <option value="3rd Semester">3rd Semester</option>
              <option value="4th Semester">4th Semester</option>
              <option value="5th Semester">5th Semester</option>
              <option value="6th Semester">6th Semester</option>
              <option value="7th Semester">7th Semester</option>
              <option value="8th Semester">8th Semester</option>
            </select>
            <small class="error-msg" data-for="semester"></small>
          </div>

          <div class="field">
            <label for="track">Session Track</label>
            <select id="track" name="track" required>
              <option value="">Select a track</option>
              <option value="Web Technologies">Web Technologies</option>
              <option value="Artificial Intelligence">Artificial Intelligence</option>
              <option value="Cloud Computing">Cloud Computing</option>
              <option value="Cybersecurity">Cybersecurity</option>
            </select>
            <small class="error-msg" data-for="track"></small>
          </div>
        </div>

        <div class="field full">
          <label for="notes">Remarks (Optional)</label>
          <textarea id="notes" name="notes" rows="3" placeholder="Any topic interest or note..."></textarea>
          <small class="error-msg" data-for="notes"></small>
        </div>

        <div class="actions">
          <button type="submit" class="btn btn-primary">Submit Registration</button>
          <button type="reset" class="btn">Clear Form</button>
        </div>
      </form>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container">Vidhathri V Bhat • 4PM24CS178 • PESITM</div>
  </footer>

  <script src="js/validate.js"></script>
</body>
</html>