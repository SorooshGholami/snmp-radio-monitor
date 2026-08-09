<?php
// We need to use sessions, so you should always start sessions using the below code.
session_start();

// If the user is not logged in redirect to the login page...
if (!isset($_SESSION['loggedin'])) {
        header('Location: /frontprojectsnmp/index.php');
        exit;
}

?>

<html>
<head>
<style type="text/css">
#device {
    color: NavajoWhite;
    position:absolute;
    top:220px;
    left:910px;
    font-size:30px;
}
#ip {
    color: NavajoWhite;
    position:absolute;
    top:140px;
    left:895px;
    font-size:30px;
}
#Interface {
    color: NavajoWhite;
    position:relative;
    top:285px;
    left:905px;
    font-size:27px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    position:absolute;
    top:310px;
    left:905px;
    font-size:30px;
}
#portspeed {
    color: NavajoWhite;
    position:absolute;
    top:710px;
    left:930px;
    font-size:30px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    position:absolute;
    top:660px;
    left:890px;
    font-size:30px;
}

/* check box style */
@supports (-webkit-appearance: none) or (-moz-appearance: none) {
  input[type=checkbox],
input[type=radio] {
    --active: #275EFE;
    --active-inner: #fff;
    --focus: 2px rgba(39, 94, 254, .3);
    --border: #BBC1E1;
    --border-hover: #275EFE;
    --background: #fff;
    --disabled: #F6F8FF;
    --disabled-inner: #E1E6F9;
    -webkit-appearance: none;
    -moz-appearance: none;
    height: 21px;
    outline: none;
    display: inline-block;
    vertical-align: top;
    position: relative;
    margin: 0;
    cursor: pointer;
    border: 1px solid var(--bc, var(--border));
    background: var(--b, var(--background));
    transition: background 0.3s, border-color 0.3s, box-shadow 0.2s;
  }
  input[type=checkbox]:after,
input[type=radio]:after {
    content: "";
    display: block;
    left: 0;
    top: 0;
    position: absolute;
    transition: transform var(--d-t, 0.3s) var(--d-t-e, ease), opacity var(--d-o, 0.2s);
  }
  input[type=checkbox]:checked,
input[type=radio]:checked {
    --b: var(--active);
    --bc: var(--active);
    --d-o: .3s;
    --d-t: .6s;
    --d-t-e: cubic-bezier(.2, .85, .32, 1.2);
  }
  input[type=checkbox]:disabled,
input[type=radio]:disabled {
    --b: var(--disabled);
    cursor: not-allowed;
    opacity: 0.9;
  }
  input[type=checkbox]:disabled:checked,
input[type=radio]:disabled:checked {
    --b: var(--disabled-inner);
    --bc: var(--border);
  }
  input[type=checkbox]:disabled + label,
input[type=radio]:disabled + label {
    cursor: not-allowed;
  }
  input[type=checkbox]:hover:not(:checked):not(:disabled),
input[type=radio]:hover:not(:checked):not(:disabled) {
    --bc: var(--border-hover);
  }
  input[type=checkbox]:focus,
input[type=radio]:focus {
    box-shadow: 0 0 0 var(--focus);
  }
  input[type=checkbox]:not(.switch),
input[type=radio]:not(.switch) {
    width: 21px;
  }
  input[type=checkbox]:not(.switch):after,
input[type=radio]:not(.switch):after {
    opacity: var(--o, 0);
  }
  input[type=checkbox]:not(.switch):checked,
input[type=radio]:not(.switch):checked {
    --o: 1;
  }
  input[type=checkbox] + label,
input[type=radio] + label {
    font-size: 14px;
    line-height: 21px;
    display: inline-block;
    vertical-align: top;
    cursor: pointer;
    margin-left: 4px;
  }

  input[type=checkbox]:not(.switch) {
    border-radius: 7px;
  }
  input[type=checkbox]:not(.switch):after {
    width: 5px;
    height: 9px;
    border: 2px solid var(--active-inner);
    border-top: 0;
    border-left: 0;
    left: 7px;
    top: 4px;
    transform: rotate(var(--r, 20deg));
  }
  input[type=checkbox]:not(.switch):checked {
    --r: 43deg;
  }
  input[type=checkbox].switch {
    width: 38px;
    border-radius: 11px;
  }
  input[type=checkbox].switch:after {
    left: 2px;
    top: 2px;
    border-radius: 50%;
    width: 15px;
    height: 15px;
    background: var(--ab, var(--border));
    transform: translateX(var(--x, 0));
  }
  input[type=checkbox].switch:checked {
    --ab: var(--active-inner);
    --x: 17px;
  }
  input[type=checkbox].switch:disabled:not(:checked):after {
    opacity: 0.6;
  }

  input[type=radio] {
    border-radius: 50%;
  }
  input[type=radio]:after {
    width: 19px;
    height: 19px;
    border-radius: 50%;
    background: var(--active-inner);
    opacity: 0;
    transform: scale(var(--s, 0.7));
  }
  input[type=radio]:checked {
    --s: .5;
  }
}

