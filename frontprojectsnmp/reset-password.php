<?php
// We need to use sessions, so you should always start sessions using the below code.
session_start();
// If the user is not logged in redirect to the login page...
if (!isset($_SESSION['loggedin'])) {
	header('Location: index.php');
	exit;
}

//set csrf token
$_SESSION['token'] = bin2hex(random_bytes(32));
 
// (A3) TOKEN EXPIRY
$_SESSION['token-expire'] = time() + 120; // 2 minutes = 120 secs

?>

<!DOCTYPE html>
<html>
<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	</head>

<script>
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
       $('input').on("cut copy paste",function(e) {
          e.preventDefault();
       });
    });
</script>
<style>
body {
  background: linear-gradient(to right, #8e0e00, #1f1c18); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
  min-height: 100vh;
  margin: 0;
  display: -webkit-box;
  display: flex;
  -webkit-box-pack: center;
          justify-content: center;
  -webkit-box-align: center;
          align-items: center;

}
input {
  background: 0;
  color: AntiqueWhite;
  border: 0;
  outline: none;
  width: 80vw;
  max-width: 400px;
  font-size: 1.5em;
  -webkit-transition: padding 0.3s 0.2s ease;
  transition: padding 0.3s 0.2s ease;
  font-family: "Times New Roman", Times, serif;
}
input:focus {
  padding-bottom: 5px;
}
input:focus + .line:after {
  -webkit-transform: scaleX(1);
          transform: scaleX(1);
}
.field {
  position: relative;
}
.field .line {
  width: 100%;
  height: 3px;
  position: absolute;
  bottom: -8px;
  background: #bdc3c7;
}
.field .line:after {
  content: " ";
  position: absolute;
  float: right;
  width: 100%;
  height: 3px;
  -webkit-transform: scalex(0);
          transform: scalex(0);
  -webkit-transition: -webkit-transform 0.3s ease;
  transition: -webkit-transform 0.3s ease;
  transition: transform 0.3s ease;
  transition: transform 0.3s ease, -webkit-transform 0.3s ease;
  background: orange;
}
.glow-on-hover {
    width: 220px;
    height: 50px;
    border: none;
    outline: none;
    color: #fff;
    background: #111;
    cursor: pointer;
    position: relative;
    z-index: 0;
    border-radius: 10px;
}

.glow-on-hover:before {
    content: '';
    background: linear-gradient(45deg, #ff0000, #ff7300, #fffb00, #48ff00, #00ffd5, #002bff, #7a00ff, #ff00c8, #ff0000);
    position: absolute;
    top: -2px;
    left:-2px;
    background-size: 400%;
    z-index: -1;
    filter: blur(5px);
    width: calc(100% + 4px);
    height: calc(100% + 4px);
    animation: glowing 20s linear infinite;
    opacity: 0;
    transition: opacity .3s ease-in-out;
    border-radius: 10px;
}

.glow-on-hover:active {
    color: #000
}

.glow-on-hover:active:after {
    background: transparent;
}

.glow-on-hover:hover:before {
    opacity: 1;
}

.glow-on-hover:after {
    z-index: -1;
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: #111;
    left: 0;
    top: 0;
    border-radius: 10px;
}

@keyframes glowing {
    0% { background-position: 0 0; }
    50% { background-position: 400% 0; }
    100% { background-position: 0 0; }
}
#input1 {
  position:absolute;
  left:720px;
  top:150px;
}
#input2 {
  position:absolute;
  left:720px;
  top:250px;
}
#input3 {
  position:absolute;
  left:720px;
  top: 360px;
}
#toptext {
  color:gray;
  position:absolute;
  left: 700px;
  top: 0px;
  font-size: 50px;
}
#button {
  position:absolute;
  width:275px;
  left:783px;
  top: 435px;
  font-size: 20px;
  font-family: "Times New Roman", Times, serif;
}
@media (min-width: 320px) and (max-width: 400px) {
  #input1 {
    position:absolute;
    left:35px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:35px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:35px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 23px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:250px;
    position:absolute;
    left:56px;
    top: 340px;
    font-size: 20px;
  }
}
@media (min-width: 401px) and (max-width: 480px) {

  #input1 {
    position:absolute;
    left:35px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:35px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:35px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 40px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:270px;
    position:absolute;
    left:67px;
    top: 340px;
    font-size: 20px;

  }

}
@media (min-width: 481px) and (max-width: 650px) and (orientation: landscape) {
  #input1 {
    position:absolute;
    left:100px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:100px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:100px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 130px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:270px;
    position:absolute;
    left:160px;
    top: 340px;
    font-size: 20px;

  }
}
@media (min-width: 651px) and (max-width: 700px) and (orientation: landscape) {
  #input1 {
    position:absolute;
    left:130px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:130px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:130px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 160px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:290px;
    position:absolute;
    left:180px;
    top: 340px;
    font-size: 20px;

  }
}
@media (min-width: 701px) and (max-width: 767px) and (orientation: landscape) {
  #input1 {
    position:absolute;
    left:160px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:160px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:160px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 190px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:290px;
    position:absolute;
    left:210px;
    top: 340px;
    font-size: 20px;

  }
}
/*from now these are tablet breakpoint */
  @media (min-width: 768px) and (max-width: 1024px) {
    #input1 {
      position:absolute;
      left:225px;
      top:100px;
    }
    #input2 {
      position:absolute;
      left:225px;
      top:180px;
    }
    #input3 {
      position:absolute;
      left:225px;
      top: 267px;
    }
    #toptext {
      color:gray;
      position:absolute;
      left: 260px;
      top: 0px;
      font-size: 35px;
    }
    #button {
      width:310px;
      position:absolute;
      left:270px;
      top: 340px;
      font-size: 20px;

    }
}


