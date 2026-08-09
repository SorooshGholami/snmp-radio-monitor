<?php 
// (A) GENERATE CSRF TOKEN (RANDOM STRING INTO SESSION)
session_start();
 
// (A1) FOR PHP 5
// CREDITS : https://www.thecodedeveloper.com/generate-random-alphanumeric-string-with-php/
// $length = 32;
// $_SESSION['token'] = substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, $length);
 
// (A2) FOR PHP 7
// CREDITS : https://stackoverflow.com/questions/6287903/how-to-properly-add-csrf-token-using-php
$_SESSION['token'] = bin2hex(random_bytes(32));
 
// (A3) TOKEN EXPIRY
$_SESSION['token-expire'] = time() + 120; // 2 minutes = 120 secs
 
// (B) EMBED TOKEN INTO FORM ?>

<!DOCTYPE html>
<html>
<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">

	</head>
<style>
html {
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #2d3436;
background-image: linear-gradient( 89.4deg,  rgba(16,136,221,1) 1.2%, rgba(37,11,142,1) 51.5%, rgba(9,17,58,1) 95.7% );
  }

#btn {
  background: MediumBlue ;
  height: 50px;
  min-width: 250px;
  border: none;
  border-radius: 10px;
  color: snow;
  font-size: 40px;
  font-family: 'Cookie', cursive;
  position: absolute;
  transition: 1s;
  -webkit-tap-highlight-color: transparent;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  padding-top: 5px;
  left:825px;
  top:400px
}

#btn #circle {
  width: 5px;
  height: 5px;
  background: transparent;
  border-radius: 50%;
  position: absolute;
  top: 0;
  left: 50%;
  overflow: hidden;
  transition: 500ms;
}

.noselect {
  -webkit-touch-callout: none;
    -webkit-user-select: none;
     -khtml-user-select: none;
       -moz-user-select: none;
        -ms-user-select: none;
            user-select: none;
}

#btn:hover {
  background: transparent;
}

#btn:hover #circle {
  height: 50px;
  width: 248px;
  left: 0;
  border-radius: 0;
  border-bottom: 2px solid #eee;
}
}
.input {
	position: relative;
	z-index: 1;
	display: inline-block;
	margin: 1em;
	max-width: 400px;
	width: calc(100% - 2em);
	vertical-align: top;
}

.input__field {
	position: relative;
	display: block;
	float: right;
	padding: 0.8em;
	width: 60%;
	border: none;
	border-radius: 0;
	background: #f0f0f0;
	color: #aaa;
	font-weight: 400;
	font-family: "Avenir Next", "Helvetica Neue", Helvetica, Arial, sans-serif;
	-webkit-appearance: none; /* for box shadows to show on iOS */
}

.input__field:focus {
	outline: none;
}

.input__label {
	display: inline-block;
	float: right;
	padding: 0 1em;
	width: 40%;
	color: #6a7989;
	font-weight: bold;
	font-size: 70.25%;
	-webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
	-webkit-touch-callout: none;
	-webkit-user-select: none;
	-khtml-user-select: none;
	-moz-user-select: none;
	-ms-user-select: none;
	user-select: none;
}

.input__label-content {
	position: relative;
	display: block;
	padding: 1.6em 0;
	width: 100%;
}

.graphic {
	position: absolute;
	top: 0;
	left: 0;
	fill: none;
}

.icon {
	color: #ddd;
	font-size: 150%;
}

/* Individual styles */

/* Ruri */
.input__field--ruri {
	width: 100%;
	background: transparent;
	padding: 0.5em 0;
	margin-bottom: 2em;
	color: Turquoise;
	font-size: 23px;
  font-family: "Times New Roman", Times, serif;
}

.input__label--ruri {
	width: 100%;
	position: absolute;
	text-align: left;
	font-size: 1em;
	padding: 10px 0 5px;
	pointer-events: none;
}

.input__label--ruri::after {
	content: '';
	position: absolute;
	width: 100%;
	height: 7px;
	 background-image:
    linear-gradient(
      to right,
      DodgerBlue
, #6dd5ed
    );
	left: 0;
	top: 100%;
	-webkit-transform-origin: 50% 100%;
	transform-origin: 50% 100%;
	-webkit-transition: -webkit-transform 0.3s, background-color 0.3s;
	transition: transform 0.3s, background-color 0.3s;
}