/* button style */
button {
  position: absolute;
  left:870px;
  top:1000px;
  display: inline-block;
  cursor: pointer;
  outline: none;
  border: 0;
  vertical-align: middle;
  text-decoration: none;
  background: transparent;
  padding: 0;
  font-size: inherit;
  font-family: inherit;
}
button.learn-more {
  width: 12rem;
  height: auto;
}
button.learn-more .circle {
  transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
  position: relative;
  display: block;
  margin: 0;
  width: 3rem;
  height: 3rem;
  background: Sienna;
  border-radius: 1.625rem;
}
button.learn-more .circle .icon {
  transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
  position: absolute;
  top: 0;
  bottom: 0;
  margin: auto;
  background: SandyBrown;
}
button.learn-more .circle .icon.arrow {
  transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
  left: 0.625rem;
  width: 1.125rem;
  height: 0.125rem;
  background: none;
}
button.learn-more .circle .icon.arrow::before {
  position: absolute;
  content: "";
  top: -0.25rem;
  right: 0.0625rem;
  width: 0.625rem;
  height: 0.625rem;
  border-top: 0.125rem solid NavajoWhite;
  border-right: 0.125rem solid NavajoWhite;
  transform: rotate(45deg);
}
button.learn-more .button-text {
  transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  padding: 0.75rem 0;
  margin: 0 0 0 1.85rem;
  color: SandyBrown;
  font-weight: 700;
  line-height: 1.6;
  text-align: center;
  text-transform: uppercase;
}
button:hover .circle {
  width: 100%;
}
button:hover .circle .icon.arrow {
  background: NavajoWhite;
  transform: translate(1rem, 0);
}
button:hover .button-text {
  color: NavajoWhite;
}

@supports (display: grid) {
  body {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-gap: 0.625rem;
    grid-template-areas: ". main main ." ". main main .";
  }

  #container {
    grid-area: main;
    align-self: center;
    justify-self: center;
  }
}

* {
  box-sizing: border-box;
}

.inp {
  position: absolute;
  top:-5px;
  left:180px;
  margin: auto;
  width: 100%;
  max-width: 280px;
  border-radius: 3px;
  overflow: hidden;
}
.inp .label {
  position: absolute;
  top: 20px;
  left: 12px;
  font-size: 16px;
  color: rgba(0, 0, 0, 0.5);
  font-weight: 500;
  transform-origin: 0 0;
  transform: translate3d(0, 0, 0);
  transition: all 0.2s ease;
  pointer-events: none;
     margin-top : -5px;
}
.inp .focus-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.05);
  z-index: -1;
  transform: scaleX(0);
  transform-origin: left;
}
.inp input {
  -webkit-appearance: none;
  -moz-appearance: none;
       appearance: none;
  width: 100%;
  border: 0;
  font-family: inherit;
  padding: 16px 12px 0 12px;
  height: 56px;
  font-size: 16px;
  font-weight: 400;
  background: rgba(0, 0, 0, 0.02);
  box-shadow: inset 0 -1px 0 rgba(0, 0, 0, 0.3);
  color: NavajoWhite;
  transition: all 0.15s ease;
     margin-top : -8px;
}
.inp input:hover {
  background: rgba(0, 0, 0, 0.04);
  box-shadow: inset 0 -1px 0 rgba(0, 0, 0, 0.5);
}
.inp input:not(:-moz-placeholder-shown) + .label {
  color: rgba(0, 0, 0, 0.5);
  transform: translate3d(0, -12px, 0) scale(0.75);
}
.inp input:not(:-ms-input-placeholder) + .label {
  color: rgba(0, 0, 0, 0.5);
  transform: translate3d(0, -12px, 0) scale(0.75);
}
.inp input:not(:placeholder-shown) + .label {
  color: rgba(0, 0, 0, 0.5);
  transform: translate3d(0, -12px, 0) scale(0.75);
}
.inp input:focus {
  background: rgba(0, 0, 0, 0.05);
  outline: none;
  box-shadow: inset 0 -2px 0 NavajoWhite;
}
.inp input:focus + .label {
  color: NavajoWhite;
  transform: translate3d(0, -12px, 0) scale(0.75);
}
.inp input:focus + .label + .focus-bg {
  transform: scaleX(1);
  transition: all 0.1s ease;
}

