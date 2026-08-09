#!/bin/bash

mysql -u root -p12345678 Device_Information -e "DELETE FROM Alert WHERE id = '$1'";
