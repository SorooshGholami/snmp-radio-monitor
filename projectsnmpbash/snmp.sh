#!/bin/bash
source /root/3or/projectsnmpbash/validation.sh

while true

	do
		 b=1
        	 i=0


	mysql -uroot -p12345678 Device_Information -N -e "SELECT * FROM Devices" | while IFS= read -r line

			do
				IP=`echo $line | awk 'NR==1 { print $2 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`
                                Brand=`echo $line | awk 'NR==1 { print $3 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`
                                IfName=`echo $line | awk 'NR==1 { print $6 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`
                                IfSpeed=`echo $line | awk 'NR==1 { print $7 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`
                                SignalStrength=`echo $line | awk 'NR==1 { print $9 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`
                                snmp_version=`echo $line | awk 'NR==1 { print $10 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`
                                snmp_community=`echo $line | awk 'NR==1 { print $11 }' | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`
      			        Email=`cat /var/www/html/frontprojectsnmp/black-dashboard-master/examples/email.txt | sed 's/^[[:space:]]*//;s/[[:space:]]*$//'`


				oIP=0
                                oBrand=0
                                oIfName=0
                                oIfSpeed=0
                                oSignalStrength=0
                                osnmp_version=0
                                osnmp_community=0
                                oEmail=0


					 if [[ -n $IP ]] && [[ $IP =~ ^$ipvalidate\.$ipvalidate\.$ipvalidate\.$ipvalidate$ ]]
                                then
                                         oIP=1
                                else
                                        echo "Not Valid Ip Address Value at Row $b" | mailx -s "Check Your Table" $Email
   	                                telegram-cli -U root -W -d -e "msg Madar 'Check Your Table:\nNot Valid Ip Address Value at Row $b'"
                        fi

					if [[ -n $Brand ]] && [[ $Brand =~ $stringvalidate ]] && [[ ${#Brand} -le 10 ]]
                               then
                                     oBrand=1
                               else
                                     echo "Not Valid Brand Value at Row $b" | mailx -s "Check Your Table" $Email
                                     telegram-cli -U root -W -d -e "msg Madar 'Check Your Table:\nNot Valid Brand Value at Row $b'"

                        fi

					 for i in $(echo $IfName | sed "s/,/ /g")
                                do
                                                if [[ -n $i ]] && [[ $i =~ $string_special_character_validate ]] && [[ ${#i} -le 15 ]]
                                 then
                                     oIfName=1
                              else
                                     echo "Not Valid Interface Name Value at Row $b" | mailx -s "Check Your Table" $Email
                                     telegram-cli -U root -W -d -e "msg Madar 'Check Your Table:\nNot Valid Interface Name Value at Row $b'"
                                fi
                                   done


				        for i in $(echo $IfSpeed | sed "s/,/ /g")
				do
						if [[ -n $i ]] && [[ $i =~ $numbervalidate ]] && ! [[ $i -gt 1000 ]] && [[ ${#i} -le 6 ]]
				 then
                                     oIfSpeed=1
                              else
                                     echo "Not Valid Interface Speed Value at Row $b" | mailx -s "Check Your Table" $Email
                                     telegram-cli -U root -W -d -e "msg Madar 'Check Your Table:\nNot Valid Interface Speed Value at Row $b'"
				fi
				   done


					if [[ -n $SignalStrength ]] && [[ $SignalStrength =~ $numbervalidate ]] && ! [[ $SignalStrength -gt 100 ]] && [[ ${#SignalStrength} -le 4 ]]
                               then
                                     oSignalStrength=1
                               else
                                     echo "Not Valid Signal Strength Value at Row $b" | mailx -s "Check Your Table" $Email
                                     telegram-cli -U root -W -d -e "msg Madar 'Check Your Table:\nNot Valid Signal Strength Value at Row $b'"

                        fi

					if [[ -n $snmp_version ]] && [[ $snmp_version =~ $stringvalidate ]] && [[ ${#snmp_version} -le 4 ]]
                               then
                                     osnmp_version=1
                               else
                                     echo "Not Valid Snmp Version Value at Row $b" | mailx -s "Check Your Table" $Email
                                     telegram-cli -U root -W -d -e "msg Madar 'Check Your Table:\nNot Valid Snmp Version Value at Row $b'"

                        fi

					if [[ -n $snmp_community ]] && [[ $snmp_community =~ $string_special_character_validate ]] && [[ ${#string} -le 20 ]]
                               then
                                     osnmp_community=1
                               else
                                     echo "Not Valid Snmp Community Value at Row $b" | mailx -s "Check Your Table" $Email
                                     telegram-cli -U root -W -d -e "msg Madar 'Check Your Table:\nNot Valid Snmp Community Value at Row $b'"

                        fi

					if [[ -n $Email ]] && [[ $Email =~ $emailvalidate ]] 
                               then
                                     oEmail=1
                               else
                                     echo "Not Valid Email Address Value at Set Mail Page" | mailx -s "Check Your Uploaded Email" $Email
                                     telegram-cli -U root -W -d -e "msg Madar 'Check Your Uploaded Email:\nNot Valid Email Address Value at Set Mail Page'"

                        fi


			 if [[ $i == 10 ]]
                                then
                                        i=0
                                        wait
                        fi

				 if [[ $oIP == 1 ]] && [[ $oBrand == 1 ]] && [[ $oIfName == 1 ]] && [[ $oIfSpeed == 1 ]] && [[ $oSignalStrength == 1 ]] && [[ $osnmp_version == 1 ]] && [[ $osnmp_community == 1 ]] && [[ $oEmail == 1 ]]

                                	then

			                        bash /root/3or/projectsnmpbash/App.sh $IP $Brand $IfName $IfSpeed $SignalStrength $snmp_version $snmp_community $Email 2> /dev/null &

                        	fi
                        		i=$(($i + 1))
                        		b=$(($b + 1))

						done
							sleep 2
									done
