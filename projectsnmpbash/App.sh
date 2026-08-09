#!/bin/bash

IP=$1
Brand=$2
IfName=$3
IfSpeed=$4
SignalStrength=$5
snmp_version=$6
snmp_community=$7
Email=$8


ping -c1 -w1 $IP &> /dev/null

   if [[ $? -ne 0 ]]
         	     then
	         	   echo "$IP is Down!" | mailx -s "$IP is Down!" $Email
	                   telegram-cli -U root -W -d -e "msg Madar '$IP is Down!'"
  else

########################
#### Device Identity ###
########################
  if [[ $Brand =~ "Mikrotik" ]]

      then
             Identity="`snmpwalk -v $snmp_version -c $snmp_community $IP .1.3.6.1.2.1.1.5.0 | cut -d " " -f 4 | sed 's/\"//g'`"

  elif [[ $Brand =~ "Mimosa" ]]

      then
             Identity="`snmpwalk -v $snmp_version -c $snmp_community $IP .1.3.6.1.4.1.43356.2.1.2.3 | cut -d " " -f 4 | sed 's/\"//g' | head -n1`"
       fi

########################
### Port Speed #########
########################
#in here we extract item in $Ifname and trim them.

	for i in $IfName

		do

			var1=`echo $i | tr -s ','  '\n' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//';`

		done

#then we use trim $ifname (var1) to get the last number of each ifname on snmpwalk that shows the number of each ifname and take it to the array.

		args=()
			for i in "$var1"; do

    	var2=`snmpwalk -v $snmp_version -c $snmp_community $IP .1.3.6.1.2.1.2.2.1.2 | grep -w "$i" | rev | cut -d '.' -f 1 | rev | cut -d ' ' -f 1 | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`

    args+=("$var2")

done

#then we use the number that get from each ifname to get each interface name speed by their number and take the result to the array.

	declare -a arr=()

		for i in $args
	do
  			arr+=( "$(snmpwalk -v $snmp_version -c $snmp_community $IP .1.3.6.1.2.1.31.1.1.1.15.$i | cut -d " " -f 4)" )
		done


#in here we read true ifspeed from database and trim it and take it to the array.

	declare -a arr2=()

		for i in $IfSpeed
	do
  			arr2+=( "$(echo $i | tr -s ','  '\n' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//')" )
		done

#in here we set array1 and array2 data in front of each other(var3). and then read line them and extract current and true portspeed from them.

var3=`paste <(tr ' ' '\n' <<< ${arr[*]}) <(tr ' ' '\n' <<< ${arr2[*]}) <(tr ' ' '\n' <<< ${args[*]}) | sed 's/\t/ is /'`

	while IFS= read -r line

			do
				current=`echo $line | cut -d " " -f 1`
				true=`echo $line | cut -d " " -f 3`
				number=`echo $line | cut -d " " -f 4`


		if [[ $current != $true ]];

			then

                           echo "Radio : $IP with name : $Identity ether$number port speed changed to: $current Mb" | mailx -s "Check Your Port Speed" $Email

			     telegram-cli -U root -W -d -e "msg Madar 'Check Your Port Speed:\nRadio : $IP with name : $Identity ether$number port speed changed to: $current Mb'"

		 		echo "INSERT INTO Alert (IP, Identity, CurrentPortSpeed, TruePortSpeed, BellTable, BellCount) VALUES ('$IP', '$Identity', '$current', '$true', '1', '1');" | mysql -uroot -p12345678 Device_Information;


fi

done < <(printf '%s\n' "$var3")
#######################
#### Signal Strength ##
#######################
  if [[ $Brand =~ "Mikrotik" ]]

       then

           signalvalue=`snmpwalk -v $snmp_version -c $snmp_community $IP 1.3.6.1.4.1.14988.1.1.1.2.1.3 | cut -d " " -f4 | sed 's/-//g' 2> /dev/null`

              if [[ $SignalStrength =~ '^[0-9]+$' ]] ; then
                 echo "error: Not a number"

              elif [[ $SignalStrength -gt 100 ]] ; then
                 echo "error: The number is greater than 100"
              fi

              if [[ $signalvalue -gt $SignalStrength ]] ; then
                 echo "Radio : $IP with name : $Identity Signal Strength is $signalvalue" | mailx -s "Check Your Signal Strength" $Email
                 telegram-cli -U root -W -d -e "msg Madar 'Check Your Signal Strength:\nRadio : $IP with name : $Identity Signal Strength is $signalvalue'"
                 echo "INSERT INTO Alert (IP, Identity, CurrentSignalStrength, TrueSignalStrength, BellTable, BellCount) VALUES ('$IP', '$Identity', '$signalvalue', '$SignalStrength', '1', '1');" | mysql -uroot -p12345678 Device_Information;

              fi

  elif [[ $Brand =~ "Mimosa" ]]

        then

            signalvalue=`snmpwalk -v $snmp_version -c $snmp_community $IP .1.3.6.1.4.1.43356.2.1.2.6.6 | cut -d " " -f4 | sed 's/-//g' | sed 's/.$//' 2> /dev/null`

             if [[ $SignalStrength =~ '^[0-9]+$' ]] ; then
                echo "error: Not a number"

             elif [[ $SignalStrength -gt 100 ]] ; then
                echo "error: The number is greater than 100"
             fi

             if [[ $signalvalue -gt $SignalStrength ]] ; then
                echo "Radio : $IP with name : $Identity Signal Strength is $signalvalue" | mailx -s "Check Your Signal Strength" $Email
                telegram-cli -U root -W -d -e "msg Madar 'Check Your Signal Strength:\nRadio : $IP with name : $Identity Signal Strength is $signalvalue'"
                echo "INSERT INTO Alert (IP, Identity, CurrentSignalStrength, TrueSignalStrength, BellTable, BellCount) VALUES ('$IP', '$Identity', '$signalvalue', '$SignalStrength', '1', '1');" | mysql -uroot -p12345678 Device_Information;

             fi
  fi
####################################################
###### Time Checking For Inserting To Database #####
####################################################
currenttime=$(date "+%T")

regextime=':00:'

  if [[ $currenttime =~ $regextime ]]
            then
    echo "INSERT INTO Information (IP, Identity, SignalStrength, PortSpeed) VALUES ('$IP', '$Identity', '$signalvalue', '$current');" | mysql -uroot -p12345678 Device_Information; 
  fi

fi