@media (min-width: 320px) and (max-width: 400px) {

.text {
position:absolute;
top:0px;
left:110px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:50px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:135px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:120px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:55px;
    font-size:22px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:130px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:760px;
    left:155px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:720px;
    left:120px;
    font-size:25px;
}
.learn-more {
top:975px;
left:100px;
}
}

@media (min-width: 401px) and (max-width: 480px) {

.text {
position:absolute;
top:0px;
left:130px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:70px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:155px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:140px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:75px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:150px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:175px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:140px;
    font-size:25px;
}
.learn-more {
top:825px;
left:120px;
}
}

@media (min-width: 481px) and (max-width: 650px) and (orientation: landscape) {

.text {
position:absolute;
top:0px;
left:250px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:190px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:275px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:260px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:270px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:270px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:295px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:260px;
    font-size:25px;
}
.learn-more {
top:825px;
left:240px;
}
}

@media (min-width: 651px) and (max-width: 700px) and (orientation: landscape) {


.text {
position:absolute;
top:0px;
left:270px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:210px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:295px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:280px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:290px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:290px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:315px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:280px;
    font-size:25px;
}
.learn-more {
top:825px;
left:260px;
}
}
@media (min-width: 701px) and (max-width: 767px) and (orientation: landscape) {

.text {
position:absolute;
top:0px;
left:300px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:240px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:325px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:310px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:320px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:320px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:345px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:310px;
    font-size:25px;
}
.learn-more {
top:825px;
left:290px;
}
}

@media (min-width: 768px) and (max-width: 790px) {

.text {
position:absolute;
top:0px;
left:310px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:250px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:335px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:320px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:330px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:330px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:355px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:320px;
    font-size:25px;
}
.learn-more {
top:825px;
left:300px;
}
}

@media (min-width: 791px) and (max-width: 815px) {

.text {
position:absolute;
top:0px;
left:330px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:270px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:355px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:340px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:350px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:350px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:375px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:340px;
    font-size:25px;
}
.learn-more {
top:825px;
left:320px;
}
}

@media (min-width: 816px) and (max-width: 880px) {

.text {
position:absolute;
top:0px;
left:350px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:290px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:375px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:360px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:370px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:370px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:395px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:360px;
    font-size:25px;
}
.learn-more {
top:825px;
left:340px;
}
}

@media (min-width: 881px) and (max-width: 1024px) {

.text {
position:absolute;
top:0px;
left:430px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:370px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:455px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:440px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:450px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:450px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:475px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:440px;
    font-size:25px;
}
.learn-more {
top:825px;
left:420px;
}
}

@media (min-width: 1024px) and (max-width: 1080px) and (orientation: landscape) {

.text {
position:absolute;
top:0px;
left:430px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:370px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:455px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:440px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:450px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:450px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:475px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:440px;
    font-size:25px;
}
.learn-more {
top:825px;
left:420px;
}
}
@media (min-width: 1081px) and (max-width: 1199px) and (orientation: landscape) {

.text {
position:absolute;
top:0px;
left:480px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:420px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:505px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:490px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:500px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:500px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:525px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:490px;
    font-size:25px;
}
.learn-more {
top:825px;
left:470px;
}
}
@media (min-width: 1200px) and (max-width: 1300px) and (orientation: landscape) {

.text {
position:absolute;
top:0px;
left:560px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:500px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:585px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:570px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:580px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:580px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:605px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:570px;
    font-size:25px;
}
.learn-more {
top:825px;
left:550px;
}
}

