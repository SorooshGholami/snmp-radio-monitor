#!/bin/bash

IP="`mysql -u root -p12345678 Device_Information -e "SELECT * FROM Devices ORDER BY id DESC LIMIT 1" | awk 'NR==2 { print $2 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`"

Brand="`mysql -u root -p12345678 Device_Information -e "SELECT * FROM Devices ORDER BY id DESC LIMIT 1" | awk 'NR==2 { print $3 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`"

snmp_version=`mysql -u root -p12345678 Device_Information -N -e "SELECT snmp_version FROM Devices WHERE snmp_version is not null and IP='$IP'" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`

snmp_community=`mysql -u root -p12345678 Device_Information -N -e "SELECT snmp_community FROM Devices WHERE snmp_community is not null and IP='$IP'" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`

#in here we check that insert ifname and ifspeed just once.(mean if ifname and ifspeed value of specific ip dosenot exist just insert them.this is because of that php run this script every time.)
IfNameCount=`mysql -u root -p12345678 Device_Information -e "SELECT COUNT(*) FROM Devices WHERE IP='$IP' AND IfName IS NOT NULL" | awk 'NR==2 { print $1 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`

IfSpeedCount=`mysql -u root -p12345678 Device_Information -e "SELECT COUNT(*) FROM Devices WHERE IP='$IP' AND IfSpeed IS NOT NULL" | awk 'NR==2 { print $1 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`

ChoiceIfName=`mysql -u root -p12345678 Device_Information -e "SELECT COUNT(*) FROM Devices WHERE IP='$IP' AND ChoiceIfName IS NOT NULL" | awk 'NR==2 { print $1 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`


if (( $IfNameCount == 0 && $IfSpeedCount == 0 && $ChoiceIfName == 0));

				then

IfName=`snmpwalk -v $snmp_version -c $snmp_community $IP .1.3.6.1.2.1.2.2.1.2`

IfSpeed=`snmpwalk -v $snmp_version -c $snmp_community $IP .1.3.6.1.2.1.31.1.1.1.15`

while IFS= read -r line
do
a=`echo $line | cut -d " " -f 4 | sed 's/\"//g'`
       echo "INSERT INTO Devices (IP, Brand, IfName) VALUES ('$IP','$Brand','$a')" | mysql -uroot -p12345678 Device_Information; 
done < <(printf '%s\n' "$IfName")

while IFS= read -r line
do
b=`echo $line | cut -d " " -f 4`
       echo "INSERT INTO Devices (IP, Brand, IfSpeed) VALUES ('$IP','$Brand','$b')" | mysql -uroot -p12345678 Device_Information; 
done < <(printf '%s\n' "$IfSpeed")

	fi