.input__label-content--ruri {
	padding: 0;
	-webkit-transform-origin: 0 0;
	transform-origin: 0 0;
	-webkit-transition: -webkit-transform 0.3s, color 0.3s;
	transition: transform 0.3s, color 0.3s;
}

.input__field--ruri:focus + .input__label--ruri::after,
.input--filled .input__label--ruri::after {
	background:SpringGreen;
	-webkit-transform: scale3d(1, 0.25, 1);
	transform: scale3d(1, 0.25, 1);
}

.input__field--ruri:focus + .input__label--ruri .input__label-content--ruri,
.input--filled .input__label--ruri .input__label-content--ruri {
	color: #a3d39c;
	-webkit-transform: translate3d(0, 2em, 0) scale3d(0.655, 0.655, 1);
	transform: translate3d(0, 2em, 0) scale3d(0.655, 0.655, 1);
}

.input1 {
position: absolute;
left: 750px;
top: 314px;
width: 400px;
}
.input2 {
position: absolute;
left: 750px;
top: 225px;
width: 400px;

}

#toptext {
  color:CornflowerBlue;
  position:absolute;
  left: 835px;
  top:90px;
    font-family: sans-serif;
	  font-size: 47px;
}
#show_password {

	position: absolute;
	left: 365px;
	top:10px;
	font-size: 20px;
	color: red;
	z-index: 1;

}
.progress {
width: 400px;
}

@media (min-width: 320px) and (max-width: 400px) {
	#toptext{
	position: absolute;
	left: 95px;
	top:30px;
  font-size: 36px;

  }
  .input1{
	position: absolute;
	left: 30px;
	top:210px;
	width: 310px;
  }
  .input2{
	position: absolute;
	left: 30px;
	top:130px;
    width: 310px;

  }
   #btn{
	position: absolute;
	left: 60px;
	top:290px;
  }
	#show_password {
		position: absolute;
		left: 275px;
		top:10px;
		font-size: 15px;
		z-index: 1;

	}
	.progress {
	width: 310px;
	}
}
@media (min-width: 401px) and (max-width: 480px) {

#toptext{
	position: absolute;
	left: 130px;
	top:10px;
  font-size: 36px;

  }
  .input1{
	position: absolute;
	left: 55px;
	top: 180px;
	width: 335px;
  }
  .input2{
	position: absolute;
	left: 55px;
	top: 100px;
  width: 335px;

  }
   #btn{
	position: absolute;
	left: 100px;
	top:265px;
  }
	#show_password {
		position: absolute;
		left: 305px;
		top:10px;
		font-size: 15px;
		z-index: 1;
	}
	.progress {
	width: 335px;
	}
}
@media (min-width: 481px) and (max-width: 650px) and (orientation: landscape) {
#toptext{
	position: absolute;
	left: 235px;
	top:10px;
    font-size: 36px;

  }
  .input1{
	position: absolute;
	left: 120px;
	top: 180px;
	width: 380px;
  }
  .input2{
	position: absolute;
	left: 120px;
	top: 100px;
    width: 380px;

  }
   #btn{
	position: absolute;
	left: 200px;
	top:265px;
  }
	#show_password {
		position: absolute;
		left: 350px;
		top:10px;
		font-size: 15px;
		z-index: 1;
	}
	.progress {
	width: 380px;
	}
}
@media (min-width: 651px) and (max-width: 700px) and (orientation: landscape) {
#toptext{
	position: absolute;
	left: 250px;
	top:10px;
  font-size: 36px;

  }
  .input1{
	position: absolute;
	left: 140px;
	top: 180px;
	width: 380px;
  }
  .input2{
	position: absolute;
	left: 140px;
	top: 100px;
    width: 380px;

  }
   #btn{
	position: absolute;
	left: 215px;
	top:265px;
  }
	#show_password {
		position: absolute;
		left: 340px;
		top:10px;
		font-size: 15px;
		z-index: 1;
	}
	.progress {
	width: 380px;
	}
}
@media (min-width: 701px) and (max-width: 767px) and (orientation: landscape) {
#toptext{
	position: absolute;
	left: 290px;
	top:10px;
  font-size: 36px;

  }
  .input1{
	position: absolute;
	left: 180px;
	top: 180px;
	width: 380px;
  }
  .input2{
	position: absolute;
	left: 180px;
	top: 100px;
    width: 380px;

  }
   #btn{
	position: absolute;
	left: 260px;
	top:265px;
  }
	#show_password {
		position: absolute;
		left: 340px;
		top:10px;
		font-size: 15px;
		z-index: 1;
	}
	.progress {
	width: 380px;
	}
}


