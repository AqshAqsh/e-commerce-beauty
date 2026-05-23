<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Login Page</title>

<!-- Bootstrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Full page background */
body{
    font-family: Arial;
    background: linear-gradient(135deg, #e0e0e0, #ffffff);
    
}

/* Center card */
.login-card{
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
     
}

/* Title */
.login-card h3{
    font-weight: bold;
}

/* Inputs */
.login-card input{
    border-radius: 8px;
    padding: 10px;
}

/* Button */
.login-card button{
    border-radius: 8px;
    padding: 10px;
    font-weight: bold;
}

/* Remember + forgot row */
.options{
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
}

/* links */
.options a{
    text-decoration: none;
    color: #0d6efd;
}

.options a:hover{
    text-decoration: underline;
}
</style>
</head>

<body class="bg-light">
 <div id="header 2"></div>

  <script>
    fetch("header 2.html")
      .then(res => res.text())
      .then(data => {
        document.getElementById("header 2").innerHTML = data;
      });
  </script>

<div class="container">
    <div class="row justify-content-center align-items-center" style="height:100vh;">

        <div class="col-md-4">

            <div class="border p-4 bg-white rounded shadow text-center">

                <h3>WELCOME</h3>
                <p>Sign in to your account</p>

                <input type="email" class="form-control mb-3" placeholder="Email *">
                <input type="password" class="form-control mb-3" placeholder="Password *">

                <!-- Remember + Forgot -->
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    <a href="#" class="text-decoration-none">Forgot Password?</a>

                </div>

                <button class="btn btn-dark w-100 mb-3">LOGIN</button>

                <p>Don't have account? <a href="#">Sign Up</a></p>

            </div>

        </div>

    </div>
</div>
</script>
<div id="footer1"></div>

      <script>
        fetch("footer1.html")
          .then(res => res.text())
          .then(data => {
            document.getElementById("footer1").innerHTML = data;
          });
      </script>
</body>
</html>