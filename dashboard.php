<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<title>Daddy D's</title>

	<link rel="icon" type="image/x-icon" href="http://localhost/integrative2/assets/images/ic.ico">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">


	<link rel="stylesheet" href="http://localhost/integrative2/assets/css/style.css">
</head>

<body>





	<header class="header">

		<section class="flex">
			<strong>

				<a href="#Home" class="Logo">

					<img src="http://localhost/integrative2/assets/images/logo7.png" alt="">
					<H3>Daddy D's</H3>

				</a>

			</strong>

			<nav class="navbar">
				<a href="#home">Home</a>
				<a href="#about">About</a>
				<a href="#menu">Specialty</a>
				<a href="#team">Barista's</a>
				<a href="#contact" id="reservelink" style="display: none;">Reserve Now</a>


				<button class="button" id="open">Login</button>
				<button class="button" id="logout">Logout</button>
			</nav>

			<div id="menu-btn" class="fas fa-bars"></div>

		</section>

	</header>


	<div class="home-bg">

		<section class="home" id="home">

			<div class="content">
				<h3>Coffee Point</h3>
				<p>It doesn’t matter where you’re from – or how you feel… There’s always peace in a strong cup of
					coffee.</p>
				<a href="#about" class="btn">About Us</a>
			</div>
			<div class="form-container">
				<i class="fas fa-times close"></i>

				<div class="form login-form">
					<form action="login.php" method="post">
						<h2>Login</h2>


						<div class="input-box">
							<input type="text" name="username" placeholder="Enter your username" required />

						</div>
						<div class="input-box">
							<input type="password" name="password" placeholder="Enter your password" required />

						</div>


						<button class="button">Login Now</button>

						<div class="login-signup">Don't have an account? <a href="#" id="signup">Signup</a></div>
					</form>
				</div>


				<div class="form signup-form">
					<form action="signup.php" method="post" onsubmit="return validateForm()">
						<h2>Signup</h2>

						<div class="input-box">
							<input type="text" name="username" placeholder="Create username" required />
						</div>

						<div class="input-box">

							<input type="password" name="password" id="password" placeholder="Create password"
								required />

						</div>

						<div class="input-box">
							<input type="text" name="fullname" placeholder="Full Name" required />
						</div>

						<div class="input-box">
							<input type="number" name="contactnumber" placeholder="Contact Number" required />
						</div>

						<div class="input-box">
							<input type="text" name="date" required class="box" placeholder="Date created this account"
								required onfocus="(this.type = 'date')">
						</div>

						<button class="button">Signup Now</button>

						<div class="login-signup">Already have an account? <a href="#" id="login">Login</a></div>


					</form>
				</div>
			</div>

		</section>


	</div>


	<section class="about" id=about>

		<div class="image">
			<img src="http://localhost/integrative2/assets/images/bg2.png" alt="">
		</div>

		<div class="content">
			<h3>Coffee is a kind of magic you can drink.</h3>
			<p>the smell of fresh-made coffee is one of the greatest inventions.</p>
			<a href="#menu" class="btn">Our Specialty</a>
		</div>

	</section>




	<section class="facility">

		<div class="heading">
			<img src="http://localhost/integrative2/assets/images/logo7.png" alt="">
			<h3>Our Facility Offers The Best</h3>
		</div>

		<div class="box-container">

			<div class="box">
				<img src="http://localhost/integrative2/assets/images/cup.png" alt="">
				<h3>VARIETIES OF COFFEE</h3>
				<p>Americano,
					Cappuccino,
					Espresso,
					Latte,
					Macchiato,
					Mocha,
					Frappuccino And Frappe,
					Iced Coffee,
					Iced Latte,
					Kopiko,
					Nescafe 3 in 1 .
				</p>
			</div>


			<div class="box">
				<img src="http://localhost/integrative2/assets/images/bean.png" alt="">
				<h3>FRESHLY BREWED COFFEE </h3>
				<p>Arabica,
					Robusta,
					Liberica .

				</p>
			</div>


			<div class="box">
				<img src="http://localhost/integrative2/assets/images/bread.png" alt="">
				<h3>BREAD AND PASTRIES</h3>
				<p>Croissant,
					BlueBerry CheeseCake,
					Muffins,
					Krispy Kreme Glazed Doughnut,
					Tarts,
					Specialty Bread,
					French Toast,
					Cake,
					Garlic Bread .
				</p>
			</div>


			<div class="box">
				<img src="http://localhost/integrative2/assets/images/books.png" alt="">
				<h3>BOOKS TO READ</h3>
				<p>Adventure,
					Thriller,
					Fantasy,
					Mystery,
					Romance .
				</p>
			</div>

		</div>
	</section>


	<section class="menu" id="menu">
		<div class="heading">
			<img src="http://localhost/integrative2/assets/images/logo7.png" alt="">
			<h3>Specialty Menu's</h3>
		</div>

		<div class="box-container">

			<div class="box">

				<img src="http://localhost/integrative2/assets/images/cappucino.png" alt="">
				<h3>Cappucino</h3>

			</div>

			<div class="box">

				<img src="http://localhost/integrative2/assets/images/espresso.png" alt="">
				<h3>Espresso</h3>

			</div>

			<div class="box">

				<img src="http://localhost/integrative2/assets/images/black.png" alt="">
				<h3>Americano</h3>

			</div>

			<div class="box">

				<img src="http://localhost/integrative2/assets/images/garlic.png" alt="">
				<h3>Garlic Bread</h3>

			</div>

			<div class="box">

				<img src="http://localhost/integrative2/assets/images/blueberry.png" alt="">
				<h3>Blueberry Cheesecake</h3>

			</div>

			<div class="box">

				<img src="http://localhost/integrative2/assets/images/muffin.png" alt="">
				<h3>Chocolate Chip Muffin</h3>

			</div>
		</div>

	</section>


	<section class="team" id="team">

		<div class="heading">
			<img src="http://localhost/integrative2/assets/images/logo7.png" alt="">
			<h3>Meet our Barista's</h3>
		</div>

		<div class="box-container">

			<div class="box">
				<img src="" alt="">
				<h3></h3>
			</div>

			<div class="box">

				<img src="http://localhost/integrative2/assets/images/" alt="">
				<h3></h3>
				<p></p>
			</div>


			<div class="box">
				<img src="" alt="">
				<h3></h3>
			</div>


			<div class="box">
				<img src="http://localhost/integrative2/assets/images/jobp3.png" alt="">
				<h3>Job Ballocanag</h3>
				<p>Member</p>
			</div>

			<div class="box">
				<img src="http://localhost/integrative2/assets/images/" alt="">
				<h3></h3>
				<p></p>
			</div>

			<div class="box">
				<img src="http://localhost/integrative2/assets/images/dgp5.png" alt="">
				<h3>Danie Sapdaan</h3>
				<p>Member</p>
			</div>

		</div>
	</section>


	<section class="contact" id="contact">
		<div class="heading">
			<img src="http://localhost/integrative2/assets/images/logo7.png" alt="">
			<h3>Reservation</h3>
		</div>

		<div class="row">
			<div class="slider">
				<input type="radio" name="slide" id="slide-1" checked>
				<input type="radio" name="slide" id="slide-2">
				<input type="radio" name="slide" id="slide-3">

				<div class="slides">
					<div class="slide slide-1">
						<div class="slide-data">
							<h1>STUDY TABLE</h1>


						</div>
					</div>
					<div class="slide slide-2">
						<div class="slide-data">
							<h1>MEETING TABLE</h1>

						</div>
					</div>
					<div class="slide slide-3">
						<div class="slide-data">

							<h1>GROUP TABLE</h1>

						</div>
					</div>
				</div>

				<div class="arrows arrow-left">
					<label for="slide-3">
						<span><i class="fas fa-angle-left"></i></span>
					</label>
					<label for="slide-1">
						<span><i class="fas fa-angle-left"></i></span>
					</label>
					<label for="slide-2">
						<span><i class="fas fa-angle-left"></i></span>
					</label>
				</div>

				<div class="arrows arrow-right">
					<label for="slide-2">
						<span><i class="fas fa-angle-right"></i></span>
					</label>
					<label for="slide-3">
						<span><i class="fas fa-angle-right"></i></span>
					</label>
					<label for="slide-1">
						<span><i class="fas fa-angle-right"></i></span>
					</label>
				</div>

				<div class="dots">
					<label for="slide-1"></label>
					<label for="slide-2"></label>
					<label for="slide-3"></label>
				</div>
			</div>



			<form action="table.php" method="post" id="reservationform" style="display: none;">

				<h3>RESERVE A TABLE</h3>
				<input type="text" name="name" required class="box" maxlength="30" placeholder="Enter Your Name">

				<input type="number" name="number" required class="box" maxlength="30" placeholder="Enter Your Number"
					min="0" max="999999999">

				<input type="number" name="guest" required class="box" maxlength="30" placeholder="Number of guests"
					min="0" max="999">

				<select id="table" name="table" required class="box">
					<option value="Table">Select Table</option>
					<option value="Study">Study Table</option>
					<option value="Meeting">Meeting Table</option>
					<option value="Group">Group Table</option>
				</select>

				<input type="text" name="date" required class="box" placeholder="Date of reservation"
					onfocus="(this.type = 'date')">


				<input type="text" name="time" required class="box" placeholder="Time of reservation"
					onfocus="(this.type = 'time')">


				<input type="submit" name="send" value="send message" class="btn">

			</form>


		</div>


	</section>







	<section class="footer">
		<div class="box-container">
			<div class="box">
				<i class="fas fa-envelope"></i>
				<h3>email</h3>
				<p>Group07@gmail.com</p>
			</div>

			<div class="box">
				<i class="fas fa-clock"></i>
				<h3>opening hours</h3>
				<p>07:00am to 10:00pm</p>
			</div>

			<div class="box">
				<i class="fas fa-map-marker-alt"></i>
				<h3>location</h3>
				<p>vigan city, ilocos sur</p>
			</div>

			<div class="box">
				<i class="fas fa-phone"></i>
				<h3>contact number</h3>
				<p>+6969-696-9696</p>
			</div>


		</div>

		<div class="line"> Project Submitted By:
			<span>GROUP 7</span>
		</div>

	</section>







	<script src="http://localhost/integrative2/assets/js/script.js"></script>

</body>

</html>