@media (min-width: 1000px) and (max-width: 1400px){
  #input1 {
    position:absolute;
    left:310px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:310px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:310px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 345px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:310px;
    position:absolute;
    left:355px;
    top: 340px;
    font-size: 20px;

  }
}
@media (min-width: 1100px) and (max-width: 1199px) and (orientation: landscape) {
  #input1 {
    position:absolute;
    left:380px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:380px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:380px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 415px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:310px;
    position:absolute;
    left:430px;
    top: 340px;
    font-size: 20px;

  }
}
@media (min-width: 1200px) and (max-width: 1800px) and (orientation: landscape) {
  #input1 {
    position:absolute;
    left:470px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:470px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:470px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 505px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:310px;
    position:absolute;
    left:515px;
    top: 340px;
    font-size: 20px;

  }
}
@media (min-width: 775px) and (max-width: 850px) and (orientation: landscape) {
  #input1 {
    position:absolute;
    left:210px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:210px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:210px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 240px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:310px;
    position:absolute;
    left:255px;
    top: 340px;
    font-size: 20px;

  }
}
@media (min-width: 851px) and (max-width: 950px) and (orientation: landscape) {
  #input1 {
    position:absolute;
    left:240px;
    top:100px;
  }
  #input2 {
    position:absolute;
    left:240px;
    top:180px;
  }
  #input3 {
    position:absolute;
    left:240px;
    top: 267px;
  }
  #toptext {
    color:gray;
    position:absolute;
    left: 275px;
    top: 0px;
    font-size: 35px;
  }
  #button {
    width:310px;
    position:absolute;
    left:285px;
    top: 340px;
    font-size: 20px;

  }
  }

</style>
<body>

  <form id="form2" action="resetpass.php" method="post">
  <a href="javascript:;" onclick="document.getElementById('form2').submit();">
  <button id="button" class="glow-on-hover" type="button">Reset My Password</button>
  </a>
<div id="input1" class="field">
  <input name="previouspassword" type="password" placeholder="Current Password" maxlength="15" minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@_])[A-Za-z\d@_]{8,15}$" autocomplete="new-password" required/>
  <div class="line"></div>
</div>

<div id="input2" class="field">
  <input name="newpassword" type="password" placeholder="New Password" maxlength="15" minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@_])[A-Za-z\d@_]{8,15}$" required/>
  <div class="line"></div>
</div>
<div id="input3" class="field">
  <input name="confirmnewpassword" type="password" placeholder="Confirm New Password" maxlength="15" minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@_])[A-Za-z\d@_]{8,15}$" required/>
  <div class="line"></div>
</div>
<input type="hidden" name="token" value="<?=$_SESSION['token']?>"/>
</form>

<h1 id="toptext">Reset Password Page</h1>
</body>
</html>
