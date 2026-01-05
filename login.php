<!doctype HTML>
<html>
<head>
    <title>Admin</title>

<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<style>
      body {
        padding-top: 100px;
      }
		</style>
</head>
<body>
<div class="container">
    <div class="row">
		<div class="col-md-6 col-md-offset-3">
			<div class="panel panel-default">
				<div class="panel-body"> 
				<center><h2 style="text-muted"><b>Login Admin</b></h2></center>
				
			<form method="POST" action="proses_login.php">
            <div class="form-group">
                <label>Username</label>
                <input type="text" 
                       name="username" 
                       class="form-control" 
                       placeholder="Masukkan username"
                       required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" 
                       name="password" 
                       class="form-control" 
                       placeholder="Masukkan password"
                       required>
            </div>
				<input type="submit" name="kirim" value="Login" class="btn btn-info">
                <input type="reset" name="kosongkan" value="Reset" class="btn btn-danger">
                <a href="index.php"><span class="glyphicon glyphicon-home pull-right"> Home</span> </a>
         
            </form>

			</div>		
			</div>
		</div>
    </div>
</div>

<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

</body>
</html>