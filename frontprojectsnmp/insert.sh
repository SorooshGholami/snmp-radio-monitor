#!/bin/bash

rx='([1-9]?[0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])'

if [[ $1 =~ ^$rx\.$rx\.$rx\.$rx$ ]]

then

        mysql -u root -p12345678 User_Information -e "INSERT INTO ip (address ,timestamp)VALUES ('$1', CURRENT_TIMESTAMP)";

else

        exit 122

fi