@media (min-width: 1301px) and (max-width: 1800px) and (orientation: landscape) {

.text {
position:absolute;
top:0px;
left:590px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:530px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:615px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:600px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:610px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:610px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:635px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:600px;
    font-size:25px;
}
.learn-more {
top:825px;
left:580px;
}
}

@media (min-width: 851px) and (max-width: 950px) and (orientation: landscape) {

.text {
position:absolute;
top:0px;
left:380px;
font-size:30px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:45px;
left:320px;
color:NavajoWhite;
}

#device {
    color: NavajoWhite;
    top:120px;
    left:405px;
    font-size:25px;
}
#ip {
    color: NavajoWhite;
    top:180px;
    left:390px;
    font-size:25px;
}

#Interface {
    color: NavajoWhite;
    top:225px;
    left:400px;
    font-size:20px;
    margin-top:10px;
}
#Interface2 {
    color: NavajoWhite;
    top:240px;
    left:400px;
    font-size:25px;
}

#portspeed {
    color: NavajoWhite;
    top:610px;
    left:425px;
    font-size:22px;
    margin-top:100px;
    height:20px;
    width: 20px;
    text-align: center;
    padding: 5px;
    margin: 5px;
}
#portspeed2 {
    color: NavajoWhite;
    top:560px;
    left:390px;
    font-size:25px;
}
.learn-more {
top:825px;
left:370px;
}
  }

</style>
</head>
</html>
<?php

$servername = "localhost:3306";
$username = "root";
$password = "12345678";
$dbname = "Device_Information";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

shell_exec("./Devices.sh");

//sleep for 1 seconds
sleep(1);

$sql = "SELECT * FROM Devices ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    $IP = $row["IP"];
  }
} else {
  echo "0 results";
}

// Set session variables
$_SESSION["IP"] = $IP;

$sql = "SELECT IP,Brand, GROUP_CONCAT(IfSpeed ORDER BY id SEPARATOR' ') as 'IfSpeed' from Devices WHERE IP='$IP' group by IP";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo "<p><span id=\"device\">".$row['Brand']."</span></p>"; //Works
    echo "<p><span id=\"ip\">".$row['IP']."</span></p>"; //Works
    echo "<p><strong id=\"portspeed2\">Port Speed:</strong>&nbsp;<span id=\"portspeed\">".$row['IfSpeed']."</span></p>"; //Works
  }
} else {
  echo "0 results";
}

$sql = "select * from Devices where IfName is not null";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
// this method is the replacment of that echo each line one by one.we echo multiple item at once.
 echo <<<EOL
<form action='Devices5.php' method='post'>
<div id="Interface">
<div class="checkbox form-inline">
<label class="check"><input style="margin-top:8px;" type="checkbox" name="checkbox[]" value="{$row['IfName']}" /> {$row['IfName']}<br /></label>
<label for="inp" class="inp">
  <input type="text" id="inp" placeholder="&nbsp;" name="input[]" value="" class="form-control ch_for">
  <span class="label">{$row['IfName']}</span>
  <span class="focus-bg"></span>
</label>
</div>
</div>

EOL;
  }
//beacause we read every row of mysql and apply item on them we cannot use button on while reading each line of mysql beacuse button repeat for each item.we should describe button on html tag and we should close php tag and reopen it after button.
?>
<!-- Button --> 
<div id="container">
  <button class="learn-more">
    <span class="circle" aria-hidden="true">
      <span class="icon arrow"></span>
    </span>
    <span class="button-text">Submit</span>
<br><br><br>
  </button>
</div>
</form>
<p><strong id="Interface2">Interface:</strong></p>
<?php
} else {
  echo "0 results";
}
$conn->close();

?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
$('.checkbox :checkbox').on('change', function(e) {
  $(this).closest('.check').next('.inp').toggle(this.checked);
}).trigger('change');
 }); 
</script>
