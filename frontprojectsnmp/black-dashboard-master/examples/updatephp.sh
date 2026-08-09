#!/bin/bash

mysql -u root -p12345678 Device_Information -e "UPDATE Alert SET BellCount='0' WHERE BellCount='1'";
