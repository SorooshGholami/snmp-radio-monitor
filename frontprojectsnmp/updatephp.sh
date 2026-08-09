#!/bin/bash


mysql -u root -p12345678 User_Information -e "UPDATE accounts SET password = '$1' WHERE username='$2'";
mysql -u root -p12345678 User_Information -e "UPDATE accounts SET firstLogin = '2' WHERE username='$2'";


