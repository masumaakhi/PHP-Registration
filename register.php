<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Registration</title>
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow-lg border-1 rounded-lg">
          <div class="card-body p-4">
            <h2 class="text-center mb-4 text-success">User Registration</h2>
            <form action="process.php" method="POST" autocomplete="off">  
              <!-- Full Name -->
              <div class="mb-3">
                <label for="fullname" class="form-label">Full Name:</label>
                <input type="text" class="form-control rounded-pill" 
                       name="fullname" id="fullname" required autocomplete="off">
              </div>
              <!-- Email -->
              <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" class="form-control rounded-pill" 
                       name="email" id="email" required autocomplete="new-email">
              </div>
              <!-- Password -->
              <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" class="form-control rounded-pill" 
                       name="password" id="password" required autocomplete="new-password">
              </div>
              <!-- Submit Button -->
              <div class="d-grid">
                <button type="submit" class="btn btn-danger btn-lg rounded-pill">Register</button>
              </div>    
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