@media (min-width: 768px) and (max-width: 800px) {
#toptext{
	position: absolute;
	left: 320px;
	top:10px;
  font-size: 38px;

  }
  .input1{
	position: absolute;
	left: 200px;
	top: 180px;
	width: 420px;
  }
  .input2{
	position: absolute;
	left: 200px;
	top: 100px;
  width: 420px;

  }
   #btn{
	position: absolute;
	left: 290px;
	top:265px;
  }
	.progress {
	width: 420px;
	}
}
@media (min-width: 801px) and (max-width: 880px) {
	#toptext{
		position: absolute;
		left: 330px;
		top:10px;
	  font-size: 38px;

	  }
	  .input1{
		position: absolute;
		left: 210px;
		top: 180px;
		width: 420px;
	  }
	  .input2{
		position: absolute;
		left: 210px;
		top: 100px;
	  width: 420px;

	  }
	   #btn{
		position: absolute;
		left: 300px;
		top:265px;
	  }
		#show_password {
			position: absolute;
			left: 380px;
			top:10px;
			font-size: 15px;
			z-index: 1;
		}
		.progress {
		width: 420px;
		}

}

@media (min-width: 881px) and (max-width: 1024px) {
	#toptext{
		position: absolute;
		left: 430px;
		top:10px;
	  font-size: 38px;

	  }
	  .input1{
		position: absolute;
		left: 310px;
		top: 180px;
		width: 420px;
	  }
	  .input2{
		position: absolute;
		left: 310px;
		top: 100px;
	  width: 420px;

	  }
	   #btn{
		position: absolute;
		left: 397px;
		top:265px;
	  }
		.progress {
		width: 420px;
		}
}

@media (min-width: 1025px) and (max-width: 1199px) and (orientation: landscape) {
	#toptext{
		position: absolute;
		left: 470px;
		top: 10px;
	  font-size: 38px;

	  }
	  .input1{
		position: absolute;
		left: 340px;
		top: 180px;
		width: 420px;
	  }
	  .input2{
		position: absolute;
		left: 340px;
		top: 100px;
	    width: 420px;

	  }
	   #btn{
		position: absolute;
		left: 440px;
		top:265px;
	  }
		.progress {
		width: 420px;
		}
	}


@media (min-width: 1200px) and (max-width: 1300px) and (orientation: landscape) {
	#toptext{
		position: absolute;
		left: 550px;
		top:10px;
		font-size: 38px;

		}
		.input1{
		position: absolute;
		left: 430px;
		top: 180px;
		width: 420px;
		}
		.input2{
		position: absolute;
		left: 430px;
		top: 100px;
		width: 420px;

		}
		 #btn{
		position: absolute;
		left: 525px;
		top:265px;
		}
		.progress {
		width: 420px;
		}

}
@media (min-width: 1301px) and (max-width: 1800px) and (orientation: landscape) {
	#toptext{
		position: absolute;
		left: 610px;
		top:10px;
		font-size: 38px;

		}
		.input1{
		position: absolute;
		left: 480px;
		top: 180px;
		width: 420px;
		}
		.input2{
		position: absolute;
		left: 480px;
		top: 100px;
		width: 420px;

		}
		 #btn{
		position: absolute;
		left: 580px;
		top:265px;
		}
		.progress {
		width: 420px;
		}

}

