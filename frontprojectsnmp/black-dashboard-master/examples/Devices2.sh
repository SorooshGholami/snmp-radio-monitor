#!/bin/bash

mysql -u root -p12345678 Device_Information -e "delete from Devices where IP='$1' and IfName is not null or IfSpeed is not null;"
