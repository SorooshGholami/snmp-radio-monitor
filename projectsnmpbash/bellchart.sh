#!/bin/bash

bellchart=`echo 'SELECT LastUpdate FROM Chart WHERE bellnumber is not null ORDER BY LastUpdate DESC LIMIT 1;' | mysql -uroot -p12345678 Device_Information | sed '1d'` 

bellalert=`echo 'SELECT LastUpdate FROM Alert WHERE BellCount is not null ORDER BY LastUpdate DESC LIMIT 1;' | mysql -uroot -p12345678 Device_Information | sed '1d'`


if [[ $bellchart < $bellalert ]]
 
   then

mysql -u root -p12345678 Device_Information -e "INSERT INTO Chart (bellnumber) SELECT count(*) FROM Alert where BellCount = '1'";

           fi