@media (min-width: 851px) and (max-width: 950px) and (orientation: landscape) {

	#toptext{
		position: absolute;
		left: 370px;
		top:10px;
		font-size: 38px;

		}
		.input1{
		position: absolute;
		left: 250px;
		top: 180px;
		width: 420px;
		}
		.input2{
		position: absolute;
		left: 250px;
		top: 100px;
		width: 420px;

		}
		 #btn{
		position: absolute;
		left: 345px;
		top:265px;
		}
		#show_password {
			position: absolute;
			left: 380px;
			top:10px;
			font-size: 15px;
			z-index: 1;
		}
		.progress {
		width: 420px;
		}

}

.col {
	position: absolute;
	left: -15px;
	top:46.4px;


}
#passwordHelpBlock {

	position: absolute;
	left: 0px;
	top:175px;
}



</style>
</head>
<body>
<link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
<form class="needs-validation" id="form1" action="authenticate.php" method="post">
<a href="javascript:;" onclick="document.getElementById('form1').submit();"><div id="btn"><span class="noselect">Login</span><div id="circle"></div></div></a>

<div class="container">
			<header class="codrops-header">
				<div class="codrops-links">

			<section class="content bgcolor-4">

            <div class="input1">
            <span class="input input--ruri">
							<span toggle="#password-field" id="show_password" class="fa fa-fw fa-eye field_icon toggle-password"></span>
             					<input type="hidden" name="token" value="<?=$_SESSION['token']?>"/>
					<input name="password" class="input__field input__field--ruri" type="password" id="validationPassword" name="password" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@_])[A-Za-z\d@_]{8,15}$" minlength="8" maxlength="15" required>
					<label class="input__label input__label--ruri" for="input-26 validationPassword">
						<span class="input__label-content input__label-content--ruri">Password</span>

					</label>
				</span>

				<div class="form-group">
<div class="col">
	<div  class="progress" style="height: 5px;">
	<div id="progressbar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 10%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
	</div>
	</div>
			</div>
		</div>
        <small id="passwordHelpBlock" class="form-text text-muted">
					Your password must be 8-15 characters long,  must contain special characters "@and_", numbers, lower and upper letters only.
		</small>

				<div id="feedbackin" class="valid-feedback">
					Strong Password!
				</div>
				<div id="feedbackirn" class="invalid-feedback">
					Atlead 8 characters,
					Number, special character
					Caplital Letter and Small letters
				</div>
				</div>
      </div>

                </div>

 <div class="input2">
				<span class="input input--ruri">
					<input name="username" class="input__field input__field--ruri" type="text" id="input-27" minlength="8" maxlength="15" autocomplete="username" required />
					<label class="input__label input__label--ruri" for="input-27">
						<span class="input__label-content input__label-content--ruri">Username</span>
					</label>
				</span>
				</div>
			</section>
		</div><!-- /container -->
		</form>
        <h1 id="toptext">Login Page</h1>

