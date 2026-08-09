#!/bin/bash

cpuusage=`mpstat | awk 'END{print 100-$NF"%"}' | sed 's/%//g' | sed 's/.$//' 2> /dev/null`
ramusagepercent=`free | grep Mem | awk '{print $3/$2 * 100.0}' | cut -c 1-4 2> /dev/null`

#####################################################################
######## On Run This File Insert Cpu And Ram Info To Database #######
#####################################################################

echo "INSERT INTO Chart (cpuusage, ramusagepercent) VALUES ('$cpuusage','$ramusagepercent');" | mysql -uroot -p12345678 Device_Information; 
