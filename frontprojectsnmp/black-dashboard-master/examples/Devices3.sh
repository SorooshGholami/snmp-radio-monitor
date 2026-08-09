#!/bin/bash

Brand="`mysql -u root -p12345678 Device_Information -e "SELECT Brand FROM Devices Where IP='$1' and Brand is not null" | awk 'NR==2 { print $1 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`"

SignalCount="`mysql -u root -p12345678 Device_Information -e "SELECT count(Signal_Strength) FROM Devices Where IP='$1' and Signal_Strength is not null" | awk 'NR==2 { print $1 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`"

snmp_version="`mysql -u root -p12345678 Device_Information -N -e "SELECT snmp_version FROM Devices WHERE snmp_version is not null and IP='$1'" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`"

snmp_community="`mysql -u root -p12345678 Device_Information -N -e "SELECT snmp_community FROM Devices WHERE snmp_community is not null and IP='$1'" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`"


if [[ $SignalCount == 0 ]];

				then

if [[ $Brand = "Mikrotik" ]];
				then
	  			           signal=`snmpwalk -v $snmp_version -c $snmp_community $1 1.3.6.1.4.1.14988.1.1.1.2.1.3 | cut -d " " -f4 | sed 's/-//g' 2> /dev/null`

			for i in $signal
							do
							       echo "UPDATE Devices SET Signal_Strength='$i' WHERE IP='$1';" | mysql -uroot -p12345678 Device_Information; 
						done

elif [[ $Brand = "Mimosa" ]];
                                then
                                           signal=`snmpwalk -v $snmp_version -c $snmp_community $1 .1.3.6.1.4.1.43356.2.1.2.6.6 | cut -d " " -f4 | sed 's/-//g' | sed 's/.$//' 2> /dev/null`

			for i in $signal
                                                        do
                                                               echo "UPDATE Devices SET Signal_Strength='$i' WHERE IP='$1';" | mysql -uroot -p12345678 Device_Information; 
                                                done
                                      fi
				fi