<script>
(function() {
  'use strict';
  window.addEventListener('load', function() {
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.getElementsByClassName('needs-validation');
    // Loop over them and prevent submission
    var validation = Array.prototype.filter.call(forms, function(form) {
      // making sure password enters the right characters
		form.validationPassword.addEventListener('keypress', function(event){
			console.log("keypress");
			console.log("event.which: " + event.which);
			var checkx = true;
			var chr = String.fromCharCode(event.which);
			console.log("char: " + chr);


			var matchedCase = new Array();
			matchedCase.push("[!@#$%&*_?]"); // Special Charector
			matchedCase.push("[A-Z]");      // Uppercase Alpabates
			matchedCase.push("[0-9]");      // Numbers
			matchedCase.push("[a-z]");

			for (var i = 0; i < matchedCase.length; i++) {
				if (new RegExp(matchedCase[i]).test(chr)) {
					console.log("checkx: is true");
					checkx = false;
				}
			}

      if(form.validationPassword.value.length >= 15)
        checkx = true;

			if ( checkx ) {
                event.preventDefault();
              	event.stopPropagation();
          	}

		});

    //Validate Password to have more than 8 Characters and A capital Letter, small letter, number and special character
		// Create an array and push all possible values that you want in password
		var matchedCase = new Array();
		matchedCase.push("[$@$$!%*#?&_]"); // Special Charector
		matchedCase.push("[A-Z]");      // Uppercase Alpabates
		matchedCase.push("[0-9]");      // Numbers
		matchedCase.push("[a-z]");     // Lowercase Alphabates


		form.validationPassword.addEventListener('keyup', function(){

		var messageCase = new Array();
		messageCase.push(" Special Charector"); // Special Charector
		messageCase.push(" Upper Case");      // Uppercase Alpabates
		messageCase.push(" Numbers");      // Numbers
		messageCase.push(" Lower Case");     // Lowercase Alphabates

		var ctr = 0;
		var rti = "";
		for (var i = 0; i < matchedCase.length; i++) {
			if (new RegExp(matchedCase[i]).test(form.validationPassword.value)) {
				if(i == 0) messageCase.splice(messageCase.indexOf(" Special Charector"), 1);
				if(i == 1) messageCase.splice(messageCase.indexOf(" Upper Case"), 1);
				if(i == 2) messageCase.splice(messageCase.indexOf(" Numbers"), 1);
				if(i == 3) messageCase.splice(messageCase.indexOf(" Lower Case"), 1);
				ctr++;
				//console.log(ctr);
				//console.log(rti);
			}
		}


		//console.log(rti);
		// Display it
		var progressbar = 0;
		var strength = "";
		var bClass = "";
		switch (ctr) {
		case 0:
		case 1:
			strength = "Way too Weak";
			progressbar = 15;
			bClass = "bg-danger";
			break;
		case 2:
			strength = "Very Weak";
			progressbar = 25;
			bClass = "bg-danger";
			break;
		case 3:
			strength = "Weak";
			progressbar = 34;
			bClass = "bg-warning";
			break;
		case 4:
			strength = "Medium";
			progressbar = 75;
			bClass = "bg-warning";
			break;
		}

		if (strength == "Medium" && form.validationPassword.value.length >= 8 ) {
			strength = "Strong";
			bClass = "bg-success";
			form.validationPassword.setCustomValidity("");
		} else {
			form.validationPassword.setCustomValidity(strength);
		}

		var sometext = "";

		if(form.validationPassword.value.length < 8 ){
      var lengthI = 8 - form.validationPassword.value.length;
			sometext += ` ${lengthI} more Characters, `;
		}

		sometext += messageCase;
		console.log(sometext);

		console.log(sometext);

		if(sometext){
			sometext = " You Need" + sometext;
		}


		$("#feedbackin, #feedbackirn").text(strength + sometext);
		$("#progressbar").removeClass( "bg-danger bg-warning bg-success" ).addClass(bClass);
		var plength = form.validationPassword.value.length ;
		if(plength > 0) progressbar += ((plength - 0) * 1.75) ;
		//console.log("plength: " + plength);
		var  percentage = progressbar + "%";
		form.validationPassword.parentNode.classList.add('was-validated');
		//console.log("pacentage: " + percentage);
		$("#progressbar").width( percentage );

				if(form.validationPassword.checkValidity() === true){
					form.verifyPassword.disabled = false;
				} else {
					form.verifyPassword.disabled = true;
				}



    });



    });
  }, false);
})();
$(document).ready(function () {
            $("input").keydown(function (event) {
                if (event.keyCode == 32) {
                    event.preventDefault();
                }
            });
        });
				$(function(){
      $('input').keyup(function(){
        var input_val = $(this).val();
        var inputRGEX = /^[a-zA-Z0-9@_]*$/;
        var inputResult = inputRGEX.test(input_val);
          if(!(inputResult))
          {
            this.value = this.value.replace(/[^a-z0-9\s]/gi, '');
          }
       });
    });
		$(document).ready(function(){
 $('#show_password').on('click', function(){
  var passwordField = $('#validationPassword');
  var passwordFieldType = passwordField.attr('type');
  if(passwordField.val() != '')
  {
   if(passwordFieldType == 'password')
   {
    passwordField.attr('type', 'text');
    $(this).text('Hide');
   }
   else
   {
    passwordField.attr('type', 'password');
    $(this).text('Show');
   }
  }
  else
  {
   alert("Please Enter Password");
  }
 });
});
$(document).ready(function(){
   $('input').on("cut copy paste",function(e) {
      e.preventDefault();
   });
});

</script>


</body>
</html>